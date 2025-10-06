<?php 

 require '../private/initialize.php';

 Kwed::require_login();

 $sql ="SELECT COUNT(DISTINCT tracking_no)  AS total FROM transactions ";
    $sql .="WHERE date_only = '".mysqli_real_escape_string($db,$date_only)."' ";
    // print $sql;
    $result = mysqli_query($db,$sql);
    $row = mysqli_fetch_assoc($result);

    print number_format($row['total']);
    mysqli_free_result($result);