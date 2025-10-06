<?php include_once "connect.php"; ?>

<?php require_once '../../private/initialize.php';?>

<?php Kwed::require_login();?>

<?php Role::allow('sales_analysis');?>

<link rel="stylesheet" href="custom.css">

<?php if (Kwed::is_post_request()) {

    $args = $_POST;

    $start = $args['start'];

    $end = $args['end'];

    $user_id = $args['user'];

    $start_convert = date("F j, Y", strtotime($start));

    $end_convert = date("F j, Y", strtotime($end));

    $categorySql = "SELECT * FROM category ";

    $categoryResult = $db->query($categorySql);

    if ($categoryResult->num_rows < 1) {

        print "<h1 class='text-danger'>No Result Found</h1>";

        die();
    }

    $i = 1;

    ?>

<h3 style="caption-side: top;" class="text-danger text-center mb-5">General Report for
  <?php print Kwed::h($start_convert . " TO " . $end_convert)?></h3>


<div class="table-responsive mb-4">


<table id="html5-extension" class="table-striped table-bordered table-hover" style="width: 100%;">
                                <tr>
                                    <th style="text-align: left;">#</th>
                                    <th style="text-align: left;">DESCRIPTION</th>
                                    <th style="text-align: right;">CLUB</th>
                                    <th style="text-align: right;">LOUNGE</th>
                                    <th style="text-align: right;">VIP-RESTAURANT</th>
                                    <th style="text-align: right;">RESTAURANT</th>
                                    <th style="text-align: right;">POOLBAR</th>
                                    <th style="text-align: right;">GENERAL REPORT</th>
                                </tr>
                                <tr>
                                    <td style="text-align: left;">1</td>
                                    <td style="text-align: left;">CASH</td>
                                    <td style="text-align: right;">                          
            
<?php

$sql_total = "SELECT SUM(amount) AS amount, SUM(change_remaining) AS change_remaining FROM `club` . `cash` ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

$cash_minus_change = $sql_total_row['amount'] - $sql_total_row['change_remaining'];

print NAIRA . number_format($cash_minus_change, 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_total = "SELECT SUM(amount) AS amount, SUM(change_remaining) AS change_remaining FROM `lounge` . `cash` ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

$cash_minus_change = $sql_total_row['amount'] - $sql_total_row['change_remaining'];

print NAIRA . number_format($cash_minus_change, 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_total = "SELECT SUM(amount) AS amount, SUM(change_remaining) AS change_remaining FROM `vip-restaurant` . `cash` ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

$cash_minus_change = $sql_total_row['amount'] - $sql_total_row['change_remaining'];

print NAIRA . number_format($cash_minus_change, 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_total = "SELECT SUM(amount) AS amount, SUM(change_remaining) AS change_remaining FROM `restaurant` . `cash` ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

$cash_minus_change = $sql_total_row['amount'] - $sql_total_row['change_remaining'];

print NAIRA . number_format($cash_minus_change, 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_total = "SELECT SUM(amount) AS amount, SUM(change_remaining) AS change_remaining FROM `poolbar` . `cash` ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

$cash_minus_change = $sql_total_row['amount'] - $sql_total_row['change_remaining'];

print NAIRA . number_format($cash_minus_change, 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_totalA = "SELECT SUM(amount) AS amount, SUM(change_remaining) AS change_remaining FROM `club` . `cash`  ";
$sql_totalB = "SELECT SUM(amount) AS amount, SUM(change_remaining) AS change_remaining FROM `lounge` . `cash`  ";
$sql_totalC = "SELECT SUM(amount) AS amount, SUM(change_remaining) AS change_remaining FROM `vip-restaurant` . `cash`  ";
$sql_totalD = "SELECT SUM(amount) AS amount, SUM(change_remaining) AS change_remaining FROM `restaurant` . `cash`  ";
$sql_totalE = "SELECT SUM(amount) AS amount, SUM(change_remaining) AS change_remaining FROM `poolbar` . `cash`  ";

$sql_totalA .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalB .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalC .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalD .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalE .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_resultA = $db->query($sql_totalA);
$sql_total_resultB = $db->query($sql_totalB);
$sql_total_resultC = $db->query($sql_totalC);
$sql_total_resultD = $db->query($sql_totalD);
$sql_total_resultE = $db->query($sql_totalE);

$sql_total_rowA = $sql_total_resultA->fetch_assoc();
$sql_total_rowB = $sql_total_resultB->fetch_assoc();
$sql_total_rowC = $sql_total_resultC->fetch_assoc();
$sql_total_rowD = $sql_total_resultD->fetch_assoc();
$sql_total_rowE = $sql_total_resultE->fetch_assoc();

$sql_total_resultA->free();
$sql_total_resultB->free();
$sql_total_resultC->free();
$sql_total_resultD->free();
$sql_total_resultE->free();

$cash_minus_changeA = $sql_total_rowA['amount'] - $sql_total_rowA['change_remaining'];
$cash_minus_changeB = $sql_total_rowB['amount'] - $sql_total_rowB['change_remaining'];
$cash_minus_changeC = $sql_total_rowC['amount'] - $sql_total_rowC['change_remaining'];
$cash_minus_changeD = $sql_total_rowD['amount'] - $sql_total_rowD['change_remaining'];
$cash_minus_changeE = $sql_total_rowE['amount'] - $sql_total_rowE['change_remaining'];

$sql_total_row_sum = (int)$cash_minus_changeA + (int)$cash_minus_changeB + (int)$cash_minus_changeC + (int)$cash_minus_changeD + (int)$cash_minus_changeE ;

print NAIRA . number_format($sql_total_row_sum, 2);

?>
                                    </td>
                                </tr>
                                <tr>
                                <td style="text-align: left;">2</td>
                                    <td style="text-align: left;">POS</td>
                                    <td style="text-align: right;">         
              
<?php

$sql_total = "SELECT SUM(amount) AS amount FROM `club` . `pos` ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">

<?php

$sql_total = "SELECT SUM(amount) AS amount FROM `lounge` . `pos`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">

<?php

$sql_total = "SELECT SUM(amount) AS amount FROM `vip-restaurant` . `pos`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">

<?php

$sql_total = "SELECT SUM(amount) AS amount FROM `restaurant` . `pos`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">

<?php

$sql_total = "SELECT SUM(amount) AS amount FROM `poolbar` . `pos`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_totalA = "SELECT SUM(amount) AS amount FROM `club` . `pos`  ";
$sql_totalB = "SELECT SUM(amount) AS amount FROM `lounge` . `pos`  ";
$sql_totalC = "SELECT SUM(amount) AS amount FROM `vip-restaurant` . `pos`  ";
$sql_totalD = "SELECT SUM(amount) AS amount FROM `restaurant` . `pos`  ";
$sql_totalE = "SELECT SUM(amount) AS amount FROM `poolbar` . `pos`  ";

$sql_totalA .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalB .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalC .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalD .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalE .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_resultA = $db->query($sql_totalA);
$sql_total_resultB = $db->query($sql_totalB);
$sql_total_resultC = $db->query($sql_totalC);
$sql_total_resultD = $db->query($sql_totalD);
$sql_total_resultE = $db->query($sql_totalE);

$sql_total_rowA = implode($sql_total_resultA->fetch_assoc());
$sql_total_rowB = implode($sql_total_resultB->fetch_assoc());
$sql_total_rowC = implode($sql_total_resultC->fetch_assoc());
$sql_total_rowD = implode($sql_total_resultD->fetch_assoc());
$sql_total_rowE = implode($sql_total_resultE->fetch_assoc());

$sql_total_resultA->free();
$sql_total_resultB->free();
$sql_total_resultC->free();
$sql_total_resultD->free();
$sql_total_resultE->free();

$sql_total_row_sum = (int)$sql_total_rowA + (int)$sql_total_rowB + (int)$sql_total_rowC + (int)$sql_total_rowD + (int)$sql_total_rowE;

print NAIRA . number_format($sql_total_row_sum, 2);

?>
                                <tr>
                                    <td style="text-align: left;">3</td>
                                    <td style="text-align: left;">TRANSFER</td>
                                    <td style="text-align: right;">                          

<?php

$sql_total = "SELECT SUM(amount) AS amount FROM `club` . `transfer`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_total = "SELECT SUM(amount) AS amount FROM `lounge` . `transfer`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_total = "SELECT SUM(amount) AS amount FROM `vip-restaurant` . `transfer`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_total = "SELECT SUM(amount) AS amount FROM `restaurant` . `transfer`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_total = "SELECT SUM(amount) AS amount FROM `poolbar` . `transfer`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_totalA = "SELECT SUM(amount) AS amount FROM `club` . `transfer`  ";
$sql_totalB = "SELECT SUM(amount) AS amount FROM `lounge` . `transfer`  ";
$sql_totalC = "SELECT SUM(amount) AS amount FROM `vip-restaurant` . `transfer`  ";
$sql_totalD = "SELECT SUM(amount) AS amount FROM `restaurant` . `transfer`  ";
$sql_totalE = "SELECT SUM(amount) AS amount FROM `poolbar` . `transfer`  ";

$sql_totalA .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalB .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalC .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalD .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalE .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_resultA = $db->query($sql_totalA);
$sql_total_resultB = $db->query($sql_totalB);
$sql_total_resultC = $db->query($sql_totalC);
$sql_total_resultD = $db->query($sql_totalD);
$sql_total_resultE = $db->query($sql_totalE);

$sql_total_rowA = implode($sql_total_resultA->fetch_assoc());
$sql_total_rowB = implode($sql_total_resultB->fetch_assoc());
$sql_total_rowC = implode($sql_total_resultC->fetch_assoc());
$sql_total_rowD = implode($sql_total_resultD->fetch_assoc());
$sql_total_rowE = implode($sql_total_resultE->fetch_assoc());

$sql_total_resultA->free();
$sql_total_resultB->free();
$sql_total_resultC->free();
$sql_total_resultD->free();
$sql_total_resultE->free();

$sql_total_row_sum = (int)$sql_total_rowA + (int)$sql_total_rowB + (int)$sql_total_rowC + (int)$sql_total_rowD + (int)$sql_total_rowE;

print NAIRA . number_format($sql_total_row_sum, 2);

?>
                                    </td>
                                </tr>
                                
                                <tr>
                                <tr>
                                    <td style="text-align: left;">4</td>
                                    <td style="text-align: left;">PROFIT</td>
                                    <td style="text-align: right;">                          
<?php

$sql_total = "SELECT SUM(profit) AS amount FROM `club` . `transactions`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_total = "SELECT SUM(profit) AS amount FROM `lounge` . `transactions`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_total = "SELECT SUM(profit) AS amount FROM `vip-restaurant` . `transactions`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_total = "SELECT SUM(profit) AS amount FROM `restaurant` . `transactions`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_total = "SELECT SUM(profit) AS amount FROM `poolbar` . `transactions`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_totalA = "SELECT SUM(profit) AS amount FROM `club` . `transactions`  ";
$sql_totalB = "SELECT SUM(profit) AS amount FROM `lounge` . `transactions`  ";
$sql_totalC = "SELECT SUM(profit) AS amount FROM `vip-restaurant` . `transactions`  ";
$sql_totalD = "SELECT SUM(profit) AS amount FROM `restaurant` . `transactions`  ";
$sql_totalE = "SELECT SUM(profit) AS amount FROM `poolbar` . `transactions`  ";

$sql_totalA .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalB .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalC .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalD .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalE .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_resultA = $db->query($sql_totalA);
$sql_total_resultB = $db->query($sql_totalB);
$sql_total_resultC = $db->query($sql_totalC);
$sql_total_resultD = $db->query($sql_totalD);
$sql_total_resultE = $db->query($sql_totalE);

$sql_total_rowA = implode($sql_total_resultA->fetch_assoc());
$sql_total_rowB = implode($sql_total_resultB->fetch_assoc());
$sql_total_rowC = implode($sql_total_resultC->fetch_assoc());
$sql_total_rowD = implode($sql_total_resultD->fetch_assoc());
$sql_total_rowE = implode($sql_total_resultE->fetch_assoc());

$sql_total_resultA->free();
$sql_total_resultB->free();
$sql_total_resultC->free();
$sql_total_resultD->free();
$sql_total_resultE->free();

$sql_total_row_sum = (int)$sql_total_rowA + (int)$sql_total_rowB + (int)$sql_total_rowC + (int)$sql_total_rowD + (int)$sql_total_rowE;

print NAIRA . number_format($sql_total_row_sum, 2);

?>
                                    </td>
                                </tr>
                                
                                <tr>
                                    <td style="text-align: left;">5</td>
                                    <td style="text-align: left;">DISCOUNT</td>
                                    <td style="text-align: right;">                          
<?php

$sql_total = "SELECT SUM(amount) AS amount FROM `club` . `discount`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_total = "SELECT SUM(amount) AS amount FROM `lounge` . `discount`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_total = "SELECT SUM(amount) AS amount FROM `vip-restaurant` . `discount`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_total = "SELECT SUM(amount) AS amount FROM `restaurant` . `discount`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_total = "SELECT SUM(amount) AS amount FROM `poolbar` . `discount`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_totalA = "SELECT SUM(amount) AS amount FROM `club` . `discount`  ";
$sql_totalB = "SELECT SUM(amount) AS amount FROM `lounge` . `discount`  ";
$sql_totalC = "SELECT SUM(amount) AS amount FROM `vip-restaurant` . `discount`  ";
$sql_totalD = "SELECT SUM(amount) AS amount FROM `restaurant` . `discount`  ";
$sql_totalE = "SELECT SUM(amount) AS amount FROM `poolbar` . `discount`  ";

$sql_totalA .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalB .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalC .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalD .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalE .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_resultA = $db->query($sql_totalA);
$sql_total_resultB = $db->query($sql_totalB);
$sql_total_resultC = $db->query($sql_totalC);
$sql_total_resultD = $db->query($sql_totalD);
$sql_total_resultE = $db->query($sql_totalE);

$sql_total_rowA = implode($sql_total_resultA->fetch_assoc());
$sql_total_rowB = implode($sql_total_resultB->fetch_assoc());
$sql_total_rowC = implode($sql_total_resultC->fetch_assoc());
$sql_total_rowD = implode($sql_total_resultD->fetch_assoc());
$sql_total_rowE = implode($sql_total_resultE->fetch_assoc());

$sql_total_resultA->free();
$sql_total_resultB->free();
$sql_total_resultC->free();
$sql_total_resultD->free();
$sql_total_resultE->free();

$sql_total_row_sum = (int)$sql_total_rowA + (int)$sql_total_rowB + (int)$sql_total_rowC + (int)$sql_total_rowD + (int)$sql_total_rowE;

print NAIRA . number_format($sql_total_row_sum, 2);

?>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="text-align: left;">6</td>
                                    <td style="text-align: left;">COMPLEMENTARY</td>
                                    <td style="text-align: right;">                          
<?php

$sql_total = "SELECT SUM(amount) AS amount FROM `club` . `complementary`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_total = "SELECT SUM(amount) AS amount FROM `lounge` . `complementary`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_total = "SELECT SUM(amount) AS amount FROM `vip-restaurant` . `complementary`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_total = "SELECT SUM(amount) AS amount FROM `restaurant` . `complementary`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_total = "SELECT SUM(amount) AS amount FROM `poolbar` . `complementary`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_totalA = "SELECT SUM(amount) AS amount FROM `club` . `complementary`  ";
$sql_totalB = "SELECT SUM(amount) AS amount FROM `lounge` . `complementary`  ";
$sql_totalC = "SELECT SUM(amount) AS amount FROM `vip-restaurant` . `complementary`  ";
$sql_totalD = "SELECT SUM(amount) AS amount FROM `restaurant` . `complementary`  ";
$sql_totalE = "SELECT SUM(amount) AS amount FROM `poolbar` . `complementary`  ";

$sql_totalA .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalB .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalC .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalD .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalE .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_resultA = $db->query($sql_totalA);
$sql_total_resultB = $db->query($sql_totalB);
$sql_total_resultC = $db->query($sql_totalC);
$sql_total_resultD = $db->query($sql_totalD);
$sql_total_resultE = $db->query($sql_totalE);

$sql_total_rowA = implode($sql_total_resultA->fetch_assoc());
$sql_total_rowB = implode($sql_total_resultB->fetch_assoc());
$sql_total_rowC = implode($sql_total_resultC->fetch_assoc());
$sql_total_rowD = implode($sql_total_resultD->fetch_assoc());
$sql_total_rowE = implode($sql_total_resultE->fetch_assoc());

$sql_total_resultA->free();
$sql_total_resultB->free();
$sql_total_resultC->free();
$sql_total_resultD->free();
$sql_total_resultE->free();

$sql_total_row_sum = (int)$sql_total_rowA + (int)$sql_total_rowB + (int)$sql_total_rowC + (int)$sql_total_rowD + (int)$sql_total_rowE;

print NAIRA . number_format($sql_total_row_sum, 2);

?>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="text-align: left;">7</td>
                                    <td style="text-align: left;">DEBT</td>
                                    <td style="text-align: right;">                          
<?php

$sql_total = "SELECT SUM(amount) AS amount FROM `club` . `debt`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_total = "SELECT SUM(amount) AS amount FROM `lounge` . `debt`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_total = "SELECT SUM(amount) AS amount FROM `vip-restaurant` . `debt`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_total = "SELECT SUM(amount) AS amount FROM `restaurant` . `debt`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_total = "SELECT SUM(amount) AS amount FROM `poolbar` . `debt`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_totalA = "SELECT SUM(amount) AS amount FROM `club` . `debt`  ";
$sql_totalB = "SELECT SUM(amount) AS amount FROM `lounge` . `debt`  ";
$sql_totalC = "SELECT SUM(amount) AS amount FROM `vip-restaurant` . `debt`  ";
$sql_totalD = "SELECT SUM(amount) AS amount FROM `restaurant` . `debt`  ";
$sql_totalE = "SELECT SUM(amount) AS amount FROM `poolbar` . `debt`  ";

$sql_totalA .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalB .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalC .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalD .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalE .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_resultA = $db->query($sql_totalA);
$sql_total_resultB = $db->query($sql_totalB);
$sql_total_resultC = $db->query($sql_totalC);
$sql_total_resultD = $db->query($sql_totalD);
$sql_total_resultE = $db->query($sql_totalE);

$sql_total_rowA = implode($sql_total_resultA->fetch_assoc());
$sql_total_rowB = implode($sql_total_resultB->fetch_assoc());
$sql_total_rowC = implode($sql_total_resultC->fetch_assoc());
$sql_total_rowD = implode($sql_total_resultD->fetch_assoc());
$sql_total_rowE = implode($sql_total_resultE->fetch_assoc());

$sql_total_resultA->free();
$sql_total_resultB->free();
$sql_total_resultC->free();
$sql_total_resultD->free();
$sql_total_resultE->free();

$sql_total_row_sum = (int)$sql_total_rowA + (int)$sql_total_rowB + (int)$sql_total_rowC + (int)$sql_total_rowD + (int)$sql_total_rowE;

print NAIRA . number_format($sql_total_row_sum, 2);

?>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="text-align: left;">8</td>
                                    <td style="text-align: right;" class="text-danger fw-bold"><strong>TOTAL AMOUNT</strong></td>
                                    <td style="text-align: right;">                          
<?php

$sql_total = "SELECT SUM(total_amount) AS total_amount FROM `club` . `receipt`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['total_amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_total = "SELECT SUM(total_amount) AS total_amount FROM `lounge` . `receipt`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['total_amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_total = "SELECT SUM(total_amount) AS total_amount FROM `vip-restaurant` . `receipt`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['total_amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_total = "SELECT SUM(total_amount) AS total_amount FROM `restaurant` . `receipt`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['total_amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_total = "SELECT SUM(total_amount) AS total_amount FROM `poolbar` . `receipt`  ";

$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA . number_format($sql_total_row['total_amount'], 2);

?>
                                    </td>
                                    <td style="text-align: right;">
<?php

$sql_totalA = "SELECT SUM(total_amount) AS total_amount FROM `club` . `receipt`  ";
$sql_totalB = "SELECT SUM(total_amount) AS total_amount FROM `lounge` . `receipt`  ";
$sql_totalC = "SELECT SUM(total_amount) AS total_amount FROM `vip-restaurant` . `receipt`  ";
$sql_totalD = "SELECT SUM(total_amount) AS total_amount FROM `restaurant` . `receipt`  ";
$sql_totalE = "SELECT SUM(total_amount) AS total_amount FROM `poolbar` . `receipt`  ";

$sql_totalA .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalB .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalC .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalD .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalE .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_resultA = $db->query($sql_totalA);
$sql_total_resultB = $db->query($sql_totalB);
$sql_total_resultC = $db->query($sql_totalC);
$sql_total_resultD = $db->query($sql_totalD);
$sql_total_resultE = $db->query($sql_totalE);

$sql_total_rowA = implode($sql_total_resultA->fetch_assoc());
$sql_total_rowB = implode($sql_total_resultB->fetch_assoc());
$sql_total_rowC = implode($sql_total_resultC->fetch_assoc());
$sql_total_rowD = implode($sql_total_resultD->fetch_assoc());
$sql_total_rowE = implode($sql_total_resultE->fetch_assoc());

$sql_total_resultA->free();
$sql_total_resultB->free();
$sql_total_resultC->free();
$sql_total_resultD->free();
$sql_total_resultE->free();

$sql_total_row_sum = (int)$sql_total_rowA + (int)$sql_total_rowB + (int)$sql_total_rowC + (int)$sql_total_rowD + (int)$sql_total_rowE;

print NAIRA . number_format($sql_total_row_sum, 2);

?>
                                    </td>
                                </tr>

                                <tr>
        <th colspan="8" style="text-align: right;">
          <h3 class="text-danger"><?php 

$sql_totalA = "SELECT SUM(total_amount) AS total_amount FROM `club` . `receipt`  ";
$sql_totalB = "SELECT SUM(total_amount) AS total_amount FROM `lounge` . `receipt`  ";
$sql_totalC = "SELECT SUM(total_amount) AS total_amount FROM `vip-restaurant` . `receipt`  ";
$sql_totalD = "SELECT SUM(total_amount) AS total_amount FROM `restaurant` . `receipt`  ";
$sql_totalE = "SELECT SUM(total_amount) AS total_amount FROM `poolbar` . `receipt`  ";

$sql_totalA .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalB .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalC .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalD .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
$sql_totalE .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

$sql_total_resultA = $db->query($sql_totalA);
$sql_total_resultB = $db->query($sql_totalB);
$sql_total_resultC = $db->query($sql_totalC);
$sql_total_resultD = $db->query($sql_totalD);
$sql_total_resultE = $db->query($sql_totalE);

$sql_total_rowA = implode($sql_total_resultA->fetch_assoc());
$sql_total_rowB = implode($sql_total_resultB->fetch_assoc());
$sql_total_rowC = implode($sql_total_resultC->fetch_assoc());
$sql_total_rowD = implode($sql_total_resultD->fetch_assoc());
$sql_total_rowE = implode($sql_total_resultE->fetch_assoc());

$sql_total_resultA->free();
$sql_total_resultB->free();
$sql_total_resultC->free();
$sql_total_resultD->free();
$sql_total_resultE->free();

$sql_total_row_sum = (int)$sql_total_rowA + (int)$sql_total_rowB + (int)$sql_total_rowC + (int)$sql_total_rowD + (int)$sql_total_rowE;

print NAIRA . number_format($sql_total_row_sum, 2);

            ?></h3>
        </th>
                                </tr>
                            </table>

<?php }?>


<?php require_once SHARED_PATH . '/table_footer.php';?>
