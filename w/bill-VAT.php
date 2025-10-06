<?php  require_once '../private/initialize.php';  ?>

<?php Mike::require_login();

Mike::is_waiter();

 ?>


<?php $tracking_no = $_GET['tracking_no']; ?>

<?php $transaction =  TempTransaction::find_by_tracking_no($tracking_no);


if (!$transaction) {


  $session->message("Table Doesnt Exist");
  Mike::redirect_to(Mike::url_for("/w/"));
}

$check = Query::check_receipt_status($transaction->tracking_no);

  if ($check->num_rows >= 1) {
  $session->message('Please confirm if all item has been seen and served before printintg bill.');
   Mike::redirect_to(Mike::url_for("/"));
 }

 $sql = "SELECT * FROM bill WHERE tracking_code = '".Mike::e($transaction->tracking_no)."' ";

 $result = $db->query($sql);

 if ($result->num_rows >= 1) {

  $sql = "DELETE FROM bill WHERE tracking_code  = '".Mike::e($transaction->tracking_no)."' ";
  $sql .= "LIMIT 1 ";
  $db->query($sql);

  // $session->message("Bill Already Printed, please contact an admin if you want  a re-print");
  // Mike::redirect_to(Mike::url_for("/w/"));

 }

$message = " printed customer bill for table ".$transaction->table_no;
    
Notification::postNotification($logged_user,$message);

?>

