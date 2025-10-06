<?php require_once '../private/initialize.php';

Mike::require_login();
?>


<?php $page_title = "Print Receipt";


$tracking_no = $_GET['tracking_no'];

$transaction = TempTransaction::find_by_track_number($tracking_no);

if (!$transaction) {


    // $session->message("There was an error proccessing your request");
    Mike::redirect_to(Mike::url_for("/w/"));

}


// $seen_served = Query::check_receipt_status($tracking_no);

//  if (mysqli_num_rows($seen_served) >= 1) {

//  $session->message('Sorry you cannot print a receipt at this moment, please confirm if all items has been attended to, or contact your supervisor.');
//   Mike::redirect_to(Mike::url_for("/w/"));
// }

// $sql = "SELECT * FROM bill WHERE tracking_code = '".$db->escape_string($tracking_no)."' ";
// $result = $db->query($sql);

// if ($result->num_rows < 1) {
//   $session->message('Please make sure you click on print bill first before printing receipt.');
//   Mike::redirect_to(Mike::url_for("/w/"));
// }


$find_by_track_number = TempTransaction::find_by_track_number($tracking_no);

$reciept_row_b = TempTransaction::find_by_track_number($tracking_no);

$sql = "SELECT * FROM receipt WHERE tracking_code = '" . mysqli_real_escape_string($db, $tracking_no) . "' ";

$reciept = mysqli_query($db, $sql);
// $reciept_row = mysqli_fetch_assoc($reciept);

if (mysqli_num_rows($reciept) >= 1) {
    $session->message("Sorry this reciept has already been printed and does not longer exist for that specific table No");
    Mike::redirect_to(Mike::url_for("/w/"));
}

if ($find_by_track_number == false) {
    Mike::redirect_to(Mike::url_for("/w/"));
}

$discount_row = 0;

$discount = $db->query("SELECT SUM(`amount`) as `total_amount` FROM `discount` WHERE `tracking_no` = '$tracking_no'");

if ($discount->num_rows) {
    $discount_row = $discount->fetch_assoc()['total_amount'];
}

$site = (object) Site::find_by_id(1);

$sum_total = TempTransaction::sum_transaction($tracking_no);

$total_transaction = (float) $sum_total['total_amount'] - (float) $discount_row;

$total_transaction_amount = $total_transaction;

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

$vats = calculateVat($total_transaction_amount, $site->vat);
$serviceCharges = calculateServiceCharge($total_transaction_amount);
$consumerTaxes = calculateConsumerTax($serviceCharges);

$totalAmount = calculateTotal($total_transaction_amount, $vats, $serviceCharges, $consumerTaxes);

$happyHour = new HappyHourNotifier(
    $siteinfo->happy_hour,
    $siteinfo->hh_start_time,
    $siteinfo->hh_end_time
);

echo $happyHour->getNotice();
echo $happyHour->getJsAutoChecker();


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


<?php

