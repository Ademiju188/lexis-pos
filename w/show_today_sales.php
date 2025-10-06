<?php  require_once '../private/initialize.php';  ?>


<?php

Mike::require_login();

Mike::is_waiter();

$args = $_GET;

$sql = "SELECT SUM(total_amount) AS total_amount FROM transactions  ";

$sql .= "WHERE sold_by =  '".Mike::e($logged_user->id)."' ";

$sql .= "AND date_only = '".Mike::e($date_only)."' ";

// print $sql;

// die();

$result = $db->query($sql);

$row = $result->fetch_assoc();

$totalSales = (float) $row['total_amount'];

print NAIRA. number_format($totalSales,2);
