<?php
/*This website was developed by Kwed.
Contact Info are as following.
Facebook kwedbh
Email: kwedng@gmail.com
Phone 09078728644 (Call and text Only)
Whatsapp 08106164751.
*/
 require '../private/initialize.php';


 $tracking_no = $_GET['tracking_no'];?>

<?php


$find_by_track_number =  TempTransaction::find_by_track_number($tracking_no);

 if ($find_by_track_number == false) {
  Mike::redirect_to(Mike::url_for("/"));
 }

 $sql = "SELECT * FROM temp_transactions ";
 $sql .= "WHERE tracking_no = '".mysqli_real_escape_string($db,$find_by_track_number->tracking_no)."' ";

 $sql .= "AND served = 0 ";

 // print $sql;
 $result = mysqli_query($db,$sql);

 // die();

if ($result->num_rows >= 1) {
 ?>
<style> @media print { #printoff { display: none; } } </style>

<title><?php print $siteinfo->company_name ?></title>
<!--<body onLoad="window.print(); window.onfocus=function(){ window.location='tablet/sales.php'; }" topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0">-->
<body onLoad="window.print();" topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0">

<table width="300px" cellspacing="1" cellpadding="2" style="font-size: 14px; font-family: Arial, Helvetica, sans-serif">


<tr>
<td align="center" colspan="2"><font face="arial" size="4" color="#000000"><b>Docket <?php print $find_by_track_number->table_no; ?></b>
  <br>
  <b></b>
</font>
</td>
</tr>

<tr><td align="center" colspan="2" height="25px"><font face="arial">Tag No.: <b><?php print Mike::h($find_by_track_number->tracking_no) ?></b></font></td>
</tr>

<tr><td height="23px" style="border-bottom: 1px solid #333333" colspan="2"><div style="float: left; display: inline"><font face="arial"><b><?php print $complete_date; ?></b></font></div><div style="float: right; display: inline"><font face="arial"><b>ITEM LIST</b> (NGN)</font></div></td></tr>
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
<?php

 while ( $row = mysqli_fetch_assoc($result)):

   $product = Store::find_by_idnumb($row['product_id']);
   $category = Category::find_by_id($product->cat_id);

   if ($category->name != KITCHEN_CATEGORY): ?>
<tr>
<td style="line-height: 1.1em">
<font face="arial">
<?php print Mike::h($product->name) ?><br></font>
</td>
<td align="center" style="line-height: 1.1em">
<font face="arial">
<?php print Mike::h($row['qty_sold']) ?><br></font>
</td>
<td align="right" style="line-height: 1.1em">
<font face="arial">
<?php print NAIRA.number_format($product->selling_price,2) ?><br></font>
</td>
<td align="right" style="line-height: 1.1em">
<font face="arial">
<?php print NAIRA. number_format($row['total_amount'],2) ?><br></font>
</td>
</tr>

<?php endif;
endwhile; ?>

<tr><td height="30px" colspan="4" align="center"><font face="arial">Attendant:
  <b><?php print $username; ?></b></font></td></tr>

</table>


<br>

</body>

<?php

}else{

  $session->message("Docket Printed");
  Mike::redirect_to(Mike::url_for("/w/"));

}
