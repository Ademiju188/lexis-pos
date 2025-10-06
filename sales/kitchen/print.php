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
<td align="center" colspan="2"><div style="width: 40px; margin-bottom: 3px"><img src="<?php print Kwed::url_for("/images/logos/".$siteinfo->logo)?>" border="0" width="100%"></div><font face="arial" size="4" color="#000000"><b><?php print Kwed::h($siteinfo->company_name) ?> <?php print Kwed::h($siteinfo->department_name) ?></b></b><br /><font size="2"><?php print Kwed::h($siteinfo->company_address) ?></font></font></td>
</tr>

<tr><td align="center" colspan="2" style="border-top: 1px solid #333333" height="25px"><font face="arial">End Of day for kitchen

 </font></td>
</tr>

<tr><td align="center" colspan="2" height="25px"><font face="arial">

	<?php
print Kwed::h(date("D M j  Y", strtotime($start)) ." - ".date("D M j  Y", strtotime($end)));

?>
</font></td>
</tr>

<tr><td height="23px" style="border-bottom: 1px solid #333333" colspan="2"></td></tr>
</table>
<table width="300px" cellspacing="0" cellpadding="2" style="font-size: 14px; font-family: Arial, Helvetica, sans-serif">
<tr>
<td height="20px">
<font face="arial">
<b>CATEGORY</b>
</font>
</td>
<td align="center">
<font face="arial">
<b>ITEM</b>
</font>
</td>
<td align="right">
<font face="arial">
<b>QTY</b>
</font>
</td>
</tr>

<?php

	$sql = "SELECT product_id, SUM(qty_sold) AS qty_sold  ";

	$sql .= "FROM transactions ";

	$sql .= " WHERE (date_only BETWEEN '".Kwed::e($start)."' AND '".Kwed::e($end)."') ";

	$sql .= "GROUP BY product_id ";

	// print $sql;

	$result =$db->query($sql);

	if ($result->num_rows < 1) {
		
		print "<h1 class='text-danger'>No Result Found</h1>";

		die();
	}



		    $i = 1;

		 while ($row = $result->fetch_assoc()):

		 $product = Store::find_by_idnumb($row['product_id']);

		 $category = Category::find_by_id($product->cat_id);

		 $sub_category = SubCategory::find_by_id($product->subcat_id);

		if ($category->name != KITCHEN_CATEGORY) {continue;}

		if (( $sub_category->name == "WHISKEY")  || ($sub_category->name == "Hennessy VS small") || ($sub_category->name == "COCKTAIL") || ($sub_category->name == "SPIRIT") || ($sub_category->name == "WINE") || ($sub_category->name == "FOODS") && ($logged_user->rank == "Bar Man" ) ) {

			// print "Bar Man";
			// continue;
		}elseif (($sub_category->name == "BEER") ||( $sub_category->name == "SOFT")  || ($sub_category->name == "Champagne") || ($sub_category->name == "FOODS") || ($sub_category->name == "MISCELLANEOUS") || ($sub_category->name == "andre brut") && ($logged_user->rank == "Cocktail Bar" )  ) {
			
			// print "Cocktail Bar Man";

			// continue;
		}else{
			//Do Nothing
		}

		// print $logged_user->rank;
		  ?>

<tr>
<td style="line-height: 1.1em">
<font face="arial">
<?php print Kwed::f($category->name) ?><br></font>
</td>
<td align="center" style="line-height: 1.1em">
<font face="arial">
<?php print Kwed::f($product->name) ?><br></font>
</td>
<td align="right" style="line-height: 1.1em">
<font face="arial">
<?php print Kwed::f($row['qty_sold']) ?><br></font>
</td>
</tr>

<?php endwhile; ?>





<tr><td height="30px" colspan="4" align="center"><font face="arial">Printed BY: <b><?php $logged_user->username ?> </b></font></td></tr>
<tr><td colspan="4" height="50px" align="center" style="border-top: 2px solid #333333"><!--<font face="arial" size="1"><b>T & C:</b> Service paid for: No refund of money after payment.</font>--><div style="display: block; margin-top: 3px"><font face="arial"><b><i>Thank you for using Lexispos...</i></b></font></div></td></tr>
</table>
</body>
