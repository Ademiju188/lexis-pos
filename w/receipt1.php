<?php require_once '../private/initialize.php';  ?>

<?php Mike::require_login();
?>


<?php $tracking_no = $_GET['tracking_no']; ?>

<?php $transaction =  TempTransaction::find_by_tracking_no($tracking_no);


if (!$transaction) {


  $session->message("Table Doesnt Exist");
  Mike::redirect_to(Mike::url_for("/w/"));
}


$check = Query::check_receipt_status($transaction->tracking_no);

if ($check->num_rows >= 1) {
  // $session->message('Please confirm if all item has been seen and served before printintg bill.');
  //  Mike::redirect_to(Mike::url_for("/"));
}

$sql = "SELECT * FROM receipt WHERE tracking_code = '" . Mike::e($transaction->tracking_no) . "' ";

$result = $db->query($sql);

if ($result->num_rows >= 1) {

  $session->message("Receipt already printed, if you are seeing this by mistake, please contact your manager.");
  Mike::redirect_to(Mike::url_for("/w/"));
}

?>


<html>

<head>

  <style>
    @media print {
      #printoff {
        display: none;
      }
    }
  </style>

  <title><?php print $company_name ?></title>
</head>

<body onload="window.print();">

  <table style="font-size: 14px; font-family: Arial, Helvetica, sans-serif" width="300px" cellspacing="1" cellpadding="2">
    <tbody>
      <tr>
        <!--<td><img src="tools/logo.png" border="0" width="38px" height="40px"></td>-->
        <td colspan="2" align="center">
          <div>
            <img style="height: 90px; width:90px;" class="img-fluid" src="<?php print Mike::url_for("/images/logos/" . $siteinfo->logo) ?>" alt="">
          </div>
          <font size="4" face="arial" color="#000000"><b><?php print $company_name ?></b><br>
            <font size="2">
              <?php print $siteinfo->company_address ?></font>
          </font>
        </td>
      </tr>

      <tr>
        <td colspan="2" style="border-top: 1px solid #333333" height="25px" align="center">
          <font face="arial">
            <strong>Receipt</strong>

            Table No: <b><?php print Mike::e($transaction->table_no); ?></b>
          </font>
        </td>
      </tr>

      <tr>
        <td colspan="2" height="25px" align="center">
          <font face="arial">Reciept No.: <b>
              <?php print Mike::e($transaction->tracking_no); ?>

            </b></font>
        </td>
      </tr>

      <tr>
        <td style="border-bottom: 1px solid #333333" colspan="2" height="23px">
          <div style="text-align: center;" bis_skin_checked="1">
            <font face="arial"><b><?php print date("F j, Y, g:i a"); ?></b></font>
          </div>

        </td>
      </tr>
    </tbody>
  </table>
  <table style="font-size: 14px; font-family: Arial, Helvetica, sans-serif" width="300px" cellspacing="0" cellpadding="2">
    <tbody>
      <tr>
        <td height="20px">
          <font face="arial">
            <b>ITEM</b>
          </font>
        </td>
        <td align="center">
          <font face="arial">
            <b>QTY</b>
          </font>
        </td>
        <td align="right">
          <font face="arial">
            <b>PRICE</b>
          </font>
        </td>
        <td align="right">
          <font face="arial">
            <b>AMOUNT</b>
          </font>
        </td>
      </tr>
      <tr>
      </tr>

      <?php foreach (TempTransaction::find_by_tracking_all($transaction->tracking_no) as $key):

        $product = Store::find_by_idnumb($key->product_id);

        $find_store = Store::find_by_idnumb($product->id_number);
      ?>

        <tr>

          <td style="line-height: 1.1em">
            <font face="arial">
              <?php print Mike::h($find_store->name) ?><br></font>
          </td>
          <td style="line-height: 1.1em" align="center">
            <font face="arial">

              <?php print Mike::h($key->qty_sold) ?>

              <br>
            </font>
          </td>
          <td style="line-height: 1.1em" align="right">
            <font face="arial">
              <?php print NAIRA . Mike::h(number_format($find_store->selling_price, 2)) ?><br></font>
          </td>
          <td style="line-height: 1.1em" align="right">
            <font face="arial">

              <?php

              $total_bill_amount = (float)$find_store->selling_price * (int)$key->qty_sold;

              print NAIRA . Mike::h(number_format($total_bill_amount, 2)) ?>

              <br>
            </font>
          </td>
        </tr>

      <?php endforeach; ?>

      <tr>
        <td colspan="4" style="border-top: 2px solid #333" valign="top">

          <table width="100%" cellspacing="0" cellpadding="1">
            <tbody>
              <tr>

                <td valign="top">
                  <table style="font-size: 13px" width="100%" cellspacing="0" cellpadding="1">

                    <tbody>
                      <tr>
                        <td style="border-top: 0px dotted #333333" height="30px" align="right">
                          <font face="arial">Total:</font>
                        </td>
                        <td style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333" height="30px" align="right">
                          <font face="arial"><b>
                              <?php

                              $sum_transactions = TempTransaction::sum_transaction($transaction->tracking_no);

                              print NAIRA . Mike::h(number_format($sum_transactions['total_amount'], 2)) ?>
                            </b></font>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </td>
                <td>&nbsp;</td>
                <td style="border-left: 1px solid #333" valign="top">
                  <table style="font-size: 13px" width="100%" cellspacing="0" cellpadding="1">
                    <tbody>
                      <tr>
                        <td style="border-top: 0px dotted #333333" height="30px" align="right">
                          <font face="arial">Discount:</font>
                        </td>
                        <td style="border-top: 0px dotted #333333" height="30px" align="right">
                          <font face="arial">
                            <?php

                            $discount = Query::discount($transaction->tracking_no);

                            $row_discount = $discount['discount'] ?? 0;

                            print NAIRA . number_format($row_discount, 2);

                            ?></font>
                        </td>
                      </tr>

                      <tr>
                        <td style="border-top: 0px solid #333333" height="30px" align="right">
                          <font face="arial">Amount Paying:</font>
                        </td>
                        <td style="border-top: 0px solid #333333" height="30px" align="right">
                          <font face="arial">

                            <?php

                            print NAIRA . Mike::h(number_format($sum_transactions['total_amount'], 2)) ?>


                          </font>
                        </td>
                      </tr>
                      <tr>
                        <td height="30px" align="right">
                          <font face="arial">Amount Paid:</font>
                        </td>
                        <td height="30px" align="right">
                          <font face="arial">

                            <?php

                            $temp_cash = "SELECT SUM(amount) AS amount FROM temp_cash WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "'  ";

                            $temp_cash_query = $db->query($temp_cash);

                            $temp_cash_result = $temp_cash_query->fetch_assoc();

                            $temp_cash_amount = (float)$temp_cash_result['amount'];



                            $temp_pos = "SELECT SUM(amount) AS amount FROM temp_pos WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "'  ";

                            $temp_pos_query = $db->query($temp_pos);

                            $temp_pos_result = $temp_pos_query->fetch_assoc();

                            $temp_pos_amount = (float)$temp_pos_result['amount'];


                            $temp_transfer = "SELECT SUM(amount) AS amount FROM temp_transfer WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "'  ";

                            $temp_transfer_query = $db->query($temp_transfer);

                            $temp_transfer_result = $temp_transfer_query->fetch_assoc();

                            $temp_transfer_amount = (float)$temp_transfer_result['amount'];

                            $total_temp_transaction =  $temp_cash_amount + $temp_pos_amount + $temp_transfer_amount;



                            print NAIRA . number_format($total_temp_transaction, 2);

                            ?>

                          </font>
                        </td>
                      </tr>

                      <tr>
                        <td height="30px" align="right">
                          <font face="arial">TIP:</font>
                        </td>
                        <td height="30px" align="right">
                          <font face="arial">₦0.00</font>
                        </td>
                      </tr>

                      <tr>

                        <td style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333" height="30px" align="right">
                          <font face="arial">

                            Change:

                          </font>
                        </td>
                        <td style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333" height="30px" align="right">
                          <font face="arial"><b>

                              <?php


                              // FIXED: Calculate change based on amount paid vs total amount
                              $total_change = $total_temp_transaction - (float)$sum_transactions['total_amount'];



                              print NAIRA . number_format($total_change, 2);
                              ?>




                            </b></font>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </td>

              </tr>
            </tbody>
          </table>

        </td>
      </tr>

      <tr>
        <td colspan="4" height="40px" align="left"><br>
          <font size="2" face="arial"><b>PAID WITH </b>

            <?php


            // temp_cash_amount
            // temp_pos_amount
            // temp_transfer_amount

            if (($temp_cash_amount >= 1) && ($temp_pos_amount < 1) && ($temp_transfer_amount < 1)) {

              print "(Cash " . NAIRA . number_format($temp_cash_amount, 2) . ")";
            } elseif (($temp_pos_amount >= 1) && ($temp_cash_amount < 1) && ($temp_transfer_amount < 1)) {

              print "(POS " . NAIRA . number_format($temp_pos_amount, 2) . ")";
            } elseif (($temp_transfer_amount >= 1) && ($temp_pos_amount < 1) && ($temp_cash_amount < 1)) {

              print "(Transfer " . NAIRA . number_format($temp_transfer_amount, 2) . ")";
            } elseif ($temp_pos_amount >= 1 && $temp_transfer_amount >= 1 && $temp_cash_amount >= 1) {

              print "(POS " . NAIRA . number_format($temp_pos_amount, 2) . ", Transfer " . NAIRA . number_format($temp_transfer_amount, 2) . ", Cash " . NAIRA . number_format($temp_cash_amount, 2) . ")";
            } elseif ($temp_cash_amount >= 1 && $temp_pos_amount >= 1) {

              print "(Cash " . NAIRA . number_format($temp_cash_amount, 2) . ", POS " . NAIRA . number_format($temp_pos_amount, 2) . ")";
            } elseif ($temp_cash_amount >= 1 && $temp_transfer_amount >= 1) {

              print "(Cash " . NAIRA . number_format($temp_cash_amount, 2) . ", Transfer " . NAIRA . number_format($temp_transfer_amount, 2) . ")";
            } elseif ($temp_pos_amount >= 1 && $temp_transfer_amount >= 1) {

              print "(POS " . NAIRA . number_format($temp_pos_amount, 2) . ", Transfer " . NAIRA . number_format($temp_transfer_amount, 2) . ")";
            }


            ?>



          </font><br><br>
        </td>
      </tr>
      <tr>
        <td colspan="4" height="30px" align="center">
          <font face="arial">Attendant: <b><?php

                                            print $username;

                                            ?> </b></font>
        </td>
      </tr>
      <tr>
        <td colspan="4" style="border-top: 2px solid #333333" height="50px" align="center"><!--<font face="arial" size="1"><b>T & C:</b> Service paid for: No refund of money after payment.</font>-->
          <div style="display: block; margin-top: 3px" bis_skin_checked="1">
            <font face="arial"><b><i>Powered by Jomax Computers +2348063908486</i></b></font>
          </div>
        </td>
      </tr>
    </tbody>
  </table>

  <br>
  <!-- <b>Warning</b>:  Undefined property: Site::$send_sms in <b>C:\xampp\htdocs\mike\dynasty\w\print_reciept.php</b> on line <b>350</b><br> -->
