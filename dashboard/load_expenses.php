<?php

require_once '../private/initialize.php'; 

 $sql ="SELECT SUM(amount)  AS total FROM business_expenses ";
 $sql .="WHERE date_only = '".mysqli_real_escape_string($db,$date_only)."' ";
    // print $sql;
    $result = mysqli_query($db,$sql);
    $row = mysqli_fetch_assoc($result);

    print NAIRA. number_format($row['total'],2);
    mysqli_free_result($result);
