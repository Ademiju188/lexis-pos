<?php  require_once '../../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('receipt');?>

<?php $tracking_no = $_GET['tracking_no']; ?>

<?php $transaction =  Transaction::find_by_tracking_no($tracking_no); 


if (!$transaction) {
  

  $session->message("Table Doesnt Exist");
  Kwed::redirect_to(Kwed::url_for("/cashier/receipt/"));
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
<td colspan="2" align="center"><div>
<img style="height: 90px; width:90px;" class="img-fluid" src="<?php print Kwed::url_for("/images/logos/".$siteinfo->logo) ?>" alt="">
</div><font size="4" face="arial" color="#000000"><b><?php print $company_name ?></b><br><font size="2">
  <?php print $siteinfo->company_address ?></font></font></td>
</tr>

<tr><td colspan="2" style="border-top: 1px solid #333333" height="25px" align="center"><font face="arial">Table No.: <b><?php print Kwed::e($transaction->table_no);?></b></font></td>
</tr>

<tr><td colspan="2" height="25px" align="center"><font face="arial">Reciept No.: <b>
<?php print Kwed::e($transaction->tracking_no);?>
  
</b></font></td>
</tr>

<tr><td style="border-bottom: 1px solid #333333" colspan="2" height="23px"><div style="text-align: center;" bis_skin_checked="1"><font face="arial"><b>

<?php print Kwed::h(date("F j, Y, g:i a",strtotime($transaction->date_only." ".$transaction->time_only))) ?>

</b></font></div>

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
<tbody><tr>
<td style="border-top: 0px dotted #333333" height="30px" align="right"><font face="arial">Discount:</font></td>
<td style="border-top: 0px dotted #333333" height="30px" align="right"><font face="arial">₦0.00</font></td>
</tr>

<tr>
<td style="border-top: 0px solid #333333" height="30px" align="right"><font face="arial">Amount Paying:</font></td>
<td style="border-top: 0px solid #333333" height="30px" align="right"><font face="arial">      

<?php print NAIRA. Kwed::h(number_format($sum_transactions['total_amount'],2)) ?>
      
      
  </font></td>
</tr>
<tr>
<td height="30px" align="right"><font face="arial">Amount Paid:</font></td>
<td height="30px" align="right"><font face="arial">

<?php 

$temp_cash = "SELECT SUM(amount) AS amount FROM cash WHERE tracking_no = '".Kwed::e($transaction->tracking_no)."'  ";

$temp_cash_query = $db->query($temp_cash);

$temp_cash_result = $temp_cash_query->fetch_assoc();

$temp_cash_amount = (float)$temp_cash_result['amount'];



$temp_pos = "SELECT SUM(amount) AS amount FROM pos WHERE tracking_no = '".Kwed::e($transaction->tracking_no)."'  ";

$temp_pos_query = $db->query($temp_pos);

$temp_pos_result = $temp_pos_query->fetch_assoc();

$temp_pos_amount = (float)$temp_pos_result['amount'];


$temp_transfer = "SELECT SUM(amount) AS amount FROM transfer WHERE tracking_no = '".Kwed::e($transaction->tracking_no)."'  ";

$temp_transfer_query = $db->query($temp_transfer);

$temp_transfer_result = $temp_transfer_query->fetch_assoc();

$temp_transfer_amount = (float)$temp_transfer_result['amount'];

$total_temp_transaction =  $temp_cash_amount + $temp_pos_amount + $temp_transfer_amount;



print NAIRA. number_format($total_temp_transaction,2);

 ?>

</font></td>
</tr>

<tr>
<td height="30px" align="right"><font face="arial">TIP:</font></td>
<td height="30px" align="right"><font face="arial">₦0.00</font></td>
</tr>

<tr>

<?php 

  $sql_debt = "SELECT * FROM `debt` WHERE tracking_no = '".Kwed::e($transaction->tracking_no)."' ";

  $sql_debt_result = $db->query($sql_debt);

 ?>
<td style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333" height="30px" align="right"><font face="arial">

<?php
if ($sql_debt_result->num_rows >= 1) {

  print "Debt:";



}else{

  print  "Change:";
} ?>    

</font></td>
<td style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333" height="30px" align="right"><font face="arial"><b>     

  <?php 


    if ($sql_debt_result->num_rows >= 1) {
    
  $sql_debt_row = $sql_debt_result->fetch_assoc();

  $total_change = (float)$sql_debt_row['amount'] - (float)$sql_debt_row['amount_paid'];

  }else{

  $total_change = $total_temp_transaction - (float)$sum_transactions['total_amount'];

  }


  print NAIRA. number_format($total_change,2);
   ?>
      



  </b></font></td>
</tr>
</tbody></table>
</td>

</tr>
</tbody></table>

</td>
</tr>

<tr><td colspan="4" height="40px" align="left"><br><font size="2" face="arial"><b>PAID WITH </b>

<?php 


// cash_amount
// pos_amount
// transfer_amount

if (($temp_cash_amount >= 1) && ($temp_pos_amount < 1) && ($temp_transfer_amount < 1) ) {

  print "(Cash ".NAIRA.number_format($temp_cash_amount,2).")";
}elseif (($temp_pos_amount >= 1) && ($temp_cash_amount < 1) && ($temp_transfer_amount < 1)) {

  print "(POS ".NAIRA.number_format($temp_pos_amount,2).")";
}elseif (($temp_transfer_amount >= 1) && ($temp_pos_amount < 1) && ($temp_cash_amount < 1)) {

  print "(Transfer ".NAIRA.number_format($temp_transfer_amount,2).")";
}elseif ($temp_pos_amount >= 1 && $temp_transfer_amount >= 1 && $temp_cash_amount >= 1) {

  print "(POS ".NAIRA.number_format($temp_pos_amount,2).", Transfer ". NAIRA.number_format($temp_transfer_amount,2).", Cash ". NAIRA.number_format($temp_cash_amount,2).")";
}elseif ($temp_cash_amount >= 1 && $temp_pos_amount >= 1) {

  print "(Cash ".NAIRA.number_format($temp_cash_amount,2).", POS ". NAIRA.number_format($temp_pos_amount,2).")";
}elseif ($temp_cash_amount >= 1 && $temp_transfer_amount >= 1) {

  print "(Cash ".NAIRA.number_format($temp_cash_amount,2).", Transfer ". NAIRA.number_format($temp_transfer_amount,2).")";
}elseif ($temp_pos_amount >= 1 && $temp_transfer_amount >= 1) {

  print "(POS ".NAIRA.number_format($temp_pos_amount,2).", Transfer ". NAIRA.number_format($temp_transfer_amount,2).")";
}



 ?>



</font><br><br></td></tr>
<tr><td colspan="4" height="30px" align="center"><font face="arial">Attendant: <b><?php

$waiter_name = Admin::find_by_id($transaction->sold_by);

print Kwed::f($waiter_name->username);

 ?> </b></font></td></tr>
<tr><td colspan="4" style="border-top: 2px solid #333333" height="50px" align="center"><!--<font face="arial" size="1"><b>T & C:</b> Service paid for: No refund of money after payment.</font>--><div style="display: block; margin-top: 3px" bis_skin_checked="1"><font face="arial"><b><i>Thank you for your patronage! We look forward to seeing you again...</i></b></font></div></td></tr>
</tbody></table>



<br>
<!-- <b>Warning</b>:  Undefined property: Site::$send_sms in <b>C:\xampp\htdocs\mike\dynasty\w\print_reciept.php</b> on line <b>350</b><br> -->
</body>

</html>

<?php

$sql = "UPDATE receipt SET c_printed = 1 ";

$sql .= "WHERE tracking_code = '".$transaction->tracking_no."' ";

$db->query($sql);
