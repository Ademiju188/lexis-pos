<?php 

require_once '../private/initialize.php';

Mike::require_login(); 

$tracking_no = $_GET['tracking_no'];
$transaction = Transaction::find_by_track_number($tracking_no);
$site = (object) Site::find_by_id(1);

if (!$transaction) {
    $session->message("Table Doesnt Exist");
    Mike::redirect_to(Mike::url_for("/w/"));
}

// Check receipt status (commented out redirect to allow receipt display)
$check = Query::check_receipt_status($transaction->tracking_no);
$has_unserved_items = ($check->num_rows >= 1);

// Check if receipt already exists (but don't redirect - just for display purposes)
$sql = "SELECT * FROM receipt WHERE tracking_code = '" . Mike::e($transaction->tracking_no) . "' ";
$result = $db->query($sql);
$receipt_exists = ($result->num_rows >= 1);

//// Changes Make From Emmanuel Start Here

$sql = "SELECT `assigned_to` FROM `customers_table` WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "' ";
$getWaiterCode = $db->query($sql)->fetch_assoc();
$water_code = $getWaiterCode['assigned_to'];

$userId = $result->fetch_assoc()['user_id'];

$sql_waiter = "SELECT `id`, `username` FROM `users` WHERE `id` = '$userId'";
$waiterData = $db->query($sql_waiter)->fetch_assoc();
$waiterId = $waiterData['id'];
$waiterUsername = $waiterData['username'];


$vats = 0.00;
$serviceCharges = 0.00;
$consumerTaxes = 0.00;

function calculateTotal($subtotal, $vat = 0, $serviceCharge = 0, $consumer_tax = 0)
{
    $subtotal = is_numeric($subtotal) ? $subtotal : 0;
    $serviceCharge = is_numeric($serviceCharge) ? $serviceCharge : 0;
    $vatRate = is_numeric($vat) ? $vat : 0;
    $consumer_tax = is_numeric($consumer_tax) ? $consumer_tax : 0;

    $totalAmount = round($subtotal + $vatRate + $serviceCharge + $consumer_tax);

    return $totalAmount;
}

function calculateVat($subtotal, $vatRate = 0)
{
    $subtotal = is_numeric($subtotal) ? $subtotal : 0;
    $vatRate = is_numeric($vatRate) ? $vatRate : 0;

    $vatAmount = ($vatRate / 100) * $subtotal;

    return round($vatAmount);
}

function calculateServiceCharge($subtotal)
{
    global $site;
    $calculateServiceCharge = ($site->service_charge_type === 'percentage') ? ($subtotal / 100) * $site->service_charge : $site->service_charge;
    return round($calculateServiceCharge, 2);
}

function calculateConsumerTax(float $serviceCharge = 0.0): float
{
    global $site;
    $calculateConsumerTax = ($site->consumer_tax / 100) * $serviceCharge;
    return round($calculateConsumerTax, 2);
}
$sum_transactions = Transaction::sum_transaction($transaction->tracking_no);
$sum_transactions = $sum_transactions['total_amount'];

// FIXED: Only use temp_transactions total_amount, exclude temp_cash, temp_pos, temp_transfer from total calculations
$vats = calculateVat($sum_transactions, $site->vat);
$serviceCharges = calculateServiceCharge($sum_transactions);
$consumerTaxes = calculateConsumerTax($serviceCharges);

$totalAmount = calculateTotal($sum_transactions, $vats, $serviceCharges, $consumerTaxes);

// Calculate happy hour and premium hour amounts for display only (no database operations)
$happyHour = new HappyHourNotifier(
    $siteinfo->happy_hour,
    $siteinfo->hh_start_time,
    $siteinfo->hh_end_time
);
if ($happyHour->isActive()) {
    $happyHourAmount = $totalAmount * ($siteinfo->happy_hour / 100);
    $totalAmount -= $happyHourAmount;
    $totalAmount = floor($totalAmount * 100) / 100;
}