if (Mike::is_post_request()) {

    $args = $_POST['transaction'];
    $pos_transfer = floatval($args['transfer']) + floatval($args['pos']);

    // print_r($args);

    // die();

    $total_amount_paid = array_sum($args);

    // FIXED: Enhanced validation for POS and Transfer payments in debt
    // POS and Transfer cannot exceed total amount when used alone
    if (floatval($args['pos']) > $totalAmount && $args['cash'] == 0 && $args['transfer'] == 0) {
        $session->message("POS payment cannot exceed the total amount. No change will be given.");
        Mike::redirect_to(Mike::url_for("/w/debt?tracking_no=" . Mike::h($transaction->tracking_no)));
    }

    if (floatval($args['transfer']) > $totalAmount && $args['cash'] == 0 && $args['pos'] == 0) {
        $session->message("Transfer payment cannot exceed the total amount. No change will be given.");
        Mike::redirect_to(Mike::url_for("/w/debt?tracking_no=" . Mike::h($transaction->tracking_no)));
    }

    // Combined POS and Transfer cannot exceed total amount
    if ((floatval($args['pos']) + floatval($args['transfer'])) > $totalAmount && $args['cash'] == 0) {
        $session->message("Combined POS and Transfer payments cannot exceed the total amount. No change will be given.");
        Mike::redirect_to(Mike::url_for("/w/debt?tracking_no=" . Mike::h($transaction->tracking_no)));
    }

    if ($total_amount_paid >= $totalAmount) {

        $session->message("Please choose your payment option again");
        Mike::redirect_to(Mike::url_for("/w/check?tracking_no=" . Mike::h($transaction->tracking_no)));
    }


    if ((trim($_POST['debt']) == '') || (trim($_POST['debt_phone'] == ''))) {

        $session->message("Debtor Name and Phone is required");
        Mike::redirect_to(Mike::url_for("/w/debt?tracking_no=" . Mike::h($transaction->tracking_no)));
    }

    $sql = "INSERT INTO debt (amount,   tracking_no,   date_only ,  time_only,   user_id ,given_to , given_phone, amount_paid ) ";

    $sql .= "VALUES( ";

    $sql .= "'" . Mike::e($totalAmount) . "', ";

    $sql .= "'" . Mike::e($transaction->tracking_no) . "', ";

    $sql .= "'" . Mike::e($date_only) . "', ";

    $sql .= "'" . Mike::e($time_only) . "', ";

    $sql .= "'" . Mike::e($logged_user->id) . "', ";

    $sql .= "'" . Mike::e($_POST['debt']) . "', ";

    $sql .= "'" . Mike::e($_POST['debt_phone']) . "', ";

    $sql .= "'" . Mike::e($total_amount_paid) . "' ";


    $sql .= ") ";

    $result = $db->query($sql);

    if ($args['cash'] >= 1) {

        $sql = "INSERT INTO temp_cash (amount,   tracking_no,   date_only ,  time_only,   user_id   ) ";

        $sql .= "VALUES( ";

        $sql .= "'" . Mike::e($args['cash']) . "', ";

        $sql .= "'" . Mike::e($find_by_track_number->tracking_no) . "', ";

        $sql .= "'" . Mike::e($date_only) . "', ";

        $sql .= "'" . Mike::e($time_only) . "', ";

        $sql .= "'" . Mike::e($logged_user->id) . "' ";

        $sql .= ") ";

        $db->query($sql);

    }

    if ($args['transfer'] >= 1) {

        $sql = "INSERT INTO temp_transfer (amount,   tracking_no,   date_only ,  time_only,   user_id   ) ";

        $sql .= "VALUES( ";

        $sql .= "'" . Mike::e($args['transfer']) . "', ";

        $sql .= "'" . Mike::e($find_by_track_number->tracking_no) . "', ";

        $sql .= "'" . Mike::e($date_only) . "', ";

        $sql .= "'" . Mike::e($time_only) . "', ";

        $sql .= "'" . Mike::e($logged_user->id) . "' ";

        $sql .= ") ";

        $db->query($sql);
    }


    if ($args['pos'] >= 1) {

        $sql = "INSERT INTO temp_pos (amount,   tracking_no,   date_only ,  time_only,   user_id   ) ";

        $sql .= "VALUES( ";

        $sql .= "'" . Mike::e($args['pos']) . "', ";

        $sql .= "'" . Mike::e($find_by_track_number->tracking_no) . "', ";

        $sql .= "'" . Mike::e($date_only) . "', ";

        $sql .= "'" . Mike::e($time_only) . "', ";

        $sql .= "'" . Mike::e($logged_user->id) . "' ";

        $sql .= ") ";

        $db->query($sql);


    }

    if ($result) {
        // Process all database operations before redirecting to debt receipt
        processDebtReceiptDatabaseOperations($transaction, $totalAmount, $vats, $serviceCharges, $consumerTaxes, $total_amount_paid);

        Mike::redirect_to(Mike::url_for("/w/debt_receipt?tracking_no=" . Mike::h($transaction->tracking_no)));

    }

}

