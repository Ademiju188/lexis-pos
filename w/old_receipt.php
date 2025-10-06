<?php  require_once '../private/initialize.php';  ?>

<?php Mike::require_login(); ?>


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

 if ($result->num_rows < 1) {
   
  $session->message("You must print the bill before trying to print the receipt");
  Mike::redirect_to(Kwe2d::url_for("/w/"));

 }

?>

<style> @media print { #printoff { display: none; } } </style>

<title><?php print $company_name ?></title>
<!--<body onLoad="window.print(); window.onfocus=function(){ window.location='tablet/sales.php'; }" topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0">-->
<body onLoad="window.print();" topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0">

<!--<p align="left" id="printoff"><a href="tablet/sales.php" style="text-decoration: none; color:#0099CC; font-size: 20px">&lsaquo; Back</a></p>-->

<table width="300px" cellspacing="1" cellpadding="2" style="font-size: 14px; font-family: Arial, Helvetica, sans-serif">
<tr>
<td align="center" colspan="2"><font face="arial" size="4" color="#000000"><b>Customer Bill <?php print Mike::h($transaction->table_no) ?></b></font>
</td>
</tr>
<!-- <tr><td align="center" colspan="2" style="border-top: 1px solid #333333" height="25px"><font face="arial">Table No.: <b></b></font></td>
</tr> -->

<tr><td align="center" colspan="2" height="25px"><font face="arial">Receipt Tag.: <b><?php  
print Mike::h($transaction->tracking_no)?></b></font></td>
</tr>

<tr><td align="center" height="23px" style="border-bottom: 1px solid #333333" colspan="2"><div style="display: inline"><font face="arial"><b><?php print date("F j, Y, g:i a"); ?></b></font></div>
  <!-- <div style="float: right; display: inline"><font face="arial"><b>ITEM LIST</b> (NGN)</font></div> -->
</td></tr>
</table>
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

$product = Shop::find_by_id($key->product_id);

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
<?php print NAIRA . Mike::h(number_format($product->selling_price,2)) ?><br></font>
</td>
<td align="right" style="line-height: 1.1em">
<font face="arial">

<?php 

$total_bill_amount = (float)$product->selling_price * (int)$key->qty_sold;

print NAIRA . Mike::h(number_format($total_bill_amount,2)) ?>

<br></font>
</td>
</tr>

<?php endforeach ?>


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

