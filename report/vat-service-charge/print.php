<?php

require_once '../../private/initialize.php';

$start = $_GET['date'];

$end = $_GET['date2'];

$user_id = $_GET['user_id'] ?? '';

$vatServiceCharges = VATServiceCharge::get($startDate, $endDate, $user_id);
$totalSum = ['total_vat' => 0, 'total_service_charge' => 0];
$i = 0;

?>

<style>
  @media print {
    #printoff {
      display: none;
    }
  }
</style>

<title><?php print Mike::h($siteinfo->company_name) ?></title>

<body  topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0" 
onLoada="window.print();"
>

<table width="300px" cellspacing="1" cellpadding="2"
    style="font-size: 14px; font-family: Arial, Helvetica, sans-serif">
    <tr>
      <!--<td><img src="tools/logo.png" border="0" width="38px" height="40px"></td>-->
      <td align="center" colspan="2">
        <div style="width: 40px; margin-bottom: 3px"><img src="<?php print Mike::url_for("/images/login-logo.png") ?>"
            border="0" width="100%"></div>
        <font face="arial" size="4" color="#000000"><b><?php print Mike::h($siteinfo->company_name) ?></b><br />
          <font size="2"><?php print Mike::h($siteinfo->company_address) ?></font>
        </font>
      </td>
    </tr>

    <tr>
      <td align="center" colspan="2" style="border-top: 1px solid #333333" height="25px">
        <font face="arial">
            End Of Day <?php echo $user_id ?  "For <b>" . Admin::find_by_id($user_id)->username . '</b>' : ''; ?>
        </font>
      </td>
    </tr>
    <tr>
      <td align="center" colspan="2" height="25px">
        <font face="arial">
          <?php
            print Mike::h(date("D M j  Y", strtotime($start)) . " - " . date("D M j  Y", strtotime($end)));
          ?>
        </font>
      </td>
    </tr>
    <tr>
      <td height="23px" style="border-bottom: 1px solid #333333" colspan="2"></td>
    </tr>
  </table>


</body>