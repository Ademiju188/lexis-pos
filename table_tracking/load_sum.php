<?php

/*


This Web Application was developed by LexisPOS With KWED ON JUNE 2019.

-----------LEXISPOS CONTATCT----------

FULLNAME:   MICHAEL MUKOLU BANWUZIA (MIKI)
FACEBOOK:   https://web.facebook.com/infolexispos/
TWITTER:    https://twitter.com/miki_20061/
EMAIL:      jomaxcomputers@outlook.com
PHONE:      +2348063908486 / +2348173948669
WEBSITE:    https://www.lexispos.com/

-----------KWED'S CONTATCT----------

FULLNAME:   WILLIAMS KINGSLEY (KWED)
FACEBOOK:   https://web.facebook.com/kwedbh/
TWITTER:    https://twitter.com/Kwedbh/
INSTAGRAM:  https://www.instagram.com/kwedbh1
EMAIL:      kwedng@gmail.com / kingsleywilliamsdaniel@gmail.com / kwedng@outlook.com
PHONE:      +2348106164751 / +2349078728644
WEBSITE:    https://www.kwed.website/


-----------WARNING----------

This Web App should not been used in any form without the prior notice written to the above contacts


*/


 require '../private/initialize.php';

 Mike::require_login();

 Role::allow('table_tracking');


   $sql ="SELECT SUM(total_amount)  AS total FROM temp_transactions ";
 $sql .="WHERE date_only = '".$db->escape_string($date_only)."' ";

 $sql .= "AND served = '1' ";

    // $sql.= "LIMIT 1 ";
    // print $sql;
    $result = mysqli_query($db,$sql);

    $row = $result->fetch_assoc();

    mysqli_free_result($result);

 $sql_b ="SELECT SUM(total_amount)  AS total FROM transactions ";
 $sql_b .="WHERE date_only = '".$db->escape_string($date_only)."' ";

    // $sql.= "LIMIT 1 ";
    // print $sql;
    $result_b = mysqli_query($db,$sql_b);

    $row_b = $result_b->fetch_assoc();

    $total_sales_amt = $row_b['total'] + $row['total']; 

    print NAIRA.number_format($total_sales_amt,2);
    mysqli_free_result($result_b);    
    Database::db_disconnect($db);
    

?>


<script>
    
// function load_sum() {
//     var interval = null;
//             $.get({
//         url: "<?php print Mike::url_for("/table_tracking/load_sum.php")?>",
//         success:function(data) {
//           $(".load_sum").html("Total Sales " + data)
//         }
//       })
//     }
//    $(function() {
//       setInterval(function() {
//        load_total();
//       },1500)
//     })   

// load_sum()    

</script>