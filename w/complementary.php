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

echo $happyHour->getNotice();
echo $happyHour->getJsAutoChecker();

if (Mike::is_post_request()) {

    if ((trim($_POST['debt']) == '') || (trim($_POST['receivers_phone'] == ''))) {

        $session->message("Receiver's Name and Phone is required");
        Mike::redirect_to(Mike::url_for("/w/complementary?tracking_no=" . Mike::h($transaction->tracking_no)));
    }

    $sql = "INSERT INTO complementary (amount,   tracking_no,   date_only ,  time_only,   user_id ,given_to , given_phone ) ";

    $sql .= "VALUES( ";

    $sql .= "'" . Mike::e($total_transaction_amount) . "', ";

    $sql .= "'" . Mike::e($transaction->tracking_no) . "', ";

    $sql .= "'" . Mike::e($date_only) . "', ";

    $sql .= "'" . Mike::e($time_only) . "', ";

    $sql .= "'" . Mike::e($logged_user->id) . "', ";

    $sql .= "'" . Mike::e($_POST['debt']) . "', ";

    $sql .= "'" . Mike::e($_POST['receivers_phone']) . "' ";


    $sql .= ") ";

    $result = $db->query($sql);

    if ($result) {
        // Process all database operations before redirecting to complementary receipt
        processComplementaryReceiptDatabaseOperations($transaction, $totalAmount, $vats, $serviceCharges, $consumerTaxes);

        Mike::redirect_to(Mike::url_for("/w/comp_receipt?tracking_no=" . Mike::h($transaction->tracking_no)));

    }

}

// Function to handle all database operations for complementary receipt processing
function processComplementaryReceiptDatabaseOperations($transaction, $totalAmount, $vats, $serviceCharges, $consumerTaxes) {
    global $db, $logged_user, $date_only, $time_only, $siteinfo;
    
    // Get waiter information
    $sql = "SELECT `assigned_to` FROM `customers_table` WHERE tracking_no = '" . Mike::e($transaction->tracking_no) . "' ";
    $getWaiterCode = $db->query($sql)->fetch_assoc();
    $water_code = $getWaiterCode['assigned_to'];

    $sql_waiter = "SELECT `id`, `username` FROM `users` WHERE `username` = '$water_code'";
    $waiterData = $db->query($sql_waiter)->fetch_assoc();
    $waiterId = $waiterData['id'];
    $waiterUsername = $waiterData['username'];
    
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
        'complementary'
    );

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
    $sql_receipt .= "'" . Mike::e($sum_transactions) . "', ";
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
                                <?php print NAIRA . number_format($totalAmount, 2) ?>(Complementary)</h5>
                        </div>
                    </div>


                    <h1 class="text-danger h4"><?php print implode(" ", $errors) ?></h1> <br>

                    <form action="<?php print Mike::h(get_current_path() . "?tracking_no=" . Mike::h($tracking_no)) ?>"
                        method='POST'>

                        <div class="row">

                            <div class="col-md-6 debtor_inp mb-2">
                                <label class="" for="">Receiver's Name</label>
                                <input required name="debt" type="text" class="form-control" id=""
                                    placeholder="Receiver's Name" value="">
                            </div>

                            <div class="col-md-6 debtor_inp mb-2">
                                <label class="" for="">Receiver's Phone</label>
                                <input required name="receivers_phone" type="number" class="form-control" id=""
                                    placeholder="Receiver's Phone" value="">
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