<?php require_once '../private/initialize.php';?>

<?php Mike::require_login();?>

<?php Role::allow('table_tracking');?>

<?php

$tracking_no = $_GET['tracking_no'];

$transaction = TempTransaction::find_by_tracking_no($tracking_no);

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

    $args = $_POST['void'];

    // print count($args);
    // print_r($args);

    //find the product and begin updates

    foreach ($args as $key) {

        $temp = TempTransaction::find_by_id($key);

        if ($temp) {

            $sql = "UPDATE " . SELLING_POINT2 . " SET ";
            $sql .= "stock_in = stock_in + '" . Mike::e($temp->qty_sold) . "' ";
            $sql .= "WHERE id_number = '" . Mike::e($temp->product_id) . "' ";

            // print $sql;
            $result = mysqli_query($db, $sql);

            if ($result) {

                $sql = "INSERT INTO void (product_id,     reason,  user_id,   date_only,   time_only,qty,waiter_id, customer_name, customer_mobile) ";
                $sql .= "VALUES( ";
                $sql .= "'" . Mike::e($temp->product_id) . "', ";
                // $sql .="'".Mike::e($temp->tracking_no)."', ";
                $sql .= "'" . Mike::e($_POST['reason']) . "', ";
                $sql .= "'" . Mike::e($logged_user->id) . "', ";
                $sql .= "'" . Mike::e($date_only) . "', ";
                $sql .= "'" . Mike::e($time_only) . "', ";
                $sql .= "'" . Mike::e($temp->qty_sold) . "', ";
                $sql .= "'" . mysqli_real_escape_string($db, $transaction->sold_by) . "', ";
                $sql .= "'" . mysqli_real_escape_string($db, $_POST['customer_name']) . "', ";
                $sql .= "'" . mysqli_real_escape_string($db, $_POST['customer_mobile']) . "' ";
                $sql .= ") ";

                mysqli_query($db, $sql);

            }

        }

    }

    $sql_delete = "DELETE FROM temp_transactions WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "' ";

    $result_delete = $db->query($sql_delete);

    // FIXED: Also delete from temp_cash, temp_pos, and temp_transfer for complete cleanup
    $sql_cash = "DELETE FROM temp_cash WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "' ";
    $db->query($sql_cash);

    $sql_pos = "DELETE FROM temp_pos WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "' ";
    $db->query($sql_pos);

    $sql_transfer = "DELETE FROM temp_transfer WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "' ";
    $db->query($sql_transfer);

    if ($result_delete) {

        $session->message("Item Voided");
        Mike::redirect_to(Mike::url_for("/table_tracking/"));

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
            <h4 class="page-title">Void All Items From Table (<?php print Mike::h($transaction->table_no)?>)</h4>
          </div>
        </div>
      </div>
      <!-- end row -->

      <div class="row">
        <div class="col-12">
          <div class="card m-b-20">
            <div class="card-body">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">Product Name</th>
                    <th scope="col">QTY</th>
                    <th scope="col">Amount</th>
                    <th scope="col">Time</th>
                  </tr>
                </thead>
                <tbody>

                  <?php

$i = 1;

$to_void = TempTransaction::find_by_tracking_all($tracking_no);
foreach ($to_void as $key):

    $product = Store::find_by_idnumber($key->product_id);

    ?>
                  <tr>
                    <th scope="row"><?php print $i++?></th>
                    <td><?php print Mike::h($product->name)?></td>
                    <td><?php print Mike::h($key->qty_sold)?></td>
                    <td><?php print NAIRA . Mike::h(number_format($key->total_amount, 2))?></td>
                    <td><?php print NAIRA . Mike::h(number_format($key->total_amount, 2))?></td>
                  </tr>
                  <?php endforeach;?>
                </tbody>
              </table>


              <form class="needs-validation" novalidate
                action="<?php print Mike::h(get_current_path() . "?tracking_no=" . Mike::h($transaction->tracking_no))?>"
                method="POST">

                <?php foreach ($to_void as $key): ?>

                <input type="hidden" name="void[]" value="<?php print Mike::h($key->id)?>">

                <?php endforeach;?>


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
                  <div class="col-md-12 mb-4">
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