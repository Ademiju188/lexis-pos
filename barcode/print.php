<?php require_once '../private/initialize.php';?>

<?php Mike::require_login();?>

<?php $check = $_GET['id_number'];?>

<?php $barcode = Store::find_by_idnumb($check);

if ($barcode->barcode_image == "") {

    $session->message("The selected product has no barcode image.");
    Mike::redirect_to(Mike::url_for("/barcode/"));

}

?>

<style>
@media print {
  #printoff {
    display: none;
  }
}
</style>

<title><?php print $company_name?></title>
<!--<body onLoad="window.print(); window.onfocus=function(){ window.location='tablet/sales.php'; }" topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0">-->

<body onLoad="window.print();" topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0">

  <!--<p align="left" id="printoff"><a href="tablet/sales.php" style="text-decoration: none; color:#0099CC; font-size: 20px">&lsaquo; Back</a></p>-->

  <table width="200px" cellspacing="1" cellpadding="2"
    style="font-size: 14px; font-family: Arial, Helvetica, sans-serif">

    <tr>
      <!--<td><img src="tools/logo.png" border="0" width="38px" height="40px"></td>-->
      <td colspan="2" align="center">
      <font size="2" face="arial" color="#000000"><b><?php print $barcode->name." ".$barcode->selling_price ?></b><br>
        <div>
          <img style="height: 60px; width:150px;" class="img-fluid"
            src="<?php print Mike::url_for("/assets/images/barcodes/" . $barcode->barcode_image)?>" alt="">
        </div>
        <font size="4" face="arial" color="#000000"><b><?php print $barcode->id_number ?></b><br>
      </td>
    </tr>

  </table>
</body>

