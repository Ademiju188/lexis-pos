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

?>

<?php



if (Kwed::is_post_request()) {

    $args = $_POST;

    // print_r($args);

    // print $store['qty'];

    // die();

    $store_arr = (array) $store;

    $store_arr['after_qty'] = (int) $store->stock_in + (int) $args['qty'];

    $store_arr['before_qty'] = $store->stock_in;

    $store_arr['stock_in'] = $store_arr['stock_in'] + $args['qty'];


    $store->merge_attributes($store_arr);

    $result = $store->save();

    if ($result) {

        $store_arr['product_id'] = $store->id_number;

        $store_arr['qty'] = $args['qty'];

        $store_arr['destination'] = "Store";

        // print_r($store_arr);

        // die();

        $report = new StoreInflow($store_arr);

        $result = $report->save();

        if ($result) {

            $session->message('Product Adjusted with success.');
            Kwed::redirect_to(Kwed::url_for("/inventory/store/"));

        }

    } else {

        // Show error and redisplay the form

    }

} else {

    // Display the form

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
                            Adjust Product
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
                                        <input value="<?php print Kwed::h($store->name) ?>" readonly type="text"
                                            class="form-control" id="validationCustom01">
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
                                    <div class="col-md-6 mb-4">
                                        <label for="validationCustom01">Cost Price</label>
                                        <input value="<?php print Kwed::h($store->cost_price) ?>" readonly type="number"
                                            class="form-control" id="validationCustom01">
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label for="validationCustom01">Selling Price</label>
                                        <input value="<?php print Kwed::h($store->selling_price) ?>" readonly
                                            type="number" class="form-control" id="validationCustom01">
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="col-md-6 mb-4">
                                        <label for="validationCustom01">Qty</label>
                                        <input value="<?php print Kwed::h("") ?>" name="qty" type="number"
                                            class="form-control" id="validationCustom01" step="0.01" required>
                                        <div class="invalid-feedback">
                                            Please enter a Quantity
                                        </div>
                                    </div>
                                </div>

                                <button class="btn btn-gradient-danger mb-4 mt-3" type="submit">Adjust</button>
                            </form>




                        </div>
                    </div>
                </div> <!-- end col -->
            </div> <!-- end row -->


        </div> <!-- container-fluid -->

    </div> <!-- content -->

    <?php require_once SHARED_PATH . '/general_footer.php'; ?>