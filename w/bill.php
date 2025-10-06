<?php require_once '../private/initialize.php'; ?>

<?php Mike::require_login();

Mike::is_waiter();

?>


<?php $tracking_no = $_GET['tracking_no']; ?>

<?php

$transaction = TempTransaction::find_by_tracking_no($tracking_no);

$site = (object) Site::find_by_id(1);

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

    return number_format($totalAmount, 2);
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

if (!$transaction) {
    $session->message("Table Doesnt Exist");
    Mike::redirect_to(Mike::url_for("/w/"));
}

$check = Query::check_receipt_status($transaction->tracking_no);

if ($check->num_rows >= 1) {
    $session->message('Please confirm if all item has been seen and served before printintg bill.');
    Mike::redirect_to(Mike::url_for("/"));
}

$sql = "SELECT * FROM bill WHERE tracking_code = '" . Mike::e($transaction->tracking_no) . "' ";

$result = $db->query($sql);

$sql = "SELECT `assigned_to` FROM `customers_table` WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "' ";
$getWaiterCode = $db->query($sql)->fetch_assoc();
$water_code = $getWaiterCode['assigned_to'];

$sql_waiter = "SELECT `id`, `username` FROM `users` WHERE `username` = '$water_code'";
$waiterData = $db->query($sql_waiter)->fetch_assoc();
$waiterId = $waiterData['id'];
$waiterUsername = $waiterData['username'];


if ($result->num_rows >= 1) {
    $sql = "DELETE FROM bill WHERE tracking_code  = '" . Mike::e($transaction->tracking_no) . "' ";
    $sql .= "LIMIT 1 ";
    $db->query($sql);
    // $session->message("Bill Already Printed, please contact an admin if you want  a re-print");
    // Mike::redirect_to(Mike::url_for("/w/"));
}

$message = " printed customer bill for table " . $transaction->table_no;

Notification::postNotification($logged_user, $message);

?>
<?php
$discountRow = 0.00;
$discountSql = "SELECT * FROM discount ";
$discountSql .= "WHERE tracking_no = '" . $db->escape_string($transaction->tracking_no) . "' ";

$discountResult = $db->query($discountSql);

if ($discountResult->num_rows > 0) {
    $row = $discountResult->fetch_assoc();
    $discountRow = $row['amount'];
}


$sum_transactions = TempTransaction::sum_transaction($transaction->tracking_no);
$totalAmount = $sum_transactions['total_amount'] - $discountRow;

$happyHour = new HappyHourNotifier(
    $siteinfo->happy_hour, 
    $siteinfo->hh_start_time, 
    $siteinfo->hh_end_time 
);
if ($happyHour->isActive()) {
    $happyHourAmount = $sum_transactions['total_amount'] * ($siteinfo->happy_hour / 100);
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

<style>
    @media print {
        #printoff {
            display: none;
        }
    }
</style>

<title><?php print $company_name ?></title>
<!--<body  window.onfocus=function(){ window.location='tablet/sales.php'; }" topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0">-->