$premiumHour = new PremiumHourNotifier(
    $siteinfo->premium_hour, 
    $siteinfo->ph_start_time, 
    $siteinfo->ph_end_time 
);
if ($premiumHour->isActive()) {
    $premiumHourAmount = $totalAmount * ($siteinfo->premium_hour / 100);
    $totalAmount += $premiumHourAmount;
    $totalAmount = floor($totalAmount * 100) / 100;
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
    <table style="font-size: 14px; font-family: Arial, Helvetica, sans-serif" width="300px" cellspacing="1"
        cellpadding="2">
        <tbody>
            <tr>
                <!--<td><img src="tools/logo.png" border="0" width="38px" height="40px"></td>-->
                <td colspan="2" align="center">
                    <div>
                        <img style="height: 90px; width:90px;" class="img-fluid"
                            src="<?php print Mike::url_for("/images/logos/" . $siteinfo->logo) ?>" alt="">
                    </div>
                    <font size="4" face="arial" color="#000000"><b><?php print $company_name ?></b><br>
                        <font size="2">
                            <?php print $siteinfo->company_address ?>
                        </font>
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
    <table style="font-size: 14px; font-family: Arial, Helvetica, sans-serif" width="300px" cellspacing="0"
        cellpadding="2">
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

            <?php
            $transactions = Transaction::find_by_tracking_all($transaction->tracking_no);
            $productData = [];
            foreach ($transactions as $key) {
                $product = Store::find_by_idnumb($key->product_id);
                if (!$product)
                    continue;

                $find_store = Store::find_by_idnumb($product->id_number);
                if (!$find_store)
                    continue;
                if (!isset($productData[$find_store->id_number])) {
                    $productData[$find_store->id_number] = [
                        'name' => $find_store->name,
                        'selling_price' => $product->selling_price,
                        'qty_sold' => 0,
                    ];
                }

                // Accumulate quantity
                $productData[$find_store->id_number]['qty_sold'] += $key->qty_sold;
            }

            foreach ($productData as $id_number => $data):
                $total_bill_amount = (float) $data['selling_price'] * (int) $data['qty_sold'];
                ?>
                <tr>
                    <td style="line-height: 1.1em">
                        <font face="arial">
                            <?php print Mike::h($data['name']) ?><br>
                        </font>
                    </td>
                    <td style="line-height: 1.1em" align="center">
                        <font face="arial">
                            <?php print Mike::h($data['qty_sold']) ?><br>
                        </font>
                    </td>
                    <td style="line-height: 1.1em" align="right">
                        <font face="arial">
                            <?php print NAIRA . Mike::h(number_format($data['selling_price'], 2)) ?><br>
                        </font>
                    </td>
                    <td style="line-height: 1.1em" align="right">
                        <font face="arial">
                            <?php print NAIRA . Mike::h(number_format($total_bill_amount, 2)) ?><br>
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
                                                <td style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333"
                                                    height="30px" align="right">
                                                    <font face="arial"><b>
                                                            <?php
                                                            print NAIRA . number_format($sum_transactions, 2);
                                                            ?>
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
                                            <?php if ((int) $site->vat): ?>
                                                <tr>
                                                    <td height="30px" align="right">
                                                        <font face="arial">VAT (<?= $site->vat ?>%):</font>
                                                    </td>
                                                    <td height="30px" align="right">
                                                        <font face="arial" </font>
                                                            <?php
                                                            echo NAIRA . number_format($vats);
                                                            ?>
                                                    </td>
                                                </tr>
                                            <?php endif; ?>

                                            <?php if ((int) $site->service_charge): ?>
                                                <tr>
                                                    <td height="30px" align="right">
                                                        <font face="arial">Service Charge:</font>
                                                    </td>
                                                    <td height="30px" align="right">
                                                        <font face="arial">₦<?= number_format($serviceCharges); ?></font>
                                                    </td>
                                                </tr>
                                            <?php endif; ?>

                                            <?php if ((int) $site->consumer_tax): ?>
                                                <tr>
                                                    <td height="30px" align="right">
                                                        <font face="arial">Consumer Tax:</font>
                                                    </td>
                                                    <td height="30px" align="right">
                                                        <font face="arial">₦<?= number_format($consumerTaxes); ?></font>
                                                    </td>
                                                </tr>
                                            <?php endif; ?>

                                            <tr>
                                                <td style="border-top: 0px dotted #333333" height="30px" align="right">
                                                    <font face="arial">Discount:</font>
                                                </td>
                                                <td style="border-top: 0px dotted #333333" height="30px" align="right">
                                                    <font face="arial">
                                                        <?php
                                                            // $discount = Query::discount($transaction->tracking_no);                                                        
                                                            $row_discount = 0.00;
                                                            $checkDiscount = $db->query("SELECT SUM(`amount`) as `total_amount` FROM `discount`  WHERE `tracking_no` = '$transaction->tracking_no'");
                                                            if ($checkDiscount->num_rows) {
                                                                $row_discount = $checkDiscount->fetch_assoc()['total_amount'] ?? 0.00;
                                                            }
                                                            print NAIRA . number_format($row_discount, 2);
                                                        ?>
                                                    </font>
                                                </td>
                                            </tr>
                                            <!-- <tr>
                        <td style="border-top: 0px solid #333333" height="30px" align="right">
                          <font face="arial">Amount Paying:</font>
                        </td>
                        <td style="border-top: 0px solid #333333" height="30px" align="right">
                          <font face="arial">

                            <?php
                            $sum_total_amount = Transaction::sum_transaction($transaction->tracking_no);
                            print NAIRA . Mike::h(number_format($sum_total_amount['total_amount'] - $row_discount, 2)) ?>


                          </font>
                        </td>
                      </tr> -->
                                            <tr>
                                                <td height="30px" align="right">
                                                    <font face="arial">Amount Paid:</font>
                                                </td>
                                                <td height="30px" align="right">
                                                    <font face="arial">

                                                        <?php

                                                        $temp_cash = "SELECT SUM(amount) AS amount FROM cash WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "'  ";

                                                        $temp_cash_query = $db->query($temp_cash);

                                                        $temp_cash_result = $temp_cash_query->fetch_assoc();

                                                        $temp_cash_amount = (float) $temp_cash_result['amount'];



                                                        $temp_pos = "SELECT SUM(amount) AS amount FROM pos WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "'  ";

                                                        $temp_pos_query = $db->query($temp_pos);

                                                        $temp_pos_result = $temp_pos_query->fetch_assoc();

                                                        $temp_pos_amount = (float) $temp_pos_result['amount'];


                                                        $temp_transfer = "SELECT SUM(amount) AS amount FROM transfer WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "'  ";

                                                        $temp_transfer_query = $db->query($temp_transfer);

                                                        $temp_transfer_result = $temp_transfer_query->fetch_assoc();

                                                        $temp_transfer_amount = (float) $temp_transfer_result['amount'];

                                                        $total_temp_transaction = $temp_cash_amount + $temp_pos_amount + $temp_transfer_amount;



                                                        print NAIRA . number_format($total_temp_transaction, 2);

                                                        ?>

                                                    </font>
                                                </td>
                                            </tr>
                                            <tr>

                                                <td style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333"
                                                    height="30px" align="right">
                                                    <font face="arial">

                                                        Change:

                                                    </font>
                                                </td>
                                                <td style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333"
                                                    height="30px" align="right">
                                                    <font face="arial">
                                                        <b>
                                                            <?php
                                                            // FIXED: Calculate change based on amount paid vs total amount
                                                            $total_change = $total_temp_transaction - $totalAmount;
                                                            print NAIRA . number_format($total_change, 2);
                                                            ?>
                                                        </b>
                                                    </font>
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
                    <font face="arial">Attendant: <b><?php print ucwords($waiterUsername); ?> </b></font>
                </td>
            </tr>
            <tr>
                <td colspan="4" style="border-top: 2px solid #333333" height="50px" align="center">
                    <!--<font face="arial" size="1"><b>T & C:</b> Service paid for: No refund of money after payment.</font>-->
                    <div style="display: block; margin-top: 3px" bis_skin_checked="1">
                        <font face="arial"><b><i>Powered by LexisPOS +234 806 390 8486</i></b></font>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
</body>

</html>