</body>

</html>


<?php


// Move data to the master tables

$message = " printed cashier's copy for table " . $transaction->table_no . " with tracking no " . $transaction->tracking_no;

Notification::postNotification($logged_user, $message);

//// Changes Make From Emmanuel Start Here

$trackingCode = $transaction->tracking_no;
$getUsername = explode('_', $trackingCode);
$water_code = $getUsername[0];

$sql_waiter = "SELECT `id`, `username` FROM `users` WHERE `username` = '$water_code'";
$waiter_username_db = $db->query($sql_waiter);
$waiterData = $waiter_username_db->fetch_assoc();
$waiterId = $waiterData['id'];
$waiterUsername = $waiterData['username'];

/////// Chenges End Here

$sql_cash = "

INSERT INTO cash(amount, tracking_no,   date_only,  time_only,  user_id, change_remaining)
 SELECT amount, tracking_no, date_only, time_only,  user_id , " . $total_change . " FROM temp_cash
 WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "';


";

$sql_cash_result = $db->query($sql_cash);

$sql_update_cash = "UPDATE `cash` SET `user_id` = '$waiterId' WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "';";
$db->query($sql_update_cash);

$sql_pos = "

INSERT INTO pos(amount, tracking_no,   date_only,  time_only,  user_id )
 SELECT amount, tracking_no, date_only, time_only,  user_id  FROM temp_pos
 WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "';


