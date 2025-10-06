<?php  require_once '../../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('debtors');?>


<?php $tracking_no = $_GET['tracking_no']; ?>

<?php $transaction =  Transaction::find_by_tracking_no($tracking_no); 


if (!$transaction) {
  

  $session->message("Table Doesnt Exist");
  Kwed::redirect_to(Kwed::url_for("/w/"));
}


  $sql = "SELECT * FROM debt WHERE tracking_no = '".Kwed::e($transaction->tracking_no)."' ";

  $sql .= "AND cleared = '1' ";

 $result = $db->query($sql);

 if ($result->num_rows >= 1) {

    $session->message("Sorry debt cleared");
    Kwed::redirect_to(Kwed::url_for("/"));

 }


$check = Query::check_receipt_status($transaction->tracking_no);

  if ($check->num_rows >= 1) {
  $session->message('Please confirm if all item has been seen and served before printintg bill.');
   Kwed::redirect_to(Kwed::url_for("/"));
 }

 $sql = "SELECT * FROM debt WHERE tracking_no = '".Kwed::e($transaction->tracking_no)."' ";

 $result = $db->query($sql);

 if ($result->num_rows < 1) {
   
    $session->message("Sorry debt not found");
    Kwed::redirect_to(Kwed::url_for("/"));

 }

 $sql = "SELECT * FROM receipt WHERE tracking_code = '".Kwed::e($transaction->tracking_no)."' ";

 $result = $db->query($sql);

 if ($result->num_rows < 1) {
   
    $session->message("Sorry debt receipt not found");
    Kwed::redirect_to(Kwed::url_for("/"));

 }

?>


<html>
  <head>

