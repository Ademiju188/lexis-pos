<?php require_once '../private/initialize.php';


Mike::require_login();
Mike::is_waiter();


$page_title = 'Print Receipt';

$tracking_no = $_GET['tracking_no'];

$transaction = TempTransaction::find_by_track_number($tracking_no);

if (!$transaction) {
    // $session->message("There was an error proccessing your request");
    Mike::redirect_to(Mike::url_for('/w/'));
}

$seen_served = Query::check_receipt_status($tracking_no);

// if (mysqli_num_rows($seen_served) >= 1) {
//     $session->message('Sorry you cannot print a receipt at this moment, please confirm if all items has been attended to, or contact your supervisor.');
//     Mike::redirect_to(Mike::url_for('/w/'));
// }

$sql = "SELECT * FROM bill WHERE tracking_code = '" . $db->escape_string($tracking_no) . "' ";
$result = $db->query($sql);

if ($result->num_rows < 1) {
    //  $session->message('Please make sure you click on print bill first before printing receipt.');
    //  Mike::redirect_to(Mike::url_for("/w/"));
}

$find_by_track_number = TempTransaction::find_by_track_number($tracking_no);

$receipt_row_b = TempTransaction::find_by_track_number($tracking_no);

$sql = "SELECT * FROM receipt WHERE tracking_code = '" . mysqli_real_escape_string($db, $tracking_no) . "' ";

$receipt = mysqli_query($db, $sql);

if (mysqli_num_rows($receipt) >= 1) {
    $session->message('Sorry this receipt has already been printed and does not longer exist for that specific table No');
    Mike::redirect_to(Mike::url_for('/w/'));
}

