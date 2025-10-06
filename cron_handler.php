<?php require_once './private/initialize.php';?>

<?php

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

 }

    $session->message("Business Day Ended With Success");
    
    echo "Business Day Ended With Success";

?>
