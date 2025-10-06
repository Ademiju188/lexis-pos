<?php

 require '../private/initialize.php';


 $tracking_no = $_GET['tracking_no'];?>


<span class="tracking_no" id="<?php print $tracking_no ?>"></span>


<h1 class="fdbk"></h1>

<?php


$find_by_track_number =  TempTransaction::find_by_track_number($tracking_no);

 if (!$find_by_track_number) {
  Mike::redirect_to(Mike::url_for("/"));
 }

 $sql = "SELECT * FROM temp_transactions ";
 $sql .= "WHERE tracking_no = '".mysqli_real_escape_string($db,$find_by_track_number->tracking_no)."' ";

 $sql .= "AND sent = 0 ";

 $sql .= "AND category  <> '".KITCHEN_CATEGORY."' ";

//  print $sql;

//  die();

 $result = mysqli_query($db,$sql);

if ($result->num_rows >= 1) { ?>




<style> @media print { #printoff { display: none; } } </style>

<title><?php print $siteinfo->company_name ?></title>
<!--<body onLoad="window.print(); window.onfocus=function(){ window.location='tablet/sales.php'; }" topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0">-->
<body onLoad="window.print();" topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0">


<table width="300px" cellspacing="1" cellpadding="2" style="font-size: 14px; font-family: Arial, Helvetica, sans-serif">

<td colspan="2" align="center"><div>
<img style="height: 90px; width:90px;" class="img-fluid" src="<?php print Mike::url_for("/images/logos/".$siteinfo->logo) ?>" alt="">
</div><font size="4" face="arial" color="#000000"><b><?php print $company_name ?></b><br><font size="2">
  <?php print $siteinfo->company_address ?></font></font></td>



<tr>
<td align="center" colspan="2"><font face="arial" size="4" color="#000000"><b>Docket <?php print $find_by_track_number->table_no; ?>  <?= $siteinfo->department_name ?></b>
  <br>
  <b></b>
</font>
</td>
</tr>

<tr><td align="center" colspan="2" height="25px"><font face="arial">
  Table NO.: <b><?php print Mike::h($find_by_track_number->table_no) ?></b>
  <br>    
Tag No.: <b><?php print Mike::h($find_by_track_number->tracking_no) ?></b></font></td>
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
<!-- <td align="right">
<font face="arial">
<b>PRICE</b>
</font>
</td>
<td align="right">
<font face="arial">
<b>AMOUNT</b>
</font>
</td> -->
</tr>
<?php

 while ( $row = mysqli_fetch_assoc($result)):

   $product = Store::find_by_idnumb($row['product_id']);  
   ?>
<tr>
<td style="line-height: 1.1em">
<font face="arial">
<?php print Mike::h($product->name) ?><br></font>
</td>
<td align="center" style="line-height: 1.1em">
<font face="arial">
<?php print Mike::h($row['qty_sold']) ?><br></font>
</td>
<!-- <td align="right" style="line-height: 1.1em">
<font face="arial">
<?php // print NAIRA.number_format($product->selling_price,2) ?><br></font>
</td>
<td align="right" style="line-height: 1.1em">
<font face="arial">
<?php // print NAIRA. number_format($row['total_amount'],2) ?><br></font>
</td> -->
</tr>

<?php endwhile; ?>

<tr><td height="30px" colspan="4" align="center"><font face="arial">Attendant:
  <b><?php print $username; ?></b></font></td></tr>

</table>


<br>

</body>

<?php

}


?>


<br><br>

<?php
 $sql = "SELECT * FROM temp_transactions ";
 $sql .= "WHERE tracking_no = '".mysqli_real_escape_string($db,$find_by_track_number->tracking_no)."' ";

 $sql .= "AND sent = 0 ";

 $sql .= "AND category  = '".KITCHEN_CATEGORY."' ";

//  print $sql;

 $result = mysqli_query($db,$sql);


if ($result->num_rows >= 1) { ?>
<style> @media print { #printoff { display: none; } } </style>

<title><?php print $siteinfo->company_name ?></title>
<!--<body onLoad="window.print(); window.onfocus=function(){ window.location='tablet/sales.php'; }" topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0">-->
<body onLoad="window.print();" topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0">
<span class="tracking_no" id="<?php print $tracking_no ?>"></span>

<table width="300px" cellspacing="1" cellpadding="2" style="font-size: 14px; font-family: Arial, Helvetica, sans-serif">
<tr>
<td align="center" colspan="2"><font face="arial" size="4" color="#000000"><b>Docket  <?php print $find_by_track_number->table_no; ?> (Kitchen)</b>
  <br>
  <b></b>
</font>
</td>
</tr>

<tr>
  <td align="center" colspan="2" height="25px"><font face="arial">
  Table NO.: <b><?php print Mike::h($find_by_track_number->table_no) ?></b>
  <br>  
  Tag No.: <b><?php print Mike::h($find_by_track_number->tracking_no) ?></b></font></td>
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
<!-- <td align="right">
<font face="arial">
<b>PRICE</b>
</font>
</td>
<td align="right">
<font face="arial">
<b>AMOUNT</b>
</font>
</td> -->
</tr>
<?php

 while ( $row = mysqli_fetch_assoc($result)):

   $product = Store::find_by_idnumb($row['product_id']);   ?>
<tr>
<td style="line-height: 1.1em">
<font face="arial">
<?php print Mike::h($product->name) ?><br></font>
</td>
<td align="center" style="line-height: 1.1em">
<font face="arial">
<?php print Mike::h($row['qty_sold']) ?><br></font>
</td>
<!-- <td align="right" style="line-height: 1.1em">
<font face="arial">
<?php // print NAIRA.number_format($product->selling_price,2) ?><br></font>
</td>
<td align="right" style="line-height: 1.1em">
<font face="arial">
<?php // print NAIRA. number_format($row['total_amount'],2) ?><br></font>
</td> -->
</tr>

<?php endwhile; ?>

<tr><td height="30px" colspan="4" align="center"><font face="arial">Attendant:
  <b><?php print $username; ?></b></font></td></tr>

</table>


</body>


<?php


}?>


<script src="<?php print Mike::url_for("/assets/js/jquery.min.js")?>"></script>


<script>

  
  $(document).ready(function() { 
    
    let tracking_no = $(".tracking_no").attr('id') ;

    // alert(tracking_no);

    // return;

  $.post({
    url: "<?php print Mike::url_for("/w/update_docket.php") ?>",

    data:{tracking_no:tracking_no},    

    success:function(data) {
      $(".fdbk").html(data)
    }
  })


});  


</script>