// Function to handle all database operations for debt receipt processing
function processDebtReceiptDatabaseOperations($transaction, $totalAmount, $vats, $serviceCharges, $consumerTaxes, $total_amount_paid) {
    global $db, $logged_user, $date_only, $time_only, $siteinfo;
    
    // Get waiter information
    $sql = "SELECT `assigned_to` FROM `customers_table` WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "' ";
    $getWaiterCode = $db->query($sql)->fetch_assoc();
    $water_code = $getWaiterCode['assigned_to'];

    $sql_waiter = "SELECT `id`, `username` FROM `users` WHERE `username` = '$water_code'";
    $waiterData = $db->query($sql_waiter)->fetch_assoc();
    $waiterId = $waiterData['id'];
    $waiterUsername = $waiterData['username'];
    
    // Calculate payment amounts
    $temp_cash = "SELECT SUM(amount) AS amount FROM temp_cash WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "' ";
    $temp_cash_query = $db->query($temp_cash);
    $temp_cash_result = $temp_cash_query->fetch_assoc();
    $temp_cash_amount = (float) $temp_cash_result['amount'];

    $temp_pos = "SELECT SUM(amount) AS amount FROM temp_pos WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "' ";
    $temp_pos_query = $db->query($temp_pos);
    $temp_pos_result = $temp_pos_query->fetch_assoc();
    $temp_pos_amount = (float) $temp_pos_result['amount'];

    $temp_transfer = "SELECT SUM(amount) AS amount FROM temp_transfer WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "' ";
    $temp_transfer_query = $db->query($temp_transfer);
    $temp_transfer_result = $temp_transfer_query->fetch_assoc();
    $temp_transfer_amount = (float) $temp_transfer_result['amount'];

    $total_temp_transaction = $temp_cash_amount + $temp_pos_amount + $temp_transfer_amount;
    
    // Get sum of transactions
    $sum_transactions = TempTransaction::sum_transaction($transaction->tracking_no);
    $sum_transactions = $sum_transactions['total_amount'];
    
    // Handle Happy Hour discount
    $happyHour = new HappyHourNotifier(
        $siteinfo->happy_hour,
        $siteinfo->hh_start_time,
        $siteinfo->hh_end_time
    );
    if ($happyHour->isActive()) {
        $happyHourAmount = $totalAmount * ($siteinfo->happy_hour / 100);
        (new Discount)->applyIfHappyHourActive(
            $happyHour, 
            $transaction,
            $happyHourAmount,
            $date_only, 
            $time_only,
            $siteinfo
        );
    }
    
    // Handle Premium Hour
    $premiumHour = new PremiumHourNotifier(
        $siteinfo->premium_hour, 
        $siteinfo->ph_start_time, 
        $siteinfo->ph_end_time 
    );
    if ($premiumHour->isActive()) {
        $premiumHourAmount = $totalAmount * ($siteinfo->premium_hour / 100);
        $discount = $db->query("SELECT SUM(`amount`) as `total_amount` FROM `discount`  WHERE `tracking_no` = '$transaction->tracking_no'");

        if ($discount->num_rows) {
            $total_discount = $discount->fetch_assoc()['total_amount'] ?? 0.00;
            $total_discount -= $premiumHourAmount;
            $db->query("UPDATE `discount` SET `amount` = '$total_discount' WHERE `tracking_no` = '$transaction->tracking_no'"); 
        } else {
            $db->query("INSERT INTO `discount` (`user_id`, `amount`, `tracking_no`, `date_only`, `time_only`, `waiter_id`) VALUES ('$waiterId', '$premiumHourAmount', '$transaction->tracking_no', '$date_only', '$time_only', '$waiterId')");
        }
    }
    
    // Store VAT and Service Charges
    (new VATServiceCharge)->store(
        $vats,
        $serviceCharges,
        $waiterId,
        $transaction->tracking_no,
        $consumerTaxes,
        'debit'
    );

    // Move temp payments to permanent tables
    $sql_cash = "
    INSERT INTO cash(amount, tracking_no,   date_only,  time_only,  user_id, change_remaining)
     SELECT amount, tracking_no, date_only, time_only,  user_id , '0' FROM temp_cash
     WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "';
    ";
    $db->query($sql_cash);

    $sql_pos = "
    INSERT INTO pos(amount, tracking_no,   date_only,  time_only,  user_id )
     SELECT amount, tracking_no, date_only, time_only,  user_id  FROM temp_pos
     WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "';
    ";
    $db->query($sql_pos);

    $sql_transfer = "
    INSERT INTO transfer(amount, tracking_no,   date_only,  time_only,  user_id )
     SELECT amount, tracking_no, date_only, time_only,  user_id  FROM temp_transfer
     WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "';
    ";
    $db->query($sql_transfer);

    // Move transactions to permanent table
    $sql_transaction = "
    INSERT INTO transactions(product_id,   qty_sold,  total_amount,  sold_by ,  tracking_no,   table_no,  seen , served,  sent,  date_only,   time_only,profit )
     SELECT product_id,   qty_sold,  total_amount,  sold_by ,  tracking_no,   table_no,  seen , served,  sent,  date_only,   time_only,profit  FROM temp_transactions
     WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "';
    ";
    $db->query($sql_transaction);

    // Create receipt record
    $sql_receipt = "INSERT INTO receipt (tracking_code,   date_only,   time_only,   total_amount,  amount_paid,   user_id ) VALUES( ";
    $sql_receipt .= "'" . Mike::e($transaction->tracking_no) . "', ";
    $sql_receipt .= "'" . Mike::e($date_only) . "', ";
    $sql_receipt .= "'" . Mike::e($time_only) . "', ";
    $sql_receipt .= "'" . Mike::e($sum_transactions) . "', ";
    $sql_receipt .= "'" . Mike::e($total_temp_transaction) . "', ";
    $sql_receipt .= "'" . Mike::e($logged_user->id) . "' ";
    $sql_receipt .= ")";
    $db->query($sql_receipt);

    // Create received cash record
    $sql_received = "INSERT INTO received_cash (user_id,  table_no,  tracking_no,  amount,  date_only, time_only) VALUES( ";
    $sql_received .= "'" . Mike::e($logged_user->id) . "', ";
    $sql_received .= "'" . Mike::e($transaction->table_no) . "', ";
    $sql_received .= "'" . Mike::e($transaction->tracking_no) . "', ";
    $sql_received .= "'" . Mike::e($sum_transactions) . "', ";
    $sql_received .= "'" . Mike::e($date_only) . "', ";
    $sql_received .= "'" . Mike::e($time_only) . "' ";
    $sql_received .= ")";
    $db->query($sql_received);

    // Update table status
    $sql_table = "UPDATE customers_table SET in_use = '0',  ";
    $sql_table .= "tracking_no = '" . Mike::e($logged_user->username) . "_" . Mike::random_number() . "' ";
    $sql_table .= "WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "' ";
    $db->query($sql_table);

    // Clean up temp tables
    $delete_temp = "DELETE FROM temp_transactions WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "'; ";
    $db->query($delete_temp);

    $delete_bill = "DELETE FROM bill WHERE tracking_code = '" . Mike::e($transaction->tracking_no) . "' ";
    $db->query($delete_bill);

    $delete_cash = "DELETE FROM temp_cash WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "' ";
    $db->query($delete_cash);

    $delete_pos = "DELETE FROM temp_pos WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "' ";
    $db->query($delete_pos);

    $delete_transfer = "DELETE FROM temp_transfer WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "' ";
    $db->query($delete_transfer);
    
    return true;
}

