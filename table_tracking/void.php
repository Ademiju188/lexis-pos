<?php require_once '../private/initialize.php';?>

<?php Mike::require_login();?>

<?php Role::allow('table_tracking');?>

<?php

$id = $_GET['id'];

$transaction = TempTransaction::find_by_id($id);

$product = Store::find_by_idnumber($transaction->product_id);

$user = Admin::find_by_id($transaction->sold_by);

if (!$transaction) {

    $session->message("Transaction not found");
    Mike::redirect_to(Mike::url_for("/table_tracking/"));
}

$sql = "SELECT * FROM bill WHERE tracking_code = '" . Mike::e($transaction->tracking_no) . "' ";

$result = $db->query($sql);

// if ($result->num_rows >= 1) {
//     $session->message("You can not void after receipt has been printed.");
//     Mike::redirect_to(Mike::url_for("/table_tracking/"));
// }

?>

<?php

if (Mike::is_post_request()) {

    $args = $_POST;

    $find_subcat = Store::find_by_idnumb($transaction->product_id);
    $subcat = SubCategory::find_by_id($find_subcat->subcat_id);

    // print_r($args);

    // Validate quantity - cannot void more than available
    if ($args['qty'] > $transaction->qty_sold) {
        $session->message("Cannot void more than the available quantity (" . $transaction->qty_sold . ")");
        Mike::redirect_to(Mike::url_for("/table_tracking/void?id=" . Mike::h($transaction->id)));
    }

    if ($args['qty'] == $transaction->qty_sold) {

        $new_qty = (int) $transaction->qty_sold - (int) $args['qty'];
        $new_total = (float) $product->selling_price * $new_qty;

        $sql = "INSERT INTO void (product_id,     reason,  user_id,   date_only,   time_only,qty,waiter_id, customer_name, customer_mobile) ";
        $sql .= "VALUES( ";
        $sql .= "'" . mysqli_real_escape_string($db, $transaction->product_id) . "', ";
        // $sql .="'".mysqli_real_escape_string($db,$transaction->tracking_no)."', ";
        $sql .= "'" . mysqli_real_escape_string($db, $args['reason']) . "', ";
        $sql .= "'" . mysqli_real_escape_string($db, $logged_user->id) . "', ";
        $sql .= "'" . mysqli_real_escape_string($db, $date_only) . "', ";
        $sql .= "'" . mysqli_real_escape_string($db, $time_only) . "', ";
        $sql .= "'" . mysqli_real_escape_string($db, $args['qty']) . "', ";
        $sql .= "'" . mysqli_real_escape_string($db, $transaction->sold_by) . "', ";
        $sql .= "'" . mysqli_real_escape_string($db, $args['customer_name']) . "', ";
        $sql .= "'" . mysqli_real_escape_string($db, $args['customer_mobile']) . "' ";
        $sql .= ") ";

        // print $sql;

        // die();
        mysqli_query($db, $sql);

        $sql = "UPDATE " . SELLING_POINT2 . " SET ";
        $sql .= "stock_in = stock_in + '" . mysqli_real_escape_string($db, $args['qty']) . "' ";
        $sql .= "WHERE id_number = '" . mysqli_real_escape_string($db, $transaction->product_id) . "' ";
        $result = mysqli_query($db, $sql);

        if ($result) {

            $transaction->delete($id);

            $sql = "INSERT INTO auth (product_id, tracking_no,user_id,sub_category,voided_by,qty) ";
            $sql .= "VALUES( ";
            $sql .= "'" . mysqli_real_escape_string($db, $transaction->product_id) . "', ";
            $sql .= "'" . mysqli_real_escape_string($db, $transaction->tracking_no) . "', ";
            $sql .= "'" . mysqli_real_escape_string($db, $transaction->sold_by) . "', ";
            $sql .= "'" . mysqli_real_escape_string($db, $subcat->name) . "', ";
            $sql .= "'" . mysqli_real_escape_string($db, $logged_user->id) . "', ";
            $sql .= "'" . mysqli_real_escape_string($db, $args['qty']) . "' ";
            $sql .= ") ";

            // print $sql;
            $result = mysqli_query($db, $sql);

            $session->message('Item voided with success.');
            Mike::redirect_to(Mike::url_for("/table_tracking/"));
        }

    } elseif (($args['qty'] >= 1) && ($args['qty'] < $transaction->qty_sold)) {

        $new_qty = (int) $transaction->qty_sold - (int) $args['qty'];
        $new_total = (float) $product->selling_price * $new_qty;

        // print $new_total;

        // die();

        $sql = "INSERT INTO void (product_id,     reason,  user_id,   date_only,   time_only,qty,waiter_id, customer_name, customer_mobile) ";
        $sql .= "VALUES( ";
        $sql .= "'" . mysqli_real_escape_string($db, $transaction->product_id) . "', ";
        // $sql .="'".mysqli_real_escape_string($db,$transaction->tracking_no)."', ";
        $sql .= "'" . mysqli_real_escape_string($db, $args['reason']) . "', ";
        $sql .= "'" . mysqli_real_escape_string($db, $logged_user->id) . "', ";
        $sql .= "'" . mysqli_real_escape_string($db, $date_only) . "', ";
        $sql .= "'" . mysqli_real_escape_string($db, $time_only) . "', ";
        $sql .= "'" . mysqli_real_escape_string($db, $args['qty']) . "', ";
        $sql .= "'" . mysqli_real_escape_string($db, $transaction->sold_by) . "', ";
        $sql .= "'" . mysqli_real_escape_string($db, $args['customer_name']) . "', ";
        $sql .= "'" . mysqli_real_escape_string($db, $args['customer_mobile']) . "' ";
        $sql .= ") ";

        // print $sql;

        // die();

        mysqli_query($db, $sql);

        $sql = "UPDATE " . SELLING_POINT . " SET ";
        $sql .= "stock_in = stock_in + '" . mysqli_real_escape_string($db, $args['qty']) . "' ";
        $sql .= "WHERE id_number = '" . mysqli_real_escape_string($db, $transaction->product_id) . "' ";
        mysqli_query($db, $sql);

        $sql = "UPDATE temp_transactions SET ";
        $sql .= "qty_sold = qty_sold - '" . mysqli_real_escape_string($db, $args['qty']) . "', ";
        $sql .= "total_amount = '" . Mike::e($new_total) . "' ";

        $sql .= "WHERE id = '" . mysqli_real_escape_string($db, $transaction->id) . "' ";
        // print $sql;
        $result = $db->query($sql);

        $sql = "INSERT INTO auth (product_id, tracking_no,user_id,sub_category,voided_by,qty) ";
        $sql .= "VALUES( ";
        $sql .= "'" . mysqli_real_escape_string($db, $transaction->product_id) . "', ";
        $sql .= "'" . mysqli_real_escape_string($db, $transaction->tracking_no) . "', ";
        $sql .= "'" . mysqli_real_escape_string($db, $transaction->sold_by) . "', ";
        $sql .= "'" . mysqli_real_escape_string($db, $subcat->name) . "', ";
        $sql .= "'" . mysqli_real_escape_string($db, $logged_user->id) . "', ";
        $sql .= "'" . mysqli_real_escape_string($db, $args['qty']) . "' ";
        $sql .= ") ";

        // print $sql;

        // die();
        $result = mysqli_query($db, $sql);

        if ($result) {
            $session->message('Item voided with success.');
            Mike::redirect_to(Mike::url_for("/table_tracking/"));
        }
    } else {
        $session->message("Please enter a valid quantity (1 to " . $transaction->qty_sold . ")");
        Mike::redirect_to(Mike::url_for("/table_tracking/void?id=" . Mike::h($transaction->id)));
    }

}

