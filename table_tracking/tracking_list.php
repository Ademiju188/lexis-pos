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

 $sql ="SELECT *  FROM temp_transactions ";
    $sql .="WHERE date_only = '".Mike::e($date_only)."' ";
    $sql .= "AND sent = '1' ";
    $sql .="ORDER BY id DESC ";
    // print $sql;
    $result = mysqli_query($db,$sql);

    while ( $row = mysqli_fetch_assoc($result)):
        $full_name = Admin::find_by_id($row['sold_by']);
        $product = Store::find_by_idnumb($row['product_id']);
        $category = Category::find_by_id($product->cat_id);        
        ?>

              <p><span style="font-weight: 900; font-size: 12px;"><?php print Mike::h($product->name) ?></span> 
        <span style="margin-left: 5px; float: right; font-size: 12px;">QTY : <b><?php print Mike::h($row['qty_sold']) ?></b>
          <span style="margin-left: 5px;"><?php

          $product_qty_sold = $product->selling_price * $row['qty_sold'];
           print NAIRA. number_format($product_qty_sold,2) ?></span>
        </span>
      </p>

    <p><span style="font-size: 12px;">Table: <b><?php print Mike::h($row['table_no']) ?></b></span> &nbsp;&nbsp;&nbsp;| 
        <span style="margin-left: 5px; font-size: 12px;">Waiter : <b>
        <?php print Mike::h($full_name->username) ?></b></span>
        <p style="background-color: #3c8dbc; padding: 2px; color: #fff; font-weight: 900;">Time Ordered &nbsp;&nbsp;&nbsp;&nbsp;<?php

        $ordered_time =  date("g:i:s a",strtotime($row['date_only']." ".$row['time_only']));

         print $ordered_time; ?></p>

        <p style="background-color: #3c8dbc; padding: 2px; color: #fff; font-weight: 900;">Time Served &nbsp;&nbsp;&nbsp;&nbsp;

          <?php if ($category->name != KITCHEN_CATEGORY) {

              $sql_b = "SELECT * FROM bar_served_report WHERE tracking_no = '".Mike::e($row['tracking_no'])."' ";

              $sql_b .= "AND product_id =  '".Mike::e($row['product_id'])."' ";     

          }else{

              $sql_b = "SELECT * FROM bar_served_report WHERE tracking_no = '".Mike::e($row['tracking_no'])."' ";

              $sql_b .= "AND product_id =  '".Mike::e($row['product_id'])."' ";

              // print $sql;


          }

        $result_b = $db->query($sql_b);

        $row_b = $result_b->fetch_assoc();

        $served_time  = date("g:i:s a",strtotime($row_b['date_only']." ".$row_b['time_only']));                      
        print $served_time ?? '';
          ?>
            
          

        </p>


        <p style="background-color: #d3d3d3; padding: 10px; color: #dc3545; font-weight: 900;">
                     <?php 
          if ($row['served'] == "1"):?>
          Time Difference
            &nbsp;&nbsp;&nbsp;&nbsp;

            <?php
            if ($result_b->num_rows < 1) {
                print "";
                
            }else{

              $start = strtotime($ordered_time);
              $end = strtotime($served_time);
              $mins = ($end - $start) / 60;
              echo round($mins,2)." Minutes";
            }?> 
        <?php endif;  ?>
        </p>

      </p>
  <?php endwhile;
  Database::db_disconnect($db);
    return;