<style> @media print { #printoff { display: none; } } </style>

<title><?php print $company_name ?></title>
<!--<body onLoad="window.print(); window.onfocus=function(){ window.location='tablet/sales.php'; }" topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0">-->
<body onLoad="window.print();" topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0">

<table style="font-size: 14px; font-family: Arial, Helvetica, sans-serif" width="300px" cellspacing="1" cellpadding="2">
<tbody><tr>
<!--<td><img src="tools/logo.png" border="0" width="38px" height="40px"></td>-->
<td colspan="2" align="center"><div>
<img style="height: 90px; width:90px;" class="img-fluid" src="<?php print Mike::url_for("/images/logos/".$siteinfo->logo) ?>" alt="">
</div><font size="4" face="arial" color="#000000"><b><?php print $company_name ?></b><br><font size="2">
  <?php print $siteinfo->company_address ?></font></font></td>
</tr>

<tr><td colspan="2" style="border-top: 1px solid #333333" height="25px" align="center"><font face="arial">

<strong>CUSTOMER BILL</strong>

<br>
  
Table No: <b><?php print Mike::e($transaction->table_no);?></b></font></td>
</tr>

<tr><td colspan="2" style="border-bottom: 1px solid #333333" height="25px" align="center"><font face="arial">Ref No.: <b><?php
print Mike::h($transaction->tracking_no)?></b></font></td>
</tr>
<table width="300px" cellspacing="0" cellpadding="2" style="font-size: 14px; font-family: Arial, Helvetica, sans-serif">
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

<?php foreach (TempTransaction::find_by_tracking_all($transaction->tracking_no) as $key):

$product = Store::find_by_idnumb($key->product_id);

$cat = Category::find_by_id($product->cat_id) ;

if ($cat->name == KITCHEN_CATEGORY) {
  $new_costs = (float)$product->selling_price * (int)$key->qty_sold;
}else{
$new_costs = ((float)$product->selling_price * (int)$key->qty_sold) / MATH_RULE;
}

// $product = Store::find_by_idnumb($product->id_number);

?>

<tr>
<td style="line-height: 1.1em">
<font face="arial">
<?php print Mike::h($product->name) ?><br></font>
</td>
<td align="center" style="line-height: 1.1em">
<font face="arial">
<?php print Mike::h($key->qty_sold) ?><br></font>
</td>
<td align="right" style="line-height: 1.1em">
<font face="arial">
<?php print NAIRA . Mike::h(number_format($new_costs/$key->qty_sold,2)) ?><br></font>
</td>
<td align="right" style="line-height: 1.1em">
<font face="arial">

<?php

$total_bill_amount = $new_costs;

print NAIRA . Mike::h(number_format($total_bill_amount,2)) ?>

<br></font>
</td>
</tr>

<?php endforeach ?>
<tr>
<td colspan="4" valign="top" style="border-top: 2px solid #333">

<table width="100%" cellpadding="1" cellspacing="0">
<tr>

<td valign="top">
<table width="100%" cellpadding="1" cellspacing="0" style="font-size: 13px">
<tr>
<td style="border-top: 0px dotted #333333" height="30px" align="right"><font face="arial">Sub-Total:</font></td>
<td style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333" height="30px" align="right"><font face="arial"><b>
            <?php

            $sum_transactions = TempTransaction::sum_transaction($transaction->tracking_no);


            $sum_transaction_kitchen = TempTransaction::sum_transaction_kitchen($transaction->tracking_no);

            $sum_transaction_nonkitchen = TempTransaction::sum_transaction_nonkitchen($transaction->tracking_no);

            $math_non_kitchen = $sum_transaction_nonkitchen['total_amount'] / MATH_RULE ;

            $sum_kitchen_nonkitchen = (float)$sum_transaction_kitchen['total_amount'] + (float)$math_non_kitchen  ;

            // $new_selling_price = $sum_transactions['total_amount'] / MATH_RULE; 

            $new_selling_price = $sum_kitchen_nonkitchen; 
            
            print NAIRA. Mike::h(number_format($sum_kitchen_nonkitchen,2));
            
             
             ?>
    </td>
</tr>

<?php 

$sql = "SELECT SUM(vat) AS vat, SUM(consumption) AS consumption FROM temp_transactions ";

$sql .= "WHERE tracking_no =  '".$tracking_no."' ";

$sum_result = $db->query($sql);

$sum_row = $sum_result->fetch_assoc();

$sum_row_both = + (float)$sum_row['consumption'] + (float)$sum_row['vat']


?>

<tr>
<td style="border-top: 0px dotted #333333" height="30px" align="right"><font face="arial">7.5% Tax:</font></td>
<td style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333" height="30px" align="right"><font face="arial"><b>
  <?php  $tax =  (VAT / 100) * $math_non_kitchen;
  
  print NAIRA.number_format($tax,2);
  
  ?>
    </td>
</tr>

<!-- <tr>
<td style="border-top: 0px dotted #333333" height="30px" align="right"><font face="arial">Consumption Tax 5%:</font></td>
<td style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333" height="30px" align="right"><font face="arial"><b>
  <?php  //$c_fee =  (CONSUMPTION_FEE / 100) * $math_non_kitchen;
  
  //print NAIRA.number_format($c_fee,2);
  
  ?>
    </td>
</tr> -->


<tr>
<td style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333" height="30px" align="right"><font face="arial">Total:</font></td>
<td style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333" height="30px" align="right"><font face="arial"><b>
 <?php

            $sum_transactions = TempTransaction::sum_transaction($transaction->tracking_no);
            
            $totalAmount = $tax + $sum_transactions['total_amount'];
             print NAIRA. Mike::h(number_format($totalAmount,2)) ?>
    </td>

</b></font></td>
</tr>
</table>
</td>
<td>&nbsp;</td>
<td valign="top" >
<table width="100%" cellpadding="1" cellspacing="0" style="font-size: 13px">
<tr>

</table>
</td>

</tr>
</table>

</td>
</tr>

<tr><td height="30px" colspan="4" align="center"><font face="arial">Attendant: <b><?php

$user = Admin::find_by_id($transaction->sold_by);

print Mike::f($user->full_name);

 ?> </b></font></td></tr>

</table>
</body>


<?php

$sql = "INSERT INTO bill (table_no,   tracking_code,   date_only ,  time_only,   user_id) VALUES( ";

$sql .= "'".Mike::e($transaction->table_no)."', ";

$sql .= "'".Mike::e($transaction->tracking_no)."', ";

$sql .= "'".$date_only."', ";

$sql .= "'".$time_only."', ";

$sql .= "'".Mike::e($transaction->sold_by)."' ";

$sql .= ") ";

$db->query($sql);


 ?>
