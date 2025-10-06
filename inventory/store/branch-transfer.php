<?php require_once '../../private/initialize.php'; ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('store'); ?>

<?php

$get_args = $_GET;

// print_r($get_args);

$store = Store::find_by_idnumb($get_args['id_numb']);

if (!$store) {


    $session->message("Product not found");
    Kwed::redirect_to(Kwed::url_for("/inventory/store/"));
}

if ($store->stock_in < 1) {

    $session->message("Please Top Up Product Before Transfering");
    Kwed::redirect_to(Kwed::url_for("/inventory/store/"));
}

?>

<?php
if (Kwed::is_post_request()) {
    $args = $_POST;

    $sql = "SELECT * FROM store WHERE id_number = '" . Kwed::e($store->id_number) . "'";
    $result = $db->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $stock_in = (int)$row['stock_in'];

        $quantity = $args['qty'];

        if ($quantity > $stock_in) {
            echo "Error: Quantity exceeds available stock.";
            $session->message("Error: Quantity exceeds available stock.");
            Kwed::redirect_to(Kwed::url_for("/inventory/store/branch-transfer?id_numb={$store->id_number}"));
        }
    }

    $department = Department::find($args['department']);

    if (!$department) {
        $session->message("Please Choose a Department");
        Kwed::redirect_to(Kwed::url_for("/inventory/store/"));
    }

    $department = (object) $department;

    $new_db = new mysqli($department->host, $department->username, $department->password ?? '', $department->database);

    if ($new_db->connect_error) {
        $session->message("Could not connect to destination database. Enter a valid destination info on the config settings.");
        Kwed::redirect_to(Kwed::url_for("/inventory/store/"));
    }

    // First check if category exists in destination
    $cat_check = $new_db->query("SELECT id FROM category WHERE id = '" . Kwed::e($store->cat_id) . "'");
    $cat_id = $store->cat_id;

    // If category doesn't exist by ID, try to find by name
    if ($cat_check->num_rows < 1) {
        $cat = $db->query("SELECT * FROM category WHERE id = '" . Kwed::e($store->cat_id) . "'")->fetch_assoc();
        if ($cat) {
            $check_by_name = $new_db->query("SELECT id FROM category WHERE name = '" . Kwed::e($cat['name']) . "'");
            if ($check_by_name->num_rows > 0) {
                $cat_id = $check_by_name->fetch_assoc()['id'];
            } else {
                // Create the category in destination if not found
                $new_db->query("INSERT INTO category (name) VALUES ('" . Kwed::e($cat['name']) . "')");
                $cat_id = $new_db->insert_id;
            }
        }
    }

    // Check subcategory exists in destination
    $subcat_id = $store->subcat_id;
    if ($store->subcat_id) {
        $subcat_check = $new_db->query("SELECT id FROM sub_category WHERE id = '" . Kwed::e($store->subcat_id) . "'");
        
        if ($subcat_check->num_rows < 1) {
            $subcat = $db->query("SELECT * FROM sub_category WHERE id = '" . Kwed::e($store->subcat_id) . "'")->fetch_assoc();
            
            if ($subcat) {
                $check_by_name = $new_db->query("SELECT id FROM sub_category WHERE name = '" . Kwed::e($subcat['name']) . "'");
                
                if ($check_by_name->num_rows > 0) {
                    $subcat_id = $check_by_name->fetch_assoc()['id'];
                } else {
                    // Create the subcategory in destination if not found
                    $new_db->query("INSERT INTO sub_category (name, cat_id) VALUES ('" . Kwed::e($subcat['name']) . "', '" . Kwed::e($cat_id) . "')");
                    $subcat_id = $new_db->insert_id;
                }
            }
        }
    }

    $sql = "SELECT * FROM store WHERE id_number = '" . Kwed::e($store->id_number) . "' ";
    $result = $new_db->query($sql);

    if ($result->num_rows < 1) {
        $sql = "INSERT INTO store (name, id_number, selling_price, cost_price, re_order, stock_in, cat_id, subcat_id) ";
        $sql .= "VALUES( ";
        $sql .= "'" . Kwed::e($store->name) . "', ";
        $sql .= "'" . Kwed::e($store->id_number) . "', ";
        $sql .= "'" . Kwed::e($store->selling_price) . "', ";
        $sql .= "'" . Kwed::e($store->cost_price) . "', ";
        $sql .= "'" . Kwed::e($store->re_order) . "', ";
        $sql .= "'" . Kwed::e($args["qty"]) . "', ";
        $sql .= "'" . Kwed::e($cat_id) . "', ";
        $sql .= "'" . Kwed::e($subcat_id) . "' ";
        $sql .= ")";
    } else {
        $row = $result->fetch_assoc();
        $sql = "UPDATE store SET stock_in = stock_in + " . (float) $args['qty'] . " ";
        $sql .= "WHERE id_number = '" . Kwed::e($store->id_number) . "' ";
    }

    $result = $new_db->query($sql);

    if ($result) {
        $sql = "UPDATE store SET stock_in = stock_in - " . (float) $args['qty'] . " ";
        $sql .= "WHERE id_number = '" . Kwed::e($store->id_number) . "' ";
        $result = $db->query($sql);

        // Insert into branch store inflow
        $sql = "INSERT INTO store_inflow (product_id, qty, user_id, date_only, time_only, destination, before_qty, after_qty)";
        $sql .= "VALUES( ";
        $sql .= "'" . Kwed::e($store->id_number) . "', ";
        $sql .= "'" . Kwed::e($args['qty']) . "', ";
        $sql .= "'" . Kwed::e($logged_user->id) . "', ";
        $sql .= "'" . Kwed::e($date_only) . "', ";
        $sql .= "'" . Kwed::e($time_only) . "', ";
        $sql .= "'" . Kwed::e($siteinfo->company_name) . "', ";
        $sql .= "'" . Kwed::e($row["stock_in"] ?? 0) . "', ";
        $sql .= "'" . Kwed::e(($row["stock_in"] ?? 0) + (int) $args['qty']) . "' ";
        $sql .= ")";
        $result = $new_db->query($sql);

        // Store Outflow now
        $sql = "INSERT INTO store_outflow (product_id, qty, user_id, date_only, time_only, destination, before_qty, after_qty)";
        $sql .= "VALUES( ";
        $sql .= "'" . Kwed::e($store->id_number) . "', ";
        $sql .= "'" . Kwed::e($args['qty']) . "', ";
        $sql .= "'" . Kwed::e($logged_user->id) . "', ";
        $sql .= "'" . Kwed::e($date_only) . "', ";
        $sql .= "'" . Kwed::e($time_only) . "', ";
        $sql .= "'" . Kwed::e($department->name) . "', ";
        $sql .= "'" . Kwed::e($store->stock_in) . "', ";
        $sql .= "'" . Kwed::e((int) $store->stock_in - (int) $args['qty']) . "' ";
        $sql .= ")";
        $result = $db->query($sql);

        if ($result) {
            $session->message("Item transferred with success");
            Kwed::redirect_to(Kwed::url_for("/inventory/store"));
        }
        die();
    }
}
?>
<?php require_once SHARED_PATH . '/general_header.php'; ?>