";

$sql_pos_result = $db->query($sql_pos);

$sql_update_cash = "UPDATE `pos` SET `user_id` = '$waiterId' WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "';";
$db->query($sql_update_cash);


$sql_transfer = "

INSERT INTO transfer(amount, tracking_no,   date_only,  time_only,  user_id )
 SELECT amount, tracking_no, date_only, time_only,  user_id  FROM temp_transfer
 WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "';


";

$db->query($sql_transfer);
$sql_update_cash = "UPDATE `transfer` SET `user_id` = '$waiterId' WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "';";
$db->query($sql_update_cash);


$sql_transaction = "

INSERT INTO transactions(product_id,   qty_sold,  total_amount,  sold_by ,  tracking_no,   table_no,  seen , served,  sent,  date_only,   time_only,profit )
 SELECT product_id,   qty_sold,  total_amount,  sold_by ,  tracking_no,   table_no,  seen , served,  sent,  date_only,   time_only,profit  FROM temp_transactions
 WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "';

";

$db->query($sql_transaction);



$sql_receipt = "INSERT INTO receipt (tracking_code,   date_only,   time_only,   total_amount,  amount_paid,   user_id ) VALUES( ";

$sql_receipt  .= "'" . Mike::e($transaction->tracking_no) . "', ";

$sql_receipt  .= "'" . Mike::e($date_only) . "', ";

