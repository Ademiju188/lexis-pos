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

    print NAIRA. number_format($row['total'],2); 

    mysqli_free_result($result);
    Database::db_disconnect($db);
    return;