if ($find_by_track_number == false) {
    Mike::redirect_to(Mike::url_for('/w/'));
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

$vats = 0.0;
$serviceCharges = 0.0;
$consumerTaxes = 0.0;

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
echo $premiumHour->getNotice();
echo $premiumHour->getJsAutoChecker();

if ($premiumHour->isActive()) {
    $premiumHourAmount = $totalAmount * ($siteinfo->premium_hour / 100);
    $totalAmount += $premiumHourAmount;
    $totalAmount = floor($totalAmount * 100) / 100;
}

if (Mike::is_post_request()) {
    $args = $_POST['transaction'];
    $pos_transfer = floatval($args['transfer']) + floatval($args['pos']);
    $pos_cash = floatval($args['cash']) + floatval($args['pos']);
    $transfer_cash = floatval($args['cash']) + floatval($args['transfer']);
    $pos_cash_transfer = floatval($args['cash']) + floatval($args['transfer']) + floatval($args['pos']);

    $total_amount_paid = array_sum($args);

    if ($total_amount_paid < $totalAmount) {
        $session->message('Please enter a valid amount');
        Mike::redirect_to(Mike::url_for('/w/check?tracking_no=' . Mike::h($transaction->tracking_no)));
    }

    if ($pos_transfer > $totalAmount) {
        $session->message("The system doesn't issue change on pos and transfer");
        Mike::redirect_to(Mike::url_for('/w/check?tracking_no=' . Mike::h($transaction->tracking_no)));
    }

    // FIXED: Enhanced validation for POS and Transfer payments
    // POS and Transfer cannot exceed total amount when used alone
    if (floatval($args['pos']) > $totalAmount && $args['cash'] == 0 && $args['transfer'] == 0) {
        $session->message('POS payment cannot exceed the total amount. No change will be given.');
        Mike::redirect_to(Mike::url_for('/w/check?tracking_no=' . Mike::h($transaction->tracking_no)));
    }

    if (floatval($args['transfer']) > $totalAmount && $args['cash'] == 0 && $args['pos'] == 0) {
        $session->message('Transfer payment cannot exceed the total amount. No change will be given.');
        Mike::redirect_to(Mike::url_for('/w/check?tracking_no=' . Mike::h($transaction->tracking_no)));
    }

    // Combined POS and Transfer cannot exceed total amount
    if ((floatval($args['pos']) + floatval($args['transfer'])) > $totalAmount && $args['cash'] == 0) {
        $session->message('Combined POS and Transfer payments cannot exceed the total amount. No change will be given.');
        Mike::redirect_to(Mike::url_for('/w/check?tracking_no=' . Mike::h($transaction->tracking_no)));
    }

    if ($pos_cash > $totalAmount) {
        // $session->message("The system doesn't issue change on pos and transfer");
        // Mike::redirect_to(Mike::url_for("/w/check?tracking_no=".Mike::h($transaction->tracking_no)));
    }

    if ($transfer_cash > $totalAmount) {
        // $session->message("The system doesn't issue change on pos and transfer");
        // Mike::redirect_to(Mike::url_for("/w/check?tracking_no=".Mike::h($transaction->tracking_no)));
    }

    if ($pos_cash_transfer > $totalAmount) {
        // $session->message("The system doesn't issue change on pos and transfer");
        // Mike::redirect_to(Mike::url_for("/w/check?tracking_no=".Mike::h($transaction->tracking_no)));
    }

    if ((floatval($args['transfer']) > $totalAmount) || (floatval($args['pos']) > $totalAmount)) {
        $session->message("The system doesn't issue change on pos and transfer");
        Mike::redirect_to(Mike::url_for('/w/check?tracking_no=' . Mike::h($transaction->tracking_no)));
    }

    if ((floatval($args['transfer']) > $totalAmount) || (floatval($args['pos']) >= $totalAmount) && ($args['cash']) > 0) {
        $session->message("The system doesn't issue change on pos and transfer");
        Mike::redirect_to(Mike::url_for('/w/check?tracking_no=' . Mike::h($transaction->tracking_no)));
    }

    $a = false;
    $b = false;
    $c = false;

    if ($args['cash'] >= 1) {
        $sql = 'INSERT INTO temp_cash (amount,   tracking_no,   date_only ,  time_only,   user_id   ) ';

        $sql .= 'VALUES( ';

        $sql .= "'" . Mike::e($args['cash']) . "', ";

        $sql .= "'" . Mike::e($find_by_track_number->tracking_no) . "', ";

        $sql .= "'" . Mike::e($date_only) . "', ";

        $sql .= "'" . Mike::e($time_only) . "', ";

        $sql .= "'" . Mike::e($logged_user->id) . "' ";

        $sql .= ') ';

        $a = $db->query($sql);
    }

    if ($args['transfer'] >= 1) {
        $sql = 'INSERT INTO temp_transfer (amount,   tracking_no,   date_only ,  time_only,   user_id   ) ';

        $sql .= 'VALUES( ';

        $sql .= "'" . Mike::e($args['transfer']) . "', ";

        $sql .= "'" . Mike::e($find_by_track_number->tracking_no) . "', ";

        $sql .= "'" . Mike::e($date_only) . "', ";

        $sql .= "'" . Mike::e($time_only) . "', ";

        $sql .= "'" . Mike::e($logged_user->id) . "' ";

        $sql .= ') ';

        $c = $db->query($sql);
    }

    if ($args['pos'] >= 1) {
        $sql = 'INSERT INTO temp_pos (amount,   tracking_no,   date_only ,  time_only,   user_id   ) ';

        $sql .= 'VALUES( ';

        $sql .= "'" . Mike::e($args['pos']) . "', ";

        $sql .= "'" . Mike::e($find_by_track_number->tracking_no) . "', ";

        $sql .= "'" . Mike::e($date_only) . "', ";

        $sql .= "'" . Mike::e($time_only) . "', ";

        $sql .= "'" . Mike::e($logged_user->id) . "' ";

        $sql .= ') ';

        $b = $db->query($sql);
    }

    if ($a || $b || $c) {
        // Process all database operations before redirecting to receipt
        processReceiptDatabaseOperations($transaction, $totalAmount, $vats, $serviceCharges, $consumerTaxes);

        Mike::redirect_to(Mike::url_for('/w/receipt?tracking_no=' . Mike::h($transaction->tracking_no)));
    }
}

// Function to handle all database operations for receipt processing
function processReceiptDatabaseOperations($transaction, $totalAmount, $vats, $serviceCharges, $consumerTaxes)
{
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
    $total_change = $total_temp_transaction - $totalAmount;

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

    // Process transaction
    $transactionHandler = new TransactionHandler(
        $transaction,
        $waiterId,
        $waiterUsername,
        $date_only,
        $time_only,
        $sum_transactions,
        $total_temp_transaction,
        $total_change
    );

    $result = $transactionHandler->processTransaction();
    $transactionHandler->forceCleanupForTrackingNo($transaction->tracking_no);

    // Store VAT and Service Charges
    if ($vats > 0 || $serviceCharges > 0 || $consumerTaxes > 0) {
        (new VATServiceCharge)->store($vats, $serviceCharges, $waiterId, $transaction->tracking_no, $consumerTaxes);
    }

    // Post notification
    $message = " printed cashier's copy for table " . $transaction->table_no . " with tracking no " . $transaction->tracking_no;
    Notification::postNotification($logged_user, $message);

    return $result;
}
?>


<?php require_once SHARED_PATH . '/waiter_header.php'; ?>

<!-- ==================================== CONTENT WRAPPER ===================================== -->

<div class="container">
    <span class="total_transaction_amount" id="<?php print Mike::h($totalAmount); ?>"></span>
    <div class="content-wrapper" id="" v-cloak>
        <div class="content">

            <h1 class="fdbk"></h1>
            <!-- For Components documentaion -->
            <div class="row">
                <!-- first container -->
                <!--second container-->
                <div class="col-12 mb-4">
                    <div class="card card-default">
                        <div class="card-body" style="padding-bottom: 1rem;">
                            <h5 class="card-title mb-0">Total Amount:
                                <?php print NAIRA . number_format($totalAmount, 2) ?></h5>
                            <h5 class="card-title mb-0 tracking_no" id="<?php print $tracking_no ?>"></h5>
                        </div>
                    </div>

                    <div class="mb-4 mt-3">

                        <a class="btn btn-danger"
                            href="<?php print Mike::url_for("/w/debt.php?tracking_no=" . Mike::h($transaction->tracking_no)) ?>">Debt</a>

                        <a class="btn btn-success"
                            href="<?php print Mike::url_for("/w/complementary.php?tracking_no=" . Mike::h($transaction->tracking_no)) ?>">Complementary</a>

                    </div>

                    <form action="<?php print Mike::h(get_current_path() . "?tracking_no=" . Mike::h($tracking_no)) ?>"
                        method='POST'>

                        <div class="row">
                            <div class=" col-md-6">
                                <label for="inputState">Payment Type</label>
                                <select id="payment_type" class="form-control">
                                    <option selected disabled="">Choose...</option>
                                    <?php
                                    foreach ($payment_type as $key):
                                        ?>
                                        <option value="<?php print $key; ?>"><?php print $key; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <br>

                        <div class="row">

                            <div class="col-md-2" id="transfer_inp">
                                <label class="" for="transfer">Transfer</label>
                                <input name="transaction[transfer]" type="number" class="form-control" id="transfer"
                                    placeholder="Transfer" value="">
                            </div>

                            <div class="col-md-2" id="cash_inp">
                                <label class="" for="cash_r">Cash</label>
                                <input name="transaction[cash]" type="number" class="form-control" id="cash"
                                    placeholder="Cash" value="">
                            </div>

                            <div class="col-md-2" id="pos_inp">
                                <label class="" for="pos">POS</label>
                                <input name="transaction[pos]" type="number" class="form-control" id="pos"
                                    placeholder="POS" value="">
                            </div>


                            <div class="col-md-2 comp_inp">
                                <label class="" for="comp_to">Given To</label>
                                <input name="comp_to" type="text" class="form-control" id="comp_to"
                                    placeholder="Complementary" value="">
                            </div>


                            <div class="col-md-2 comp_inp" id="">
                                <label class="" for="">Phone NO</label>
                                <input name="comp_phone" type="number" class="form-control" id="complementary_phone"
                                    placeholder="Phone" value="">
                            </div>



                            <div class="col-md-2 debtor_inp">
                                <label class="" for="">Debtor Name</label>
                                <input name="debt" type="text" class="form-control" id="" placeholder="Debtor's Name"
                                    value="">
                            </div>

                            <div class="col-md-2 debtor_inp">
                                <label class="" for="">Debtor Phone</label>
                                <input name="debt_phone" type="number" class="form-control" id=""
                                    placeholder="Debtor's Phone" value="">
                            </div>




                            <!--     <div class="col-md-2" id="tip_inp">
      <label class="" for="tip">TIP</label>
        <input name="transaction[tip]" type="text" class="form-control" id="tip" placeholder="TIP" value="0">
    </div> -->
                        </div>
                        <br>

                        <div id="change_receipt">
                            <span class="h3">Change:&nbsp;&nbsp;&nbsp;&nbsp;<?php print Mike::h(NAIRA) ?><span
                                    id="cal_amout" class="text-success"></span></span>
                            <br><br>
                            <button id="print" class="btn-success btn" type="submit">Print
                                Reciept</button>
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



<script type="text/javascript">
    $(function () {

        $("#cash_inp").hide();
        $("#pos_inp").hide();
        $("#transfer_inp").hide();
        $("#tip_inp").hide();
        $(".comp_inp").hide();
        $(".debtor_inp").hide();
        $("#change_receipt").hide();
        $("#debt_btn").hide();

        $("#payment_type").on('change', function () {

            $("input").val('');
            $("#tip").val('0')


            var val = $.trim($(this).val())

            if (val == "Cash") {

                $("#cash_inp").show();
                $("#pos_inp").hide();
                $("#transfer_inp").hide();
                $(".debtor_inp").hide();

            } else if (val == "POS") {
                $("#cash_inp").hide();

                $("#pos_inp").show();
                $("#transfer_inp").hide();
                $(".debtor_inp").hide();

            } else if (val == "Transfer,POS") {
                $("#cash_inp").hide();
                $("#pos_inp").show();
                $("#transfer_inp").show();
                $(".debtor_inp").hide();


            } else if (val == "Cash,POS") {
                $("#cash_inp").show();
                $("#pos_inp").show();
                $("#transfer_inp").hide();
                $(".debtor_inp").hide();


            } else if (val == "Transfer,Cash") {
                $("#cash_inp").show();
                $("#pos_inp").hide();
                $("#transfer_inp").show();
                $(".debtor_inp").hide();


            } else if (val == "Transfer") {
                $("#cash_inp").hide();
                $("#pos_inp").hide();
                $("#transfer_inp").show();
                $(".debtor_inp").hide();


            } else if (val == "Transfer,Cash,POS") {
                $(".debtor_inp").hide();
                $("#pos_inp").show();
                $("#cash_inp").show();
                $("#transfer_inp").show();


            }

            $("#change_receipt").show();
            $("#tip_inp").show();

        });

    })

    $("#cash, #pos , #transfer,#de").on('keyup keypress blur change', function () {

        // $("#print").removeAttr("disabled", '');

        var cash = $("#cash").val();
        var pos = $("#pos").val();
        var transfer = $("#transfer").val();
        var total_transaction_amount = $(".total_transaction_amount").attr('id');
        // $("#t_amount").text(total_amount_ajax);


        $.post({
            url: "cal_amount.php",
            data: { cash: cash, pos: pos, transfer: transfer, total_transaction_amount: total_transaction_amount },
            success: function (data) {
                $("#cal_amout").text(data + "")
            }
        })

    });

    $("#print").on('click', function (e) {
        $("#print").hide();
    });   
</script>



<script src="<?php print Mike::url_for("/assets/js/jquery.min.js") ?>"></script>


<script>


    $(document).ready(function () {

        let tracking_no = $(".tracking_no").attr('id');

        // alert(tracking_no);

        // return;

        $.post({
            url: "<?php print Mike::url_for("/w/update_docket3.php") ?>",

            data: { tracking_no: tracking_no },

            success: function (data) {
                $(".fdbk").html(data)
            }
        })


    });


</script>