$sql_receipt  .= "'" . Mike::e($time_only) . "', ";

$sql_receipt  .= "'" . Mike::e($sum_transactions['total_amount']) . "', ";

$sql_receipt  .= "'" . Mike::e($total_temp_transaction) . "', ";

$sql_receipt  .= "'" . Mike::e($waiterId) . "' ";

$sql_receipt .= ")";

// print $sql_receipt;

$receipt_result  =  $db->query($sql_receipt);

$sql_received = "INSERT INTO received_cash (user_id,  table_no,  tracking_no,  amount,  date_only, time_only) VALUES( ";

$sql_received  .= "'" . Mike::e($waiterId) . "', ";

$sql_received  .= "'" . Mike::e($transaction->table_no) . "', ";

$sql_received  .= "'" . Mike::e($transaction->tracking_no) . "', ";

$sql_received  .= "'" . Mike::e($sum_transactions['total_amount']) . "', ";

$sql_received  .= "'" . Mike::e($date_only) . "', ";

$sql_received  .= "'" . Mike::e($time_only) . "' ";

$sql_received .= ")";

// print $sql_received;

$db->query($sql_received);


$sql_table = "UPDATE customers_table SET in_use = '0',  ";

$sql_table .= "tracking_no = '" . Mike::e(strtolower($waiterUsername)) . "_" . Mike::random_number() . "' ";

$sql_table .= "WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "' ";

$db->query($sql_table);


//Delete the transaction from the old table

$delete_temp = "DELETE FROM temp_transactions WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "'; ";

$db->query($delete_temp);


$delete_bill = "DELETE FROM bill WHERE tracking_code = '" . Mike::e($transaction->tracking_no) . "' ";

// $db->query($delete_bill);


$delete_cash = "DELETE FROM temp_cash WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "' ";

$db->query($delete_cash);


$delete_pos = "DELETE FROM temp_pos WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "' ";

$db->query($delete_pos);

$delete_transfer = "DELETE FROM temp_transfer WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "' ";

$db->query($delete_transfer);