<?php require_once SHARED_PATH . '/table_header.php'; ?>
<!-- Left Sidebar End -->

<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->
<div class="content-page">
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="page-title-box">
                        <h4 class="page-title">
                            Transfer Product
                        </h4>
                    </div>
                </div>
            </div>
            <!-- end row -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-20">
                        <div class="card-body">
                            <?php echo Kwed::display_errors($store->errors); ?>
                            <form class="needs-validation"
                                action="<?php print Kwed::h(get_current_path() . "?id_numb=" . Kwed::h($store->id_number)) ?>"
                                method="POST">
                                <div class="form-row">
                                    <div class="col-md-4 mb-4">
                                        <label for="validationCustom01">Product Name</label>
                                        <input required value="<?php print Kwed::h($store->name) ?>" readonly
                                            type="text" class="form-control" id="validationCustom01">
                                    </div>

                                    <div class="col-md-4 mb-4">
                                        <label for="validationCustom01">Stock In</label>
                                        <input value="<?php print Kwed::h($store->stock_in) ?>" readonly type="number"
                                            class="form-control" id="validationCustom01">
                                    </div>

                                    <div class="col-md-4 mb-4">
                                        <label for="validationCustom01">Re Order</label>
                                        <input value="<?php print Kwed::h($store->re_order) ?>" readonly type="number"
                                            class="form-control" id="validationCustom01">
                                    </div>

                                </div>
                                <div class="form-row">
                                    <div class="col-md-4 mb-4">
                                        <label for="validationCustom01">Cost Price</label>
                                        <input required value="<?php print Kwed::h($store->cost_price) ?>" type="number"
                                            class="form-control" id="validationCustom01">
                                    </div>

                                    <div class="col-md-4 mb-4">
                                        <label for="validationCustom01">Selling Price</label>
                                        <input required value="<?php print Kwed::h($store->selling_price) ?>"
                                            type="number" class="form-control" id="validationCustom01">
                                    </div>

                                    <div class="col-md-4 mb-4">
                                        <label for="validationCustom01">Qty</label>
                                        <input required value="<?php print Kwed::h("") ?>" name="qty" type="number" step="0.01"
                                            class="form-control" id="validationCustom01" required>
                                        <div class="invalid-feedback">
                                            Please enter a category name!
                                        </div>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="col-md-4 mb-4">
                                        <div id="select" class="form-group mb-4">
                                            <label>Choose Destination</label>
                                            <select required name="department" class="custom-select" required>
                                                <option value="" selected disabled>Choose</option>
                                                <?php foreach (Department::get() as $key => $department): ?>
                                                    <option value="<?php print Kwed::h($department['id']) ?>">
                                                        <?php print strtoupper($department['name']) ?>
                                                    </option>
                                                <?php endforeach ?>
                                            </select>
                                            <div class="valid-feedback">Status Selected</div>
                                            <div class="invalid-feedback">
                                                Please Select the field
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button class="btn btn-gradient-danger mb-4 mt-3" type="submit">Transfer</button>
                        </div>
                        </form>
                    </div>
                </div>
            </div> <!-- end col -->
        </div> <!-- end row -->
    </div> <!-- container-fluid -->
</div> <!-- content -->

<?php require_once SHARED_PATH . '/general_footer.php'; ?>