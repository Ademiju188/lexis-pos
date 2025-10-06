<?php  require_once '../../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('bill');?>


<?php $tracking_no = $_GET['tracking_no']; ?>

<?php $transaction =  TempTransaction::find_by_tracking_no($tracking_no); 


if (!$transaction) {
  

  $session->message("Table Doesnt Exist");
  Kwed::redirect_to(Kwed::url_for("/cashier/bill/"));
}

$check = Query::check_receipt_status($transaction->tracking_no);

  if ($check->num_rows >= 1) {
  $session->message('Please confirm if all item has been seen and served before printintg bill.');
   Kwed::redirect_to(Kwed::url_for("/cashier/bill/"));
 }

?>

<style> @media print { #printoff { display: none; } } </style>

<title><?php print $company_name ?></title>
<!--<body onLoad="window.print(); window.onfocus=function(){ window.location='tablet/sales.php'; }" topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0">-->
<body onLoad="window.print();" topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0">

<!--<p align="left" id="printoff"><a href="tablet/sales.php" style="text-decoration: none; color:#0099CC; font-size: 20px">&lsaquo; Back</a></p>-->

<table width="300px" cellspacing="1" cellpadding="2" style="font-size: 14px; font-family: Arial, Helvetica, sans-serif">

<tr>
<!--<td><img src="tools/logo.png" border="0" width="38px" height="40px"></td>-->
<td colspan="2" align="center"><div>
<img style="height: 90px; width:90px;" class="img-fluid" src="<?php print Kwed::url_for("/images/logos/".$siteinfo->logo) ?>" alt="">
</div><font size="4" face="arial" color="#000000"><b><?php print $company_name ?></b><br><font size="2">
  <?php print $siteinfo->company_address ?></font></font></td>
</tr>

<tr>
<td align="center" colspan="2"><font face="arial" size="4" color="#000000"><b>Customer Bill <?php print Kwed::h($transaction->table_no) ?></b></font>
</td>
</tr>
<!-- <tr><td align="center" colspan="2" style="border-top: 1px solid #333333" height="25px"><font face="arial">Table No.: <b></b></font></td>
</tr> -->

<tr><td align="center" colspan="2" height="25px"><font face="arial">Bill Tag.: <b><?php  
print Kwed::h($transaction->tracking_no)?></b></font></td>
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

$product = Store::find_by_idnumb($key->product_id);

$find_store = Store::find_by_idnumb($product->id_number);

?>

<tr>
<td style="line-height: 1.1em">
<font face="arial">
<?php print Kwed::h($find_store->name) ?><br></font>
</td>
<td align="center" style="line-height: 1.1em">
<font face="arial">
<?php print Kwed::h($key->qty_sold) ?><br></font>
</td>
<td align="right" style="line-height: 1.1em">
<font face="arial">
<?php print NAIRA . Kwed::h(number_format($find_store->selling_price,2)) ?><br></font>
</td>
<td align="right" style="line-height: 1.1em">
<font face="arial">

<?php 

$total_bill_amount = (float)$find_store->selling_price * (int)$key->qty_sold;

print NAIRA . Kwed::h(number_format($total_bill_amount,2)) ?>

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

             print NAIRA. Kwed::h(number_format($sum_transactions['total_amount'],2)) ?>
    </td>
</tr>
<tr>
<td style="border-top: 0px dotted #333333" height="30px" align="right"><font face="arial">VAT:</font></td>
<td style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333" height="30px" align="right"><font face="arial"><b>
            <?php

            $sum_transactions_vat = TempTransaction::sum_transaction_vat($transaction->tracking_no);

             print NAIRA. Kwed::h(number_format($sum_transactions_vat['total_vat'],2)) ?>
    </td>
</tr>
<tr>
<td style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333" height="30px" align="right"><font face="arial">Total:</font></td>
<td style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333" height="30px" align="right"><font face="arial"><b>
 <?php

            $sum_transactions = TempTransaction::sum_transaction($transaction->tracking_no);
            $totalAmount = $sum_transactions_vat['total_vat'] + $sum_transactions['total_amount'];
             print NAIRA. Kwed::h(number_format($totalAmount,2)) ?>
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

print Kwed::f($user->full_name);

 ?> </b></font></td></tr>

 <tr><td height="30px" colspan="4" align="center"><font face="arial">Attention: <b>
  
  All items marked * attract value added tax 




</b></font></td></tr> 

<tr><td height="30px" colspan="4" align="center"><font face="arial">Tax ID:  <b>
  
  11631242-0001




</b></font></td></tr> 

</table>
</body>


<?php 

$sql = "UPDATE bill SET c_printed = 1 ";

$sql .= "WHERE tracking_code = '".$transaction->tracking_no."' ";

$db->query($sql);
