<?php

require_once '../../private/initialize.php';


$start = $_GET['date'];

$end = $_GET['date2'];

$user_id = $_GET['user_id'] ?? '';

?>

<style> @media print { #printoff { display: none; } } </style>

<title><?php print Kwed::h($siteinfo->company_name) ?></title>
<!--<body onLoad="window.print(); window.onfocus=function(){ window.location='tablet/sales.php'; }" topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0">-->
<body onLoad="window.print();" topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0">

<!--<p align="left" id="printoff"><a href="tablet/sales.php" style="text-decoration: none; color:#0099CC; font-size: 20px">&lsaquo; Back</a></p>-->

<table width="300px" cellspacing="1" cellpadding="2" style="font-size: 14px; font-family: Arial, Helvetica, sans-serif">
<tr>
<!--<td><img src="tools/logo.png" border="0" width="38px" height="40px"></td>-->
<td align="center" colspan="2"><div style="width: 40px; margin-bottom: 3px"><img src="<?php print Kwed::url_for("/images/login-logo.png")?>" border="0" width="100%"></div><font face="arial" size="4" color="#000000"><b><?php print Kwed::h($siteinfo->company_name) ?></b><br /><font size="2"><?php print Kwed::h($siteinfo->company_address) ?></font></font></td>
</tr>

<tr><td align="center" colspan="2" style="border-top: 1px solid #333333" height="25px"><font face="arial">End Of Day

<?php 

  if ($user_id == '') {
    //Do Nothing
  }else{

$find_user = Admin::find_by_id($user_id);

print " For ". Kwed::f($find_user->username);

}


?>
 </font></td>
</tr>

<tr><td align="center" colspan="2" height="25px"><font face="arial">

	<?php
print Kwed::h(date("D M j  Y", strtotime($start)) ." - ".date("D M j  Y", strtotime($end)));

?>
</font></td>
</tr>

<tr><td height="23px" style="border-bottom: 1px solid #333333" colspan="2"><div style="float: left; display: inline"><font face="arial"><b>2021-01-26 10:20 am</b></font></div><div style="float: right; display: inline"><font face="arial"><b>ITEM LIST</b> (NGN)</font></div></td></tr>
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
<b>AMOUNT</b>
</font>
</td>
</tr>
<tr>

<?php

  $sql  = " SELECT product_id, SUM(qty_sold) AS qty_sold, sum(total_amount) AS total FROM `transactions` ";

  $sql .= " WHERE (date_only BETWEEN '".$db->escape_string($start)."' AND '".$db->escape_string($end)."') ";

  if ($user_id == '') {
    //Do Nothing
  }else{

$sql .= "AND sold_by = '".Kwed::e($user_id)."' ";

}

  $sql .= " GROUP by product_id ORDER BY product_id ";

  // print $sql;

  // die();


      $result = mysqli_query($db, $sql);
      while($row = mysqli_fetch_assoc($result))
      {

      $product = Store::find_by_idnumb($row['product_id']);
 ?>
<tr>
<td style="line-height: 1.1em">
<font face="arial">
<?php print Kwed::h($product->name) ?><br></font>
</td>
<td align="center" style="line-height: 1.1em">
<font face="arial">
<?php print number_format($row['qty_sold']) ?><br></font>
</td>
<td align="right" style="line-height: 1.1em">
<font face="arial">
<?php print NAIRA. number_format($row['total'],2) ?><br></font>
</td>
</tr>

<?php } ?>

</tr>

<tr>
<td colspan="4" valign="top" style="border-top: 2px solid #333">

<table width="100%" cellpadding="1" cellspacing="0">
<tr>

<td valign="top">
<table width="100%" cellpadding="1" cellspacing="0" style="font-size: 13px">

<tr>
<td style="border-top: 0px dotted #333333" height="30px" align="right"><font face="arial">Total:</font></td>
<td style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333" height="30px" align="right"><font face="arial"><b>
            <?php


$sql_total = "SELECT SUM(total_amount) AS total_amount FROM receipt  ";

$sql_total .= " WHERE (date_only BETWEEN '".Kwed::e($start)."' AND '".Kwed::e($end)."') ";

  if ($user_id == '') {
    //Do Nothing
  }else{

$sql_total .= "AND user_id = '".Kwed::e($user_id)."' ";

}

$result = $db->query($sql_total);

$row = $result->fetch_assoc();

print NAIRA. Kwed::h(number_format($row['total_amount'],2));


 ?>
    </td>
</tr>
</table>
</td>
<td>&nbsp;</td>
<td valign="top" style="border-left: 1px solid #333">
<table width="100%" cellpadding="1" cellspacing="0" style="font-size: 13px">
<tr>
<td style="border-top: 0px dotted #333333" height="30px" align="right"><font face="arial">Cash:</font></td>
<td style="border-top: 0px dotted #333333" height="30px" align="right"><font face="arial"><?php


$sql_total = "SELECT SUM(amount) AS amount, SUM(change_remaining) AS change_remaining FROM cash  ";

$sql_total .= " WHERE (date_only BETWEEN '".Kwed::e($start)."' AND '".Kwed::e($end)."') ";

  if ($user_id == '') {
    //Do Nothing
  }else{

$sql_total .= "AND user_id = '".Kwed::e($user_id)."' ";

}

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

$cash_minus_change = $sql_total_row['amount'] - $sql_total_row['change_remaining'];
print NAIRA. number_format($cash_minus_change,2);


 ?></font></td>
</tr>

<tr>
<td style="border-top: 0px solid #333333" height="30px" align="right"><font face="arial">POS:</font></td>
<td style="border-top: 0px solid #333333" height="30px" align="right"><font face="arial">
<?php


$sql_total = "SELECT SUM(amount) AS amount FROM pos  ";

$sql_total .= " WHERE (date_only BETWEEN '".Kwed::e($start)."' AND '".Kwed::e($end)."') ";

  if ($user_id == '') {
    //Do Nothing
  }else{

$sql_total .= "AND user_id = '".Kwed::e($user_id)."' ";

}



$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA. number_format($sql_total_row['amount'],2);


 ?>

  </font></td>
</tr>
<tr>
<td height="30px" align="right"><font face="arial">Transfer:</font></td>
<td height="30px" align="right"><font face="arial"><?php


$sql_total = "SELECT SUM(amount) AS amount FROM transfer  ";

$sql_total .= " WHERE (date_only BETWEEN '".Kwed::e($start)."' AND '".Kwed::e($end)."') ";

  if ($user_id == '') {
    //Do Nothing
  }else{

$sql_total .= "AND user_id = '".Kwed::e($user_id)."' ";

}


$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA. number_format($sql_total_row['amount'],2);


 ?></font></td>
</tr>

<tr>
<td height="30px" align="right"><font face="arial">Complementary:</font></td>
<td height="30px" align="right"><font face="arial">

	<?php


  $sql_total = "SELECT SUM(amount) AS amount FROM complementary  ";

  $sql_total .= " WHERE (date_only BETWEEN '".Kwed::e($start)."' AND '".Kwed::e($end)."') ";

    if ($user_id == '') {
    //Do Nothing
  }else{

$sql_total .= "AND user_id = '".Kwed::e($user_id)."' ";

}


  $sql_total_result = $db->query($sql_total);

  $sql_total_row = $sql_total_result->fetch_assoc();

  $sql_total_result->free();

  print NAIRA. number_format($sql_total_row['amount'],2);

 ?>

</font></td>
</tr>

<tr>
<td height="30px" align="right"><font face="arial">Discount:</font></td>
<td height="30px" align="right"><font face="arial">
<?php



$sql_total = "SELECT SUM(amount) AS amount FROM discount  ";

$sql_total .= " WHERE (date_only BETWEEN '".Kwed::e($start)."' AND '".Kwed::e($end)."') ";

  if ($user_id == '') {
    //Do Nothing
  }else{

$sql_total .= "AND waiter_id = '".Kwed::e($user_id)."' ";

}


$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA. number_format($sql_total_row['amount'],2);



 ?>
    </font></td>
</tr>

<tr>
<td height="30px" align="right" style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333"><font face="arial">Debt:</font></td>
<td height="30px" align="right" style="border-top: 1px dotted #333333; border-bottom: 1px dotted #333333"><font face="arial"><b>

	<?php


  $sql_total = "SELECT SUM(amount - amount_paid) AS amount FROM debt  ";

  $sql_total .= " WHERE (date_only BETWEEN '".Kwed::e($start)."' AND '".Kwed::e($end)."') ";


  $sql_total .= "AND cleared =  0 ";

    if ($user_id == '') {
    //Do Nothing
  }else{

$sql_total .= "AND user_id = '".Kwed::e($user_id)."' ";

}

  $sql_total_result = $db->query($sql_total);

  $sql_total_row = $sql_total_result->fetch_assoc();

  $sql_total_result->free();

  print NAIRA. number_format($sql_total_row['amount'],2);


 ?>




  </b></font></td>
</tr>
</table>
</td>

</tr>
</table>

</td>
</tr>

<tr><td height="30px" colspan="4" align="center"><font face="arial">Printed BY: <b><?php print Kwed::h($logged_user->username) ?> </b></font></td></tr>
<tr><td colspan="4" height="50px" align="center" style="border-top: 2px solid #333333"><!--<font face="arial" size="1"><b>T & C:</b> Service paid for: No refund of money after payment.</font>--><div style="display: block; margin-top: 3px"><font face="arial"><b><i>Thank you for using Lexispos...</i></b></font></div></td></tr>
</table>
</body>
