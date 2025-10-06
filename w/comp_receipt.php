<?php
require_once '../private/initialize.php';

Mike::require_login();
$site = (object) Site::find_by_id(1);
$tracking_no = $_GET['tracking_no'];
$transaction = Transaction::find_by_track_number($tracking_no);
if (!$transaction) {
    $session->message("Table Doesnt Exist");
    Mike::redirect_to(Mike::url_for("/w/"));
}


$sql = "SELECT `assigned_to` FROM `customers_table` WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "' ";
$getWaiterCode = $db->query($sql)->fetch_assoc();
$water_code = $getWaiterCode['assigned_to'];

$sql_waiter = "SELECT `id`, `username` FROM `users` WHERE `username` = '$water_code'";
$waiterData = $db->query($sql_waiter)->fetch_assoc();
$waiterId = $waiterData['id'];
$waiterUsername = $waiterData['username'];

$discountTotal = 0.00;
$discountSql = "SELECT * FROM discount ";
$discountSql .= "WHERE tracking_no = '" . $db->escape_string($transaction->tracking_no) . "' ";

$discountResult = $db->query($discountSql);

if ($discountResult->num_rows > 0) {
    $row = $discountResult->fetch_assoc();
    $discountTotal = $row['amount'];
}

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
$totalAmount = $sum_transactions['total_amount'] - $discountTotal;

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
                    <div style="width: 40px; margin-bottom: 3px" bis_skin_checked="1"><img
                            src="<?php print Mike::url_for("/images/login-logo.png") ?>" width="100%" border="0"></div>
                    <font size="4" face="arial" color="#000000"><b><?php print $company_name ?></b><br>
                        <font size="2"><?php print $siteinfo->company_address ?></font>
                    </font>
                </td>
            </tr>

            <tr>
                <td colspan="2" style="border-top: 1px solid #333333" height="25px" align="center">
                    <font face="arial">Table No.: <b><?php print Mike::e($transaction->table_no); ?> (Complementary)</b>
                    </font>
                </td>
            </tr>

            <tr>
                <td colspan="2" height="25px" align="center">
                    <font face="arial">Receipt No.: <b>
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

            // Aggregate products by id_number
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
                                                            print NAIRA . Mike::h(number_format($totalAmount, 2)) ?>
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
                                                    <td style="border-top: 0px dotted #333333" height="30px" align="right">
                                                        <font face="arial">VAT (<?php echo $site->vat ?>%):</font>
                                                    </td>
                                                    <td style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333"
                                                        height="30px" align="right">
                                                        <font face="arial"><b>
                                                                <?php
                                                                $vats = calculateVat($totalAmount, $site->vat);
                                                                echo NAIRA . number_format($vats, 2);
                                                                ?>
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                            <?php if ((int) $site->service_charge): ?>
                                                <tr>
                                                    <td style="border-top: 0px dotted #333333" height="30px" align="right">
                                                        <font face="arial">Service Charge
                                                            <?= $site->service_charge_type === 'percentage' ? "({$site->service_charge}%)" : '' ?>:
                                                        </font>
                                                    </td>
                                                    <td style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333"
                                                        height="30px" align="right">
                                                        <font face="arial"><b>
                                                                <?php
                                                                $serviceCharges = calculateServiceCharge($totalAmount);
                                                                echo NAIRA . number_format($serviceCharges, 2);
                                                                ?>
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                            <?php if ((int) $site->consumer_tax): ?>
                                                <tr>
                                                    <td style="border-top: 0px dotted #333333" height="30px" align="right">
                                                        <font face="arial">Consumer Tax
                                                            (<?php echo $site->consumer_tax ?>%):</font>
                                                    </td>
                                                    <td style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333"
                                                        height="30px" align="right">
                                                        <font face="arial"><b>
                                                                <?php
                                                                $consumerTaxes = calculateConsumerTax($serviceCharges);
                                                                echo NAIRA . number_format($consumerTaxes, 2);
                                                                ?>
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                            <tr>
                                                <td style="border-top: 0px dotted #333333" height="30px" align="right">
                                                    <font face="arial">Discount:</font>
                                                </td>
                                                <td style="border-top: 0px dotted #333333" height="30px" align="right">
                                                    <font face="arial">₦0.00</font>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="border-top: 0px solid #333333" height="30px" align="right">
                                                    <font face="arial">Amount Paying:</font>
                                                </td>
                                                <td style="border-top: 0px solid #333333" height="30px" align="right">
                                                    <font face="arial">
                                                        <?php
                                                        $amountPaying = calculateTotal($totalAmount, $vats, $serviceCharges, $consumerTaxes);
                                                        print NAIRA . number_format($amountPaying, 2);
                                                        ?>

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
                <td style="text-align:center" colspan="4" height="40px" align="left"><br>
                    <font size="2" face="arial">
                        <b>
                            <?php
                            print "Complementary " . NAIRA . Mike::h(number_format($amountPaying, 2));
                            ?>
                        </b>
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
                <td colspan="4" style="border-top: 2px solid #333333" height="50px" align="center">
                    <!--<font face="arial" size="1"><b>T & C:</b> Service paid for: No refund of money after payment.</font>-->
                    <div style="display: block; margin-top: 3px" bis_skin_checked="1">
                        <font face="arial"><b><i>Thank you for your patronage! We look forward to seeing you
                                    again...</i></b></font>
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
// comp_receipt.php is now display-only - no database operations
// All database operations have been moved to complementary.php

