<?php

require_once '../../private/initialize.php';

$start = $_GET['date'];

$end = $_GET['date2'];

$user_id = $_GET['user_id'] ?? '';

?>

<style>
  @media print {
    #printoff {
      display: none;
    }
  }
</style>

<title><?php print Mike::h($siteinfo->company_name) ?></title>
<!--<body onLoad="window.print(); window.onfocus=function(){ window.location='tablet/sales.php'; }" topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0">-->
<body  topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0" onLoad="window.print();">

  <!--<p align="left" id="printoff"><a href="tablet/sales.php" style="text-decoration: none; color:#0099CC; font-size: 20px">&lsaquo; Back</a></p>-->

  <table width="300px" cellspacing="1" cellpadding="2"
    style="font-size: 14px; font-family: Arial, Helvetica, sans-serif">
    <tr>
      <!--<td><img src="tools/logo.png" border="0" width="38px" height="40px"></td>-->
      <td align="center" colspan="2">
        <div style="width: 40px; margin-bottom: 3px"><img src="<?php print Mike::url_for("/images/login-logo.png") ?>"
            border="0" width="100%"></div>
        <font face="arial" size="4" color="#000000"><b><?php print Mike::h($siteinfo->company_name) ?></b><br />
          <font size="2"><?php print Mike::h($siteinfo->company_address) ?></font>
        </font>
      </td>
    </tr>

    <tr>
      <td align="center" colspan="2" style="border-top: 1px solid #333333" height="25px">
        <font face="arial">End Of Day

          <?php

          if ($user_id == '') {
            //Do Nothing
          } else {

            $find_user = Admin::find_by_id($user_id);

            print " For " . Mike::f($find_user->username);
          }

          ?>
        </font>
      </td>
    </tr>

    <tr>
      <td align="center" colspan="2" height="25px">
        <font face="arial">

          <?php
          print Mike::h(date("D M j  Y", strtotime($start)) . " - " . date("D M j  Y", strtotime($end)));

          ?>
        </font>
      </td>
    </tr>

    <tr>
      <td height="23px" style="border-bottom: 1px solid #333333" colspan="2"></td>
    </tr>
  </table>
  <table width="300px" cellspacing="0" cellpadding="2"
    style="font-size: 14px; font-family: Arial, Helvetica, sans-serif">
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
          <b>AMOUNT</b>
        </font>
      </td>
    </tr>
    <tr>

      <?php
      $allTrackingNumbers = [];

      function getTrackingNumbers($startDate, $endDate, $user_id)
      {
        global $db;

        $sql = " SELECT * FROM `transactions` ";

        $sql .= " WHERE (date_only BETWEEN '" . $db->escape_string($startDate) . "' AND '" . $db->escape_string($endDate) . "') ";

        $sql .= "AND sold_by = '" . Mike::e($user_id) . "' ";

        $result = $db->query($sql);
        $trackingNumbers = [];

        if ($result) {
          while ($row = $result->fetch_assoc()) {
            $trackingNumbers[] = $row['tracking_no'];
          }
        }

        return $trackingNumbers;
      }


      $sql = " SELECT product_id, SUM(qty_sold) AS qty_sold, sum(total_amount) AS total FROM `transactions` ";

      $sql .= " WHERE (date_only BETWEEN '" . $db->escape_string($start) . "' AND '" . $db->escape_string($end) . "') ";

      if ($user_id == '') {
        //Do Nothing
      } else {

        $sql .= "AND sold_by = '" . Mike::e($user_id) . "' ";

        $allTrackingNumbers = array_merge($allTrackingNumbers, getTrackingNumbers($db->escape_string($start), $db->escape_string($end), $user_id));
      }

      $sql .= " GROUP by product_id ORDER BY product_id ";

      // print $sql;

      // die();
      $totalAmount = 0;

      $result = mysqli_query($db, $sql);
      while ($row = mysqli_fetch_assoc($result)) {

        $product = Store::find_by_idnumb($row['product_id']);
      ?>
    <tr>
      <td style="line-height: 1.1em">
        <font face="arial">
          <?php print Mike::h($product->name) ?><br></font>
      </td>
      <td align="center" style="line-height: 1.1em">
        <font face="arial">
          <?php print number_format($row['qty_sold']) ?><br></font>
      </td>
      <td align="right" style="line-height: 1.1em">
        <font face="arial">
          <?php $totalAmount += $row['total']; ?>
          <?php print NAIRA . number_format($row['total'], 2) ?><br></font>
      </td>
    </tr>

  <?php } ?>

  </tr>

  <tr>
    <td colspan="4" valign="top" style="border-top: 2px solid #333">
      <?php
      $sql_total = "SELECT SUM(amount) AS amount FROM complementary  ";
      $sql_total .= " WHERE (date_only BETWEEN '" . Mike::e($start) . "' AND '" . Mike::e($end) . "') ";

      if ($user_id == '') {
        //Do Nothing
      } else {
        $trackingNumbersImploded = "'" . implode("','", $allTrackingNumbers) . "'";
        $sql_total .= " AND `tracking_no` IN ($trackingNumbersImploded)";
        // $sql_total .= "AND user_id = '" . Mike::e($user_id) . "' ";
      }

      $sql_total_result = $db->query($sql_total);

      $sql_total_row = $sql_total_result->fetch_assoc();

      $sql_total_result->free();

      $complimentaryAmount = $sql_total_row['amount'];

      // DISCOUNT QUERY
      $sql_total = "SELECT SUM(amount) AS amount FROM discount  ";

      $sql_total .= " WHERE (date_only BETWEEN '" . Mike::e($start) . "' AND '" . Mike::e($end) . "') ";

      if ($user_id == '') {
        //Do Nothing
      } else {
        $trackingNumbersImploded = "'" . implode("','", $allTrackingNumbers) . "'";
        $sql_total .= " AND `tracking_no` IN ($trackingNumbersImploded)";
        // $sql_total .= "AND waiter_id = '" . Mike::e($user_id) . "' ";
      }

      $sql_total_result = $db->query($sql_total);

      $sql_total_row = $sql_total_result->fetch_assoc();

      $sql_total_result->free();

      $discountAmount = $sql_total_row['amount'];
      ///////
      $vat_service_charges = "SELECT SUM(`vat`) AS `vat_sum`, SUM(`service_charge`) AS `service_charge_sum`, SUM(`consumer_tax`) AS `consumer_tax_sum` FROM `vat_service_charges` ";
      $vat_service_charges .= " WHERE (date BETWEEN '" . Mike::e($start) . "' AND '" . Mike::e($end) . "') AND `type` = 'successful' ";

      // if (isset($user_id) && !empty($user_id)) {
      //   $trackingNumbersImploded = "'" . implode("','", $allTrackingNumbers) . "'";
      //   $vat_service_charges .= " AND `tracking_no` IN ($trackingNumbersImploded)";
      // } 

      if ($user_id == '') {
        //Do Nothing
      } else {
        $vat_service_charges .= "AND user_id = '" . Mike::e($user_id) . "' ";
      }
      
      $vat_service_charges_db= $db->query($vat_service_charges);
      $vat_service_charges_row = $vat_service_charges_db->fetch_assoc();
      $vat_service_charges_db->free();
      ?>

      <table width="100%" cellpadding="1" cellspacing="0">
        <tr>

          <td valign="top">
            <table width="100%" cellpadding="1" cellspacing="0" style="font-size: 13px">

              <tr>
                <td style="border-top: 0px dotted #333333" height="30px" align="right">
                  <font face="arial">Total:</font>
                </td>
                <td style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333" height="30px"
                  align="right">
                  <font face="arial"><b>
                      <?php print NAIRA . Mike::h(number_format($totalAmount, 2)); ?>
                      <?php
                      /*
                      $sql_total = "SELECT SUM(total_amount) AS total_amount FROM receipt  ";
                      $sql_total .= " WHERE (date_only BETWEEN '" . Mike::e($start) . "' AND '" . Mike::e($end) . "') ";

                      if ($user_id == '') {
                        //Do Nothing
                      } else {

                        // $sql_total .= "AND user_id = '" . Mike::e($user_id) . "' ";
                        $trackingNumbersImploded = "'" . implode("','", $allTrackingNumbers) . "'";
                        $sql_total .= " AND `tracking_code` IN ($trackingNumbersImploded)";
                      }

                      $result = $db->query($sql_total);

                      $row = $result->fetch_assoc();
                      // $totalAmount = $row['total_amount'];
                      // print NAIRA . Mike::h(number_format($row['total_amount'], 2));

                      print NAIRA . Mike::h(number_format($row['total_amount'], 2));
                      */
                      ?>
                </td>
              </tr>

              <tr>
                <td style="border-top: 0px dotted #333333" height="30px" align="right">
                  <font face="arial">Total <br> + <br> VAT:</font>
                </td>
                <td style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333" height="30px"
                  align="right">
                  <font face="arial"><b>
                      <?php

                      $sql_total = "SELECT SUM(total_amount) AS total_amount FROM receipt  ";

                      $sql_total .= " WHERE (date_only BETWEEN '" . Mike::e($start) . "' AND '" . Mike::e($end) . "') ";

                      if ($user_id == '') {
                        //Do Nothing
                      } else {

                        // $sql_total .= "AND user_id = '" . Mike::e($user_id) . "' ";
                        $trackingNumbersImploded = "'" . implode("','", $allTrackingNumbers) . "'";
                        $sql_total .= " AND `tracking_code` IN ($trackingNumbersImploded)";
                      }

                      $result = $db->query($sql_total);

                      $row = $result->fetch_assoc();
                      // $totalAmount = $row['total_amount'];
                      // print NAIRA . Mike::h(number_format($row['total_amount'], 2));

                      print NAIRA . Mike::h(number_format($totalAmount+$vat_service_charges_row['vat_sum'], 2));

                      ?>
                </td>
              </tr>

              <tr>
                <td style="border-top: 0px dotted #333333" height="30px" align="right">
                  <font face="arial">Actual Sales:</font>
                </td>
                <td style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333" height="30px"
                  align="right">
                  <font face="arial"><b>
                      <?php
                      $actualAmount = $totalAmount - ($complimentaryAmount + $discountAmount);

                      print NAIRA . Mike::h(number_format($actualAmount, 2));
                      ?>
                    </b></font>
                </td>

              </tr>
            </table>
          </td>
          <td>&nbsp;</td>
          <td valign="top" style="border-left: 1px solid #333">
            <table width="100%" cellpadding="1" cellspacing="0" style="font-size: 13px">
              <tr>
                <td style="border-top: 0px dotted #333333" height="30px" align="right">
                  <font face="arial">Cash:</font>
                </td>
                <td style="border-top: 0px dotted #333333" height="30px" align="right">
                  <font face="arial"><?php

                                      $sql_total = "SELECT SUM(amount) AS amount, SUM(change_remaining) AS change_remaining FROM cash  ";

                                      $sql_total .= " WHERE (date_only BETWEEN '" . Mike::e($start) . "' AND '" . Mike::e($end) . "') ";

                                      if ($user_id == '') {
                                        //Do Nothing
                                      } else {

                                        // $sql_total .= "AND user_id = '" . Mike::e($user_id) . "' ";
                                        $trackingNumbersImploded = "'" . implode("','", $allTrackingNumbers) . "'";
                                        $sql_total .= " AND `tracking_no` IN ($trackingNumbersImploded)";
                                      }

                                      $sql_total_result = $db->query($sql_total);

                                      $sql_total_row = $sql_total_result->fetch_assoc();

                                      $sql_total_result->free();

                                      $cash_minus_change = $sql_total_row['amount'] - $sql_total_row['change_remaining'];
                                      print NAIRA . number_format($cash_minus_change, 2);

                                      ?></font>
                </td>
              </tr>

              <tr>
                <td style="border-top: 0px solid #333333" height="30px" align="right">
                  <font face="arial">POS:</font>
                </td>
                <td style="border-top: 0px solid #333333" height="30px" align="right">
                  <font face="arial">
                    <?php

                    $sql_total = "SELECT SUM(amount) AS amount FROM pos  ";

                    $sql_total .= " WHERE (date_only BETWEEN '" . Mike::e($start) . "' AND '" . Mike::e($end) . "') ";

                    if ($user_id == '') {
                      //Do Nothing
                    } else {

                      // $sql_total .= "AND user_id = '" . Mike::e($user_id) . "' ";
                      $trackingNumbersImploded = "'" . implode("','", $allTrackingNumbers) . "'";
                      $sql_total .= " AND `tracking_no` IN ($trackingNumbersImploded)";
                    }

                    $sql_total_result = $db->query($sql_total);

                    $sql_total_row = $sql_total_result->fetch_assoc();

                    $sql_total_result->free();

                    print NAIRA . number_format($sql_total_row['amount'], 2);

                    ?>

                  </font>
                </td>
              </tr>
              <tr>
                <td height="30px" align="right">
                  <font face="arial">Transfer:</font>
                </td>
                <td height="30px" align="right">
                  <font face="arial"><?php

                                      $sql_total = "SELECT SUM(amount) AS amount FROM transfer  ";

                                      $sql_total .= " WHERE (date_only BETWEEN '" . Mike::e($start) . "' AND '" . Mike::e($end) . "') ";

                                      if ($user_id == '') {
                                        //Do Nothing
                                      } else {

                                        // $sql_total .= "AND user_id = '" . Mike::e($user_id) . "' ";
                                        $trackingNumbersImploded = "'" . implode("','", $allTrackingNumbers) . "'";
                                        $sql_total .= " AND `tracking_no` IN ($trackingNumbersImploded)";
                                      }

                                      $sql_total_result = $db->query($sql_total);

                                      $sql_total_row = $sql_total_result->fetch_assoc();

                                      $sql_total_result->free();

                                      print NAIRA . number_format($sql_total_row['amount'], 2);

                                      ?></font>
                </td>
              </tr>

              <tr>
                <td height="30px" align="right">
                  <font face="arial">Complementary:</font>
                </td>
                <td height="30px" align="right">
                  <font face="arial">

                    <?php

                    print NAIRA . number_format($complimentaryAmount, 2);

                    ?>

                  </font>
                </td>
              </tr>

              <tr>
                <td height="30px" align="right">
                  <font face="arial">Discount:</font>
                </td>
                <td height="30px" align="right">
                  <font face="arial">
                    <?php

                    print NAIRA . number_format($discountAmount, 2);

                    ?>
                  </font>
                </td>
              </tr>

              <tr>
                <td height="30px" align="right"
                  style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333">
                  <font face="arial">Debt:</font>
                </td>
                <td height="30px" align="right"
                  style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333">
                  <font face="arial"><b>
                      <?php

                      $sql_total = "SELECT SUM(amount - amount_paid) AS amount FROM debt  ";

                      $sql_total .= " WHERE (date_only BETWEEN '" . Mike::e($start) . "' AND '" . Mike::e($end) . "') ";

                      $sql_total .= "AND cleared =  0 ";

                      if ($user_id == '') {
                        //Do Nothing
                      } else {
                        // $sql_total .= "AND user_id = '" . Mike::e($user_id) . "' ";
                        $trackingNumbersImploded = "'" . implode("','", $allTrackingNumbers) . "'";
                        $sql_total .= " AND `tracking_no` IN ($trackingNumbersImploded)";
                      }

                      $sql_total_result = $db->query($sql_total);

                      $sql_total_row = $sql_total_result->fetch_assoc();

                      $sql_total_result->free();

                      print NAIRA . number_format($sql_total_row['amount'], 2);

                      ?>
                    </b></font>
                </td>
              </tr>

              <tr>
                <td height="30px" align="right">
                  <font face="arial">VAT:</font>
                </td>
                <td height="30px" align="right">
                  <font face="arial">
                  <b><?= NAIRA . number_format($vat_service_charges_row['vat_sum'], 2); ?></b>                  
                  </font>
                </td>
              </tr>
              <tr>
                <td height="30px" align="right"
                  style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333">
                  <font face="arial">Service Charge:</font>
                </td>
                <td height="30px" align="right"
                  style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333">
                  <font face="arial">
                    <b><?= NAIRA . number_format($vat_service_charges_row['service_charge_sum'], 2) ?></b>
                  </font>
                </td>
              </tr>
              <tr>
                <td height="30px" align="right"
                  style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333">
                  <font face="arial">Consumer Tax:</font>
                </td>
                <td height="30px" align="right"
                  style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333">
                  <font face="arial">
                    <b><?= NAIRA . number_format($vat_service_charges_row['consumer_tax_sum'], 2) ?></b>
                  </font>
                </td>
              </tr>
            </table>
          </td>
        </tr>
      </table>
    </td>
  </tr>
  <tr>
    <td height="30px" colspan="4" align="center">
      <font face="arial">Printed BY: <b><?php print Mike::h($logged_user->username) ?> </b></font>
    </td>
  </tr>
  <tr>
    <td colspan="4" height="50px" align="center" style="border-top: 2px solid #333333">
      <!--<font face="arial" size="1"><b>T & C:</b> Service paid for: No refund of money after payment.</font>-->
      <div style="display: block; margin-top: 3px">
        <font face="arial"><b><i>Thank you for using Lexispos...</i></b></font>
      </div>
    </td>
  </tr>
  </table>
</body>