<style> @media print { #printoff { display: none; } } </style>

<title><?php print $company_name ?></title>
    </head>

    <body onload="window.print();">

<table style="font-size: 14px; font-family: Arial, Helvetica, sans-serif" width="300px" cellspacing="1" cellpadding="2">
<tbody><tr>
<!--<td><img src="tools/logo.png" border="0" width="38px" height="40px"></td>-->
<td colspan="2" align="center"><div style="width: 40px; margin-bottom: 3px" bis_skin_checked="1"><img src="<?php print Kwed::url_for("/images/login-logo.png") ?>" width="100%" border="0"></div><font size="4" face="arial" color="#000000"><b><?php print $company_name ?></b><br><font size="2"><?php print $siteinfo->company_address ?></font></font></td>
</tr>

<tr><td colspan="2" style="border-top: 1px solid #333333" height="25px" align="center"><font face="arial">Table No.: <b><?php print Kwed::e($transaction->table_no);?></b></font></td>
</tr>

<tr><td colspan="2" height="25px" align="center"><font face="arial">Reciept No.: <b>
<?php print Kwed::e($transaction->tracking_no);?> (DEBT)
  
</b></font></td>
</tr>

<tr><td style="border-bottom: 1px solid #333333" colspan="2" height="23px"><div style="text-align: center;" bis_skin_checked="1"><font face="arial"><b><?php print date("F j, Y, g:i a"); ?></b></font></div>

</td></tr>
</tbody></table>
<table style="font-size: 14px; font-family: Arial, Helvetica, sans-serif" width="300px" cellspacing="0" cellpadding="2">
<tbody><tr>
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

<?php foreach (Transaction::find_by_tracking_all($transaction->tracking_no) as $key): 

$product = Store::find_by_idnumb($key->product_id);

$find_store = Store::find_by_idnumb($product->id_number);
?>

<tr>

<td style="line-height: 1.1em">
<font face="arial">
<?php print Kwed::h($find_store->name) ?><br></font>
</td>
<td style="line-height: 1.1em" align="center">
<font face="arial">

<?php print Kwed::h($key->qty_sold) ?>

<br></font>
</td>
<td style="line-height: 1.1em" align="right">
<font face="arial">
<?php print NAIRA . Kwed::h(number_format($find_store->selling_price,2)) ?><br></font>
</td>
<td style="line-height: 1.1em" align="right">
<font face="arial">

<?php 

$total_bill_amount = (float)$find_store->selling_price * (int)$key->qty_sold;

print NAIRA . Kwed::h(number_format($total_bill_amount,2)) ?>

<br></font>
</td>
</tr>

<?php endforeach; ?>

<tr>
<td colspan="4" style="border-top: 2px solid #333" valign="top">

<table width="100%" cellspacing="0" cellpadding="1">
<tbody><tr>

<td valign="top">
<table style="font-size: 13px" width="100%" cellspacing="0" cellpadding="1">

<tbody><tr>
<td style="border-top: 0px dotted #333333" height="30px" align="right"><font face="arial">Total:</font></td>
<td style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333" height="30px" align="right"><font face="arial"><b>
             <?php

            $sum_transactions = Transaction::sum_transaction($transaction->tracking_no);

             print NAIRA. Kwed::h(number_format($sum_transactions['total_amount'],2)) ?>
      </b></font></td>
</tr>
</tbody></table>
</td>
<td>&nbsp;</td>
<td style="border-left: 1px solid #333" valign="top">
<table style="font-size: 13px" width="100%" cellspacing="0" cellpadding="1">
<tbody>


<tr>
<td style="border-top: 0px solid #333333" height="30px" align="right"><font face="arial">Amount Paying:</font></td>
<td style="border-top: 0px solid #333333" height="30px" align="right"><font face="arial">      

<?php 


$sql = "SELECT amount_paid,amount FROM debt WHERE tracking_no = '".Kwed::e($transaction->tracking_no)."' ";

$sql .= "AND cleared = '0' ";

$result = $db->query($sql);

$row_debt = $result->fetch_assoc();

$result->free();

$total_transaction_amount =  (float)$row_debt['amount'] - (float)$row_debt['amount_paid'] ;



print NAIRA. number_format($total_transaction_amount,2);

 ?>


      
      
  </font></td>
</tr>
<tr>


<td height="30px" align="right"><font face="arial">Amount Paid:</font></td>
<td height="30px" align="right"><font face="arial">

<?php

$get_tempcash = "

SELECT amount FROM `temp_cash`
WHERE tracking_no = '".Kwed::e($transaction->tracking_no)." ';

";

$get_tempcash_result = $db->query($get_tempcash);

$get_tempcash_row = $get_tempcash_result->fetch_assoc();


$get_temptransfer = "

SELECT amount FROM `temp_transfer`
WHERE tracking_no = '".Kwed::e($transaction->tracking_no)." ';

";

$get_temptransfer_result = $db->query($get_temptransfer);

$get_temptransfer_row = $get_temptransfer_result->fetch_assoc();


$get_temppos = "

SELECT amount FROM `temp_pos`
WHERE tracking_no = '".Kwed::e($transaction->tracking_no)." ';

";

$get_temppos_result = $db->query($get_temppos);

$get_temppos_row = $get_temppos_result->fetch_assoc();

$total_temp_amounts = (float)$get_tempcash_row['amount'] + (float)$get_temptransfer_row['amount'] + (float)$get_temppos_row['amount'];


print NAIRA. Kwed::h(number_format($total_temp_amounts,2));


// die();

 ?>

</font></td>
</tr>

    

  <?php 


  $abc = $total_temp_amounts;

  $total_change = $abc - $total_transaction_amount;



  //print NAIRA. number_format($total_change,2);
   ?>
      
</tbody></table>
</td>

</tr>
</tbody></table>

</td>
</tr>


<tr><td colspan="4" height="30px" align="center"><font face="arial">Attendant: <b><?php

print $username;

 ?> </b></font></td></tr>
<tr><td colspan="4" style="border-top: 2px solid #333333" height="50px" align="center"><!--<font face="arial" size="1"><b>T & C:</b> Service paid for: No refund of money after payment.</font>--><div style="display: block; margin-top: 3px" bis_skin_checked="1"><font face="arial"><b><i>Thank you for your patronage! We look forward to seeing you again...</i></b></font></div></td></tr>
</tbody></table>



<br>
<!-- <b>Warning</b>:  Undefined property: Site::$send_sms in <b>C:\xampp\htdocs\mike\dynasty\w\print_reciept.php</b> on line <b>350</b><br> -->
</body>

</html>


<?php   


// Move data to the master tables


$get_tempcash = "

SELECT amount FROM `cash`
WHERE tracking_no = '".Kwed::e($transaction->tracking_no)." ';

";

$get_tempcash_result = $db->query($get_tempcash);



$get_temptransfer = "

SELECT amount FROM `transfer`
WHERE tracking_no = '".Kwed::e($transaction->tracking_no)." ';

";

$get_temptransfer_result = $db->query($get_temptransfer);



$get_temppos = "

SELECT amount FROM `pos`
WHERE tracking_no = '".Kwed::e($transaction->tracking_no)." ';

";

$get_temppos_result = $db->query($get_temppos);


if ($get_tempcash_result->num_rows >= 1) {
  
  $sql_cash ="

UPDATE cash SET amount = amount + '".(float)$total_transaction_amount."'

WHERE tracking_no = '".Kwed::e($transaction->tracking_no)."';


";



}elseif ($get_temptransfer_result->num_rows >= 1) {
    $sql_cash ="

UPDATE transfer SET amount = amount + '".(float)$total_transaction_amount."'

WHERE tracking_no = '".Kwed::e($transaction->tracking_no)."';


";

$sql_cash_result = $db->query($sql_cash);
}elseif ($get_temppos_result->num_rows >= 1) {
    $sql_cash ="

UPDATE pos SET amount = amount + '".(float)$total_transaction_amount."'

WHERE tracking_no = '".Kwed::e($transaction->tracking_no)."';


";

}else{

  $sql_cash = "INSERT INTO transfer ( amount,tracking_no,date_only,time_only,user_id )";

  $sql_cash .= "VALUES( ";

  $sql_cash .= " '".Kwed::e($total_transaction_amount)."', ";

  $sql_cash .= " '".Kwed::e($transaction->tracking_no)."', ";

  $sql_cash .= " '".Kwed::e($transaction->date_only)."', ";

  $sql_cash .= " '".Kwed::e($transaction->time_only)."', ";

  $sql_cash .= " '".Kwed::e($logged_user->id)."' ";

  $sql_cash .=") ";

}
// print $sql_cash;

// die();
$sql_cash_result = $db->query($sql_cash);





// Delete the transaction from the old table


$delete_cash = "DELETE FROM temp_cash WHERE tracking_no = '".Kwed::e($transaction->tracking_no)."' ";

$db->query($delete_cash);


$delete_pos = "DELETE FROM temp_pos WHERE tracking_no = '".Kwed::e($transaction->tracking_no)."' ";

$db->query($delete_pos);

$delete_transfer = "DELETE FROM temp_transfer WHERE tracking_no = '".Kwed::e($transaction->tracking_no)."' ";

$db->query($delete_transfer);



$sql = "UPDATE debt set cleared = '1', ";
$sql .= "date_cleared = '".date('y-m-d')."', ";
$sql .= "time_cleared = '".$time_only."', ";
$sql .= "cleared_by = '".Kwed::e($logged_user->id)."' ";
$sql .= "WHERE tracking_no  = '".Kwed::e($transaction->tracking_no)."' ";

// print $sql;

// die();

$db->query($sql);

$sql = "UPDATE receipt SET amount_paid =  amount_paid + '".(float)$total_transaction_amount."' ";
$sql .= "WHERE tracking_code =  '".Kwed::e($transaction->tracking_no)."'  ";

// print $sql;

$db->query($sql);