<body onLoad="window.print();" topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0">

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
                        <strong>CUSTOMER BILL</strong>

                        <br>
                        Table No: <b><?php print Mike::e($transaction->table_no); ?></b>
                    </font>
                </td>
            </tr>

            <tr>
                <td colspan="2" style="border-bottom: 1px solid #333333" height="25px" align="center">
                    <font face="arial">Ref No.:
                        <b><?php print Mike::h($transaction->tracking_no) ?></b>
                    </font>
                </td>
            </tr>

            <tr>
                <td style="border-bottom: 1px solid #333333" colspan="2" height="23px">
                    <div style="text-align: center;" bis_skin_checked="1">
                        <font face="arial"><b><?php print date("F j, Y, g:i a"); ?></b></font>
                    </div>

                </td>
            </tr>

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
                            <b>PRICE</b>
                        </font>
                    </td>
                    <td align="right">
                        <font face="arial">
                            <b>AMOUNT</b>
                        </font>
                    </td>
                </tr>

                <?php
                $transactions = TempTransaction::find_by_tracking_all($transaction->tracking_no);

                // Aggregate products by product_id
                $productData = [];
                foreach ($transactions as $key) {
                    $product = Store::find_by_idnumb($key->product_id);
                    if (!$product)
                        continue;

                    if (!isset($productData[$key->product_id])) {
                        $productData[$key->product_id] = [
                            'name' => $product->name,
                            'selling_price' => $product->selling_price,
                            'qty_sold' => 0,
                        ];
                    }

                    // Accumulate quantity
                    $productData[$key->product_id]['qty_sold'] += $key->qty_sold;
                }

                foreach ($productData as $product_id => $data):
                    $total_bill_amount = (float) $data['selling_price'] * (int) $data['qty_sold'];
                    ?>
                    <tr>
                        <td style="line-height: 1.1em">
                            <font face="arial">
                                <?php print Mike::h($data['name']) ?><br>
                            </font>
                        </td>
                        <td align="center" style="line-height: 1.1em">
                            <font face="arial">
                                <?php print Mike::h($data['qty_sold']) ?><br>
                            </font>
                        </td>
                        <td align="right" style="line-height: 1.1em">
                            <font face="arial">
                                <?php print NAIRA . Mike::h(number_format($data['selling_price'], 2)) ?><br>
                            </font>
                        </td>
                        <td align="right" style="line-height: 1.1em">
                            <font face="arial">
                                <?php print NAIRA . Mike::h(number_format($total_bill_amount, 2)) ?><br>
                            </font>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <tr>
                    <td colspan="4" valign="top" style="border-top: 2px solid #333">

                        <table width="100%" cellpadding="1" cellspacing="0">
                            <tr>

                                <td valign="top">
                                    <table width="100%" cellpadding="1" cellspacing="0" style="font-size: 13px">
                                        <tr>
                                            <td style="border-top: 0px dotted #333333" height="30px" align="right">
                                                <font face="arial">Sub-Total:</font>
                                            </td>
                                            <td style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333"
                                                height="30px" align="right">
                                                <font face="arial"><b>
                                                        <?php
                                                        print NAIRA . Mike::h(number_format($sum_transactions['total_amount'], 2)) ?>
                                            </td>
                                        </tr>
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
                                                    <font face="arial">Consumer Tax (<?php echo $site->consumer_tax ?>%):
                                                    </font>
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
                                            <td style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333"
                                                height="30px" align="right">

                                                <font face="arial">
                                                    <b><?php print NAIRA . Mike::h(number_format($discountRow, 2)) ?></b>
                                                </font>
                                            </td>
                                        </tr>
                                        <?php if ($happyHour->isActive()) : ?>
                                            <tr>
                                            <td style="border-top: 0px dotted #333333" height="30px" align="right">
                                                <font face="arial">Happy Hour:</font>
                                            </td>
                                            <td style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333"
                                                height="30px" align="right">

                                                <font face="arial">
                                                    <b><?= $siteinfo->happy_hour ?>%</b>
                                                </font>
                                            </td>
                                        </tr>                                        
                                        <?php endif; ?>
                                        <?php if ($premiumHour->isActive()) : ?>
                                            <tr>
                                                <td style="border-top: 0px dotted #333333" height="30px" align="right">
                                                    <font face="arial">Premium Hour:</font>
                                                </td>
                                           
                                            <td style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333"
                                                height="30px" align="right">

                                                <font face="arial">
                                                    <b><?= $siteinfo->premium_hour ?>%</b>
                                                </font>
                                            </td>
                                            </tr>
                                        <?php endif; ?>
                                        <tr>
                                            <td style="border-top: 1px dotted #333333; font-size: 22px; border-bottom: 1px dotted #333333"
                                                height="30px" align="right">
                                                <font face="arial">Total:</font>
                                            </td>
                                            <td style="border-top: 1px dotted #333333; font-size: 22px; border-bottom: 1px dotted #333333"
                                                height="30px" align="right">
                                                <font face="arial"><b>
                                                        <?php
                                                        print NAIRA . calculateTotal($totalAmount, $vats, $serviceCharges, $consumerTaxes);
                                                        // print NAIRA . Mike::h(number_format($totalAmount, 2)); 
                                                        ?>
                                            </td>

                                            </b></font>
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td>&nbsp;</td>
                    <td valign="top">
                        <table width="100%" cellpadding="1" cellspacing="0" style="font-size: 13px">
                            <tr>

                        </table>
                    </td>

                </tr>
            </table>

            </td>
            </tr>

            <tr>
                <td height="30px" colspan="4" align="center">
                    <font face="arial">Attendant: <b><?php print ucwords($waiterUsername); ?> </b></font>
                </td>
            </tr>
            <tr>
                <td colspan="4" style="border-top: 2px solid #333333" height="50px" align="center">
                    <!--<font face="arial" size="1"><b>T & C:</b> Service paid for: No refund of money after payment.</font>-->
                    <!-- <div style="display: block; margin-top: 3px" bis_skin_checked="1">
            <font face="arial"><b><i>Powered by LexisPOS +234 806 390 8486</i></b></font>
          </div>-->
                </td>
            </tr>

    </table>
</body>


<?php

$sql = "INSERT INTO bill (table_no,   tracking_code,   date_only ,  time_only,   user_id) VALUES( ";

$sql .= "'" . Mike::e($transaction->table_no) . "', ";

$sql .= "'" . Mike::e($transaction->tracking_no) . "', ";

$sql .= "'" . $date_only . "', ";

$sql .= "'" . $time_only . "', ";

$sql .= "'" . Mike::e($transaction->sold_by) . "' ";

$sql .= ") ";

$db->query($sql);


?>

<?php

// $sql = "UPDATE bill SET c_printed = 0 ";

// $sql .= "WHERE tracking_code = '" . $transaction->tracking_no . "' ";

// $db->query($sql);

if ($siteinfo->payment_aggregator === "cashier") {

    $session->message("Please visit  your cashier for Your Bill.");

    Kwed::redirect_to(Kwed::url_for("/w/"));
}

?>