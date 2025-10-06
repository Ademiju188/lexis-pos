<?php require_once '../private/initialize.php';?>

<?php Kwed::require_login();?>

<?php Role::allow('end_day');?>

<?php

$sql = "SELECT * FROM temp_transactions ";
$sql .= "WHERE sent = '1' ";

$result_b = mysqli_query($db, $sql);

$sql_cash = "SELECT * FROM received_cash ";

$result_cash = mysqli_query($db, $sql_cash);

if (Kwed::is_post_request()) {

    $sql = "UPDATE customers_table ";
    $sql .= "SET in_use = '0' ";
    mysqli_query($db, $sql);

    $sql = "

INSERT INTO store_open ( product_id, balance, date_only )
SELECT id_number, stock_in , '" . date("Y-m-d") . "'
FROM store
  ";

    $db->query($sql);

    $message = " ended business day";

    Notification::postNotification($logged_user, $message);

    $sql = "UPDATE business_day SET ";
    $sql .= "business_date = '" . date("Y-m-d") . "' ";
    mysqli_query($db, $sql);

    $sql = "DELETE FROM temp_transactions ";

    mysqli_query($db, $sql);

    // FIXED: Also delete from temp_cash, temp_pos, and temp_transfer for complete cleanup
    $sql_cash = "DELETE FROM temp_cash ";
    mysqli_query($db, $sql_cash);

    $sql_pos = "DELETE FROM temp_pos ";
    mysqli_query($db, $sql_pos);

    $sql_transfer = "DELETE FROM temp_transfer ";
    mysqli_query($db, $sql_transfer);

    $sql = "DELETE FROM bill  ";

    $db->query($sql);

    $sql = "DELETE FROM  received_cash";

    $db->query($sql);

    $sql = "DELETE FROM remarks ";

    $db->query($sql);

    $sql = "DELETE FROM bar_seen_report ";

    $db->query($sql);

    $sql = "DELETE FROM bar_served_report ";

    $db->query($sql);

    $sql = "DELETE FROM kitchen_seved_report ";

    $db->query($sql);

    if ($siteinfo->send_sms == 1) {

        $sql_total = "SELECT SUM(total_amount) AS total_amount FROM receipt  ";

        $sql_total .= " WHERE date_only = '" . Kwed::e($date_only) . "' ";

        $sql_total_result = $db->query($sql_total);

        $sql_total_rowa = $sql_total_result->fetch_assoc();

        $sql_total_result->free();

        $sql_total = "SELECT SUM(amount) AS amount, SUM(change_remaining) AS change_remaining FROM cash  ";

        $sql_total .= " WHERE date_only = '" . Kwed::e($date_only) . "' ";

// print $sql_total;

        $sql_total_result = $db->query($sql_total);

        $sql_total_rowb = $sql_total_result->fetch_assoc();

        $sql_total_result->free();

        $cash_minus_change = $sql_total_rowb['amount'] - $sql_total_rowb['change_remaining'];

        $sql_total = "SELECT SUM(amount) AS amount FROM pos  ";

        $sql_total .= " WHERE date_only = '" . Kwed::e($date_only) . "' ";

        $sql_total_result = $db->query($sql_total);

        $sql_total_rowc = $sql_total_result->fetch_assoc();

        $sql_total_result->free();

        $sql_total = "SELECT SUM(amount) AS amount FROM transfer  ";

        $sql_total .= " WHERE date_only = '" . Kwed::e($date_only) . "' ";

        $sql_total_result = $db->query($sql_total);

        $sql_total_rowd = $sql_total_result->fetch_assoc();

        $sql_total_result->free();

        $sql_total = "SELECT SUM(amount) AS amount FROM discount  ";

        $sql_total .= " WHERE date_only = '" . Kwed::e($date_only) . "' ";

        $sql_total_result = $db->query($sql_total);

        $sql_total_rowe = $sql_total_result->fetch_assoc();

        $sql_total_result->free();

        $sql_total = "SELECT SUM(amount) AS amount FROM complementary  ";

        $sql_total .= " WHERE date_only = '" . Kwed::e($date_only) . "' ";

        $sql_total_result = $db->query($sql_total);

        $sql_total_rowf = $sql_total_result->fetch_assoc();

        $sql_total_result->free();

        $sql_total = "SELECT SUM(amount - amount_paid) AS amount FROM debt  ";

        $sql_total .= " WHERE date_only = '" . Kwed::e($date_only) . "' ";

        $sql_total .= "AND cleared =  0 ";

        $sql_total_result = $db->query($sql_total);

        $sql_total_rowg = $sql_total_result->fetch_assoc();

        $sql_total_result->free();

        $message = "End OF DAY REPORT \r\n";

        $message .= "Total: " . number_format($sql_total_rowa['total_amount'], 2) . "  \r\n";

        $message .= "Cash: " . number_format($cash_minus_change, 2) . "  \r\n";

        $message .= "POS: " . number_format($sql_total_rowc['amount'], 2) . "  \r\n";

        $message .= "Transfer: " . number_format($sql_total_rowd['amount'], 2) . "  \r\n";

        $message .= "Discount: " . number_format($sql_total_rowe['amount'], 2) . "  \r\n";

        $message .= "Complementary: " . number_format($sql_total_rowf['amount'], 2) . "  \r\n";

        $message .= "Debt: " . number_format($sql_total_rowg['amount'], 2) . "  \r\n";

        $message .= "DATE: " . date("D M j, Y", strtotime($date_only)) . "\r\n ";

        // die();

        //
// A very simple PHP example that sends a HTTP POST to a remote site
//

// print "https://fshsms.com/sms/sendsms.php?user=miki_2006&password=Health@06&mobile=".$siteinfo->phone."&senderid=".SENDER_NAME."&message=".urlencode($message)."";

// die();

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, "https://fshsms.com/sms/sendsms.php?user=miki_2006&password=Health@06&mobile=" . $siteinfo->phone . "&senderid=" . SENDER_NAME . "&message=" . urlencode($message) . "");

// Receive server response ...

        curl_setopt($ch, CURLOPT_HEADER, 0);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');

        curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);

        $server_output = curl_exec($ch);

        curl_close($ch);
    }

    $session->message("Business Day Ended With Success");
    Kwed::redirect_to(Kwed::url_for("/dashboard/"));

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
            <h4 class="page-title">End Business Day
            </h4>
          </div>
        </div>
      </div>
      <!-- end row -->

      <div class="row">
        <div class="col-12">
          <div class="card m-b-20">
            <div class="card-body">

              <div class="widget-content widget-content-area">


                <h3 class="box-title">Current Date (<?php print date("D j F Y", strtotime($date_only))?>)
                  Next Capture Date Will be (<?php print date("D j F Y")?>)
                </h3><br><br>

                <span class="text-danger">Note: Please always end your business day after 12:00am </span>

                <br><br>

                <?php
$count = mysqli_num_rows($result_b);
$count_cash = $result_cash->num_rows;
if (($count >= 1) || ($count_cash) >= 1): ?>
                <span style="color: red">Sorry You cannot end the business day, because you have <?php print $count;?>
                  on going transaction(s) & <?php print $count_cash?> Receipts hasn't been received </span>

                <?php else: ?>
                <form action="<?php print Kwed::h(get_current_path())?>" method="POST">
                  <br>
                  <button id="end_day" class="btn btn-danger" type="submit">End Bussiness Day</button>
                </form>
                <?php endif?>
              </div>

            </div>
          </div>
        </div> <!-- end col -->
      </div> <!-- end row -->


    </div> <!-- container-fluid -->

  </div> <!-- content -->

  <?php require_once SHARED_PATH . '/general_footer.php';?>
  <?php require_once SHARED_PATH . '/table_footer.php';?>

  <script type="text/javascript">
  $("#end_day").click(function() {
    if (confirm("Are you sure you want to End Bussiness Day?")) {} else {
      return false;
    }
  });
  </script>