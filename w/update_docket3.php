<?php 

require '../private/initialize.php';

$tracking_no = $_POST['tracking_no'];


$sql_p = "SELECT * FROM temp_transactions ";

$sql_p .= "WHERE tracking_no = '".Mike::e($tracking_no)."' ";

$sql_p .= "AND sent =  0 ";

// print $sql_p;

$result_p = $db->query($sql_p);

// $arr = [];

while ($row_p = mysqli_fetch_assoc($result_p)) {
    $sql = "SELECT * FROM ".SELLING_POINT2." WHERE id_number = '".Mike::e($row_p['product_id'])."' ";
    $result_b = mysqli_query($db,$sql);
    $row_b = mysqli_fetch_assoc($result_b);
    // while ($row_b = mysqli_fetch_assoc($result_b)) {
      $sql = "UPDATE ".SELLING_POINT2." SET stock_in = ";
      $sql .= "stock_in - '".Mike::e($row_p['qty_sold'])."' ";
      $sql .= "WHERE id_number = '".Mike::e($row_p['product_id'])."' ";
      $sql .= "LIMIT 1 ;";
    //   print $sql;
    //   die();
      $db->query($sql);

      // $arr[] = $sql;
    // }
  }

  // $arr = implode(",", $arr);

  // print $arr;

  // die();


 $sql = "UPDATE  temp_transactions SET sent = '1', ";

$sql .= "seen = '1', ";

$sql .= "served = '1' ";

$sql .= " WHERE tracking_no = '".Mike::e($tracking_no)."' ";

    // print $sql;

$db->query($sql);  