?>


<?php require_once SHARED_PATH . '/waiter_header.php'; ?>
<!-- ==================================== CONTENT WRAPPER ===================================== -->

<div class="container">
    <div class="content-wrapper" id="" v-cloak>
        <div class="content">
            <!-- For Components documentaion -->
            <div class="row">
                <!-- first container -->
                <!--second container-->
                <div class="col-12 mb-4">
                    <div class="card card-default">
                        <div class="card-body" style="padding-bottom: 1rem;">
                            <h5 class="card-title mb-0">Total Amount:
                                <?php print NAIRA . number_format($totalAmount, 2) ?>(DEBT)</h5>
                        </div>
                    </div>


                    <h1 class="text-danger h4"><?php print implode(" ", $errors) ?></h1> <br>

                    <form action="<?php print Mike::h(get_current_path() . "?tracking_no=" . Mike::h($tracking_no)) ?>"
                        method='POST'>

                        <div class="row">

                            <div class="col-md-6 debtor_inp mb-2">
                                <label class="" for="">Debtor Name</label>
                                <input required name="debt" type="text" class="form-control" id=""
                                    placeholder="Debtor's Name" value="">
                            </div>

                            <div class="col-md-6 debtor_inp mb-2">
                                <label class="" for="">Debtor Phone</label>
                                <input required name="debt_phone" type="number" class="form-control" id=""
                                    placeholder="Debtor's Phone" value="">
                            </div>

                            <div class="col-md-4 mb-2" id="transfer_inp">
                                <label class="" for="transfer">Transfer</label>
                                <input name="transaction[transfer]" type="number" class="form-control" id="transfer"
                                    placeholder="Transfer" value="">
                            </div>

                            <div class="col-md-4 mb-2" id="cash_inp">
                                <label class="" for="cash_r">Cash</label>
                                <input name="transaction[cash]" type="number" class="form-control" id="cash"
                                    placeholder="Cash" value="">
                            </div>

                            <div class="col-md-4 mb-2" id="pos_inp">
                                <label class="" for="pos">POS</label>
                                <input name="transaction[pos]" type="number" class="form-control" id="pos"
                                    placeholder="POS" value="">
                            </div>

                        </div>
                        <br>

                        <div>

                            <button type="submit" class="btn btn-danger">Print</button>

                        </div>

                    </form>



                    <br>

                </div>
            </div>

            <div class="row">

                <div class="container">



                </div>

            </div>

        </div>

    </div>
</div>
<!-- Footer -->

<?php require_once SHARED_PATH . '/waiter_footer.php'; ?>