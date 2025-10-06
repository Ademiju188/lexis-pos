<?php  

require_once '../../private/initialize.php';  

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'Exception.php';
require 'PHPMailer.php';
require 'SMTP.php';


if (Mike::is_get_request()) {

$start = $_GET['date'];

$end = $_GET['date2'];

$user_id = $_GET['user_id'] ?? '';

$company = $company_name;

// Total

$sql_total = "SELECT SUM(total_amount) AS total_amount FROM receipt  ";

$sql_total .= " WHERE (date_only BETWEEN '".Mike::e($start)."' AND '".Mike::e($end)."') ";

  if ($user_id == '') {
    //Do Nothing
  }else{

$sql_total .= "AND user_id = '".Mike::e($user_id)."' ";

}

$result = $db->query($sql_total);

$row = $result->fetch_assoc();

$total = NAIRA. Mike::h(number_format($row['total_amount'],2));

// ! Total

// Cash

$sql_total = "SELECT SUM(amount) AS amount, SUM(change_remaining) AS change_remaining FROM cash  ";

$sql_total .= " WHERE (date_only BETWEEN '".Mike::e($start)."' AND '".Mike::e($end)."') ";

  if ($user_id == '') {
    //Do Nothing
  }else{

$sql_total .= "AND user_id = '".Mike::e($user_id)."' ";

}

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

$cash_minus_change = $sql_total_row['amount'] - $sql_total_row['change_remaining'];

$cash = NAIRA. number_format($cash_minus_change,2);

// ! Cash

// POS

$sql_total = "SELECT SUM(amount) AS amount FROM pos  ";

$sql_total .= " WHERE (date_only BETWEEN '".Mike::e($start)."' AND '".Mike::e($end)."') ";

  if ($user_id == '') {
    //Do Nothing
  }else{

$sql_total .= "AND user_id = '".Mike::e($user_id)."' ";

}



$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

$pos = NAIRA. number_format($sql_total_row['amount'],2);

// ! POS

// Transfer

$sql_total = "SELECT SUM(amount) AS amount FROM transfer  ";

$sql_total .= " WHERE (date_only BETWEEN '".Mike::e($start)."' AND '".Mike::e($end)."') ";

  if ($user_id == '') {
    //Do Nothing
  }else{

$sql_total .= "AND user_id = '".Mike::e($user_id)."' ";

}


$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

$transfer = NAIRA. number_format($sql_total_row['amount'],2);

// ! Transfer

// Discount

$sql_total = "SELECT SUM(amount) AS amount FROM discount  ";

$sql_total .= " WHERE (date_only BETWEEN '".Mike::e($start)."' AND '".Mike::e($end)."') ";

  if ($user_id == '') {
    //Do Nothing
  }else{

$sql_total .= "AND waiter_id = '".Mike::e($user_id)."' ";

}


$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

$discount = NAIRA. number_format($sql_total_row['amount'],2);

// ! Discount

// Profit

$sql_total = "SELECT SUM(profit) AS amount FROM transactions  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Mike::e($start) . "' AND '" . Mike::e($end) . "') ";

if ($args['user'] == 'all') {
  //Do Nothing
} else {

    $sql_total .= "AND sold_by = '" . Mike::e($user_id) . "' ";

}

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

$profit = NAIRA . number_format($sql_total_row['amount'], 2);

// ! Profit

// Complementary

$sql_total = "SELECT SUM(amount) AS amount FROM complementary  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Mike::e($start) . "' AND '" . Mike::e($end) . "') ";

if ($args['user'] == 'all') {

} else {

    $sql_total .= "AND user_id = '" . Mike::e($user_id) . "' ";

}

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

$complementary = NAIRA . number_format($sql_total_row['amount'], 2);

// ! Complementary

// Debt

$sql_total = "SELECT SUM(amount - amount_paid) AS amount FROM debt  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Mike::e($start) . "' AND '" . Mike::e($end) . "') ";

if ($user_id == '') {
  //Do Nothing
}else{

$sql_total .= "AND user_id = '".Mike::e($user_id)."' ";

}

$sql_total .= "AND cleared =  0 ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

$debt =  NAIRA . number_format($sql_total_row['amount'], 2);

// ! Debt

$mail = new PHPMailer(true);  

$body = "
<html>
<head>
<title>End of Day</title>
</head>
<body>

<h3 style='padding-bottom: 10px;'>Sales report of ".$company."</h3>\n\r

<h3><strong> Total:</strong> ".$total."</h3>\n\r
<h3><strong> Cash:</strong> ".$cash."</h3>\n\r
<h3><strong> POS:</strong> ".$pos."</h3>\n\r
<h3><strong> Transfer:</strong> ".$transfer."</h3>\n\r
<h3><strong> Discount:</strong> ".$discount."</h3>\n\r
<h3><strong> Profit:</strong> ".$profit."</h3>\n\r
<h3><strong> Complementary:</strong> ".$complementary."</h3>\n\r
<h3><strong> Debt:</strong> ".$debt."</h3>\n\r

<h4 style='padding-top: 10px;'>Thank you for using Lexispos...</h4>\n\r

</body>
</html>
";


    $mail->isSMTP();        
    $mail->SMTPOptions = array(
      'ssl' => array(
        'verify_peer' => false,
        'verify_peer_name' => false,
        'allow_self_signed' => true,
      )
      );
    $mail->SMTPDebug = 2;
    $mail->Mailer = "smtp";                                 
    $mail->Host       = 'ssl://smtp.gmail.com';                    
    $mail->SMTPAuth   = true;                                   
    $mail->Username   = 'lateeftijani66@gmail.com';                    
    $mail->Password   = 'iwgnpixuapjiqtls';                              
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;     
    $mail->Port       = 465;            
    $mail->setFrom('lateeftijani66@gmail.com', 'Lexis Pos');

    $mail->addAddress('blessinglateef66@gmail.com');            
    
    $mail->isHTML(true);                                 
    $mail->Subject = "End of Day Report for ".$start." to ".$end.".";
    $mail->Body    = $body;
    $mail->AltBody = strip_tags($body);

    if($mail->send()) {
    echo 'Message has been sent';
    }else {
    echo "Message could not be sent.";
    }

    $session->message("End of Day Report Sent Successfully.");

    Mike::redirect_to(Mike::url_for("/report/sales_analysis/"));

}    
else {
  echo "Sorry something went wrong!";
}


?>