?>

<?php require_once SHARED_PATH . '/general_header.php';?>

<?php require_once SHARED_PATH . '/table_header.php';?>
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
              Void <?php print Mike::f($product->name)?> From Table (<?php print Mike::h($transaction->table_no)?>)
            </h4>
          </div>
        </div>
      </div>
      <!-- end row -->

      <div class="row">
        <div class="col-12">
          <div class="card m-b-20">
            <div class="card-body">



              <form class="needs-validation"
                action="<?php print Mike::h(get_current_path() . "?id=" . Mike::h($transaction->id))?>" method="POST">
                <div class="form-row">
                  <div class="col-md-6 mb-4">
                    <label for="validationCustom01">Product Name</label>
                    <input value="<?php print Mike::h($product->name)?>" readonly type="text" class="form-control"
                      id="validationCustom01">
                  </div>

                  <div class="col-md-6 mb-4">
                    <label for="validationCustom01">QTY</label>
                    <input value="<?php print Mike::h($transaction->qty_sold)?>" readonly type="number"
                      class="form-control" id="validationCustom01">
                  </div>
                </div>


                <div class="form-row">
                  <div class="col-md-6 mb-4">
                    <label for="validationCustom01">Waiter Name</label>
                    <input value="<?php print Mike::f($user->username)?>" readonly type="text" class="form-control"
                      id="validationCustom01">
                  </div>

                  <div class="col-md-6 mb-4">
                    <label for="validationCustom01">Table NO</label>
                    <input value="<?php print Mike::h($transaction->table_no)?>" readonly type="number"
                      class="form-control" id="validationCustom01">
                  </div>
                </div>

                <div class="form-row">
                  <div class="col-md-6 mb-4">
                    <label for="customer_name">Customer Name<span class="text-danger">*</span> </label>
                    <input type="text" class="form-control" id="customer_name" name="customer_name" required>
                  </div>

                  <div class="col-md-6 mb-4">
                    <label for="customer_mobile">Customer Mobile<span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="customer_mobile" name="customer_mobile" required>
                  </div>
                </div>

                <div class="form-row">
                  <div class="col-md-6 mb-4">
                    <label for="validationCustom01">Qty To Void</label>
                    <input value="<?php print Mike::h($transaction->qty_sold)?>" name="qty" type="number"
                      class="form-control" id="qty_to_void" min="1" max="<?php print Mike::h($transaction->qty_sold)?>" required>
                    <div class="invalid-feedback">
                      Please enter a valid quantity (1 to <?php print Mike::h($transaction->qty_sold)?>)!
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div id="select" class="form-group mb-4">
                      <label>Reason</label>
                      <select required name="reason" class="custom-select" required>

                        <option value="" selected disabled>Choose</option>

                        <?php foreach ($void_reasons as $key): ?>
                        <option value="<?php print Mike::h($key)?>">
                          <?php print Mike::h($key)?></option>
                        <?php endforeach?>

                      </select>
                      <div class="valid-feedback">Reason Selected</div>
                      <div class="invalid-feedback">
                        Please Select a reason
                      </div>
                    </div>
                  </div>
                </div>

                <button class="btn btn-gradient-danger mb-4 mt-3" type="submit">Void</button>
              </form>




            </div>
          </div>
        </div> <!-- end col -->
      </div> <!-- end row -->


    </div> <!-- container-fluid -->

  </div> <!-- content -->

  <?php require_once SHARED_PATH . '/general_footer.php';?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const qtyInput = document.getElementById('qty_to_void');
    const maxQty = <?php print Mike::h($transaction->qty_sold)?>;
    
    qtyInput.addEventListener('input', function() {
        const value = parseInt(this.value);
        
        if (value > maxQty) {
            this.setCustomValidity('Cannot void more than ' + maxQty + ' items');
            this.classList.add('is-invalid');
        } else if (value < 1) {
            this.setCustomValidity('Quantity must be at least 1');
            this.classList.add('is-invalid');
        } else {
            this.setCustomValidity('');
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
        }
    });
    
    // Validate on form submission
    document.querySelector('form').addEventListener('submit', function(e) {
        const value = parseInt(qtyInput.value);
        
        if (value > maxQty) {
            e.preventDefault();
            alert('Cannot void more than ' + maxQty + ' items');
            qtyInput.focus();
            return false;
        }
        
        if (value < 1) {
            e.preventDefault();
            alert('Quantity must be at least 1');
            qtyInput.focus();
            return false;
        }
    });
});
</script>