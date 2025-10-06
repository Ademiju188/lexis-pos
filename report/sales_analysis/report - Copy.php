<?php require_once '../../private/initialize.php';?>

<?php Mike::require_login();?>

<?php Role::allow('sales_analysis');?>

<?php if (Mike::is_post_request()) {

    $args = $_POST;

    $start = $args['start'];

    $end = $args['end'];

    $user_id = $args['user'];

    $start_convert = date("F j, Y", strtotime($start));

    $end_convert = date("F j, Y", strtotime($end));

    $categorySql = "SELECT * FROM category ";

    $categoryResult = $db->query($categorySql);

    if ($categoryResult->num_rows < 1) {

        print "<h1 class='text-danger'>Category not Result Found</h1>";

        die();
    }

    $i = 1;

    ?>
<h3 style="caption-side: top;" class="text-danger text-center">Sales Report for
  <?php print Mike::h($start_convert . " TO " . $end_convert)?></h3>

<?php
$totalAmount = 0;

    while ($categoryRow = $categoryResult->fetch_assoc()) {

        $storeSql = "SELECT * FROM store ";
        $storeSql .= "WHERE cat_id = '" . Mike::e($categoryRow['id']) . "'";
        $storeSql .= " GROUP BY cat_id ";
        $storeResult = $db->query($storeSql);
        // print_r($storeResult->fetch_assoc());
        if ($storeResult->num_rows < 1) {

            // print "<h1 class='text-danger'>category No Result Found</h1>";

            // die();
        } else {

            // while ($storeRow = $storeResult->fetch_assoc()) {

            //     print $storeRow['id'];

            $sql = "SELECT transactions.*, store.*, SUM(transactions.qty_sold) AS qty_sold, ";

            $sql .= "SUM(transactions.total_amount) AS total_amounts ";

            $sql .= "FROM transactions ";

            $sql .= "INNER JOIN store ON transactions.product_id=store.id_number ";

            $sql .= " WHERE (transactions.date_only BETWEEN '" . Mike::e($start) . "' AND '" . Mike::e($end) . "') ";

            $sql .= " AND store.cat_id = '" . Mike::e($categoryRow['id']) . "' ";

            if ($args['user'] == 'all') {

            } else {

                $sql .= " AND transactions.sold_by = '" . Mike::e($user_id) . "' ";

            }

            $sql .= "GROUP BY transactions.product_id ";

            // print $sql;

            $result = $db->query($sql);
// print "<h1 class='text-danger'>Transaction not  Found</h1>";`
            if ($result->num_rows < 1) {}else{?>



<div class="table-responsive mb-4">



  <h4 style="caption-side: top;" class="text-primary text-left">
    <?php print Mike::h($categoryRow['name'])?></h4>
  <table id="html5-extension" class="table table-striped table-bordered table-hover" style="width:100%">
    <thead>
      <tr>
        <th>#</th>
        <th>ID Number</th>
        <th>Product</th>
        <th>Category</th>
        <th>Sub Category</th>
        <th>Open With</th>
        <th>Closed With</th>
        <th>QTY Sold</th>

        <th>Total</th>
      </tr>
    </thead>
    <tbody>

      <?php
$totalCatAmount = 0;

            $i = 1;

            while ($row = $result->fetch_assoc()):

                $product = Store::find_by_idnumb($row['product_id']);

                $category = Category::find_by_id($product->cat_id);

                $subcategory = SubCategory::find_by_id($product->subcat_id);

                $sql = "SELECT * FROM `shop_open` ";

                $sql .= "WHERE product_id = '" . Mike::e($product->id_number) . "' ";

                $sql .= "AND (date_only BETWEEN '" . Mike::e($start) . "' AND '" . Mike::e($start) . "') ";

                // print $sql;

                $open_result = $db->query($sql);

                $open_row = $open_result->fetch_assoc();

                // Closing SQL Query

                $end_plus_one = date('Y-m-d', strtotime("+1 day", strtotime($start)));

                $sql_close = "SELECT * FROM `shop_open` ";

                $sql_close .= "WHERE product_id = '" . Mike::e($product->id_number) . "' ";

                $sql_close .= "AND (date_only BETWEEN '" . Mike::e($end_plus_one) . "' AND '" . Mike::e($end_plus_one) . "') ";

                // print $sql;

                $close_result = $db->query($sql_close);

                $close_row = $close_result->fetch_assoc();

                ?>

      <tr>
        <td><?php print $i++;?></td>
        <td><?php print Mike::f($row['product_id'])?></td>
        <td><?php print Mike::f($product->name)?></td>
        <td><?php print Mike::f($category->name)?></td>
        <td><?php print Mike::f($subcategory->name)?></td>
        <td><?php print Mike::h(number_format($open_row['balance'] ?? 0))?></td>
        <td><?php print Mike::h(number_format($close_row['balance'] ?? 0))?></td>
        <td><?php print Mike::h($row['qty_sold'])?></td>

        <td><?php print NAIRA . Mike::h(number_format($row['total_amounts'], 2))?></td>
      </tr>


      <?php $totalCatAmount += ($row['total_amounts']);?>
      <?php $totalAmount += $row['total_amounts']; ?>
      <?php endwhile?>
      <tr>
        <td colspan="9" style="text-align: right;">
          <h5 class="text-danger">₦<?php print number_format($totalCatAmount, 2);?></h5>
        </td>
      </tr>
    </tbody>
  </table>
  <?php }?>
  <?php }?>
   <?php }?>
  <!-- <?php //}?> -->
  <!-- <table class="table table-bordered mb-3">
	<caption class="h3 text-danger text-center" style="caption-side: top;">Sales By Category <?php //print Mike::h($start_convert." TO ".$end_convert) ?></caption>
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Product</th>
	  <th scope="col">Total</th>
    </tr>
  </thead>
  <tbody> -->

  <?php

// $find_sub_category = SubCategory::find_by_id($subcategory->id);

// if ($find_sub_category):

// $sql_category = " SELECT product_id, sum(total_amount) AS cat_amt FROM transactions ";
    // $sql_category .= " WHERE (date_only BETWEEN '".Mike::e($start)."' AND '".Mike::e($end)."') ";
    // $sql_category .= "GROUP BY product_id ";
    // print $sql_category;

// die();
    //$result_category = $db->query($sql_category);

// $i = 1;
    // while ($row_category = $result_category->fetch_assoc()):
    // $find_products = Store::find_by_idnumb($row_category['product_id']);

    ?>
  <!-- <tr>
      <th scope="row"><?php //print $i++ ?></th>
	  <th scope="row"><?php //print $find_products->name ?></th>
      <td><?php //print NAIRA. number_format($row_category['cat_amt'],2) ?></td>
    </tr> -->
  <?php //endwhile; ?>

  <!-- </tbody>
</table>
</div>									 -->



  <br><br>
  <h1 class="text-info text-right">Total:

    <?php

    $sql_total = "SELECT SUM(total_amount) AS total_amount FROM receipt  ";

    $sql_total_2 = "SELECT SUM(amount) AS amount FROM discount  ";

    $sql_total .= " WHERE (date_only BETWEEN '" . Mike::e($start) . "' AND '" . Mike::e($end) . "') ";

    $sql_total_2 .= " WHERE (date_only BETWEEN '" . Mike::e($start) . "' AND '" . Mike::e($end) . "') ";

    if ($args['user'] == 'all') {

    } else {

        $sql_total .= "AND user_id = '" . Mike::e($user_id) . "' ";

         $sql_total_2 .= "AND user_id = '" . Mike::e($user_id) . "' ";

    }

    $sql_total_result = $db->query($sql_total);

     $sql_total_result_2 = $db->query($sql_total_2);

    $sql_total_row_2 = $sql_total_result->fetch_assoc();

    $sql_total_row_2 = $sql_total_result_2->fetch_assoc();


    $sql_total_result->free();

    $sql_total_result_2->free();


    // print NAIRA . number_format($sql_total_row['total_amount'] + $sql_total_row_2['amount'], 2);
    print NAIRA . number_format($totalAmount, 2);

    ?>


  </h1>

  <h1 class="text-info text-right">Cash:


    <?php

    $sql_total = "SELECT SUM(amount) AS amount, SUM(change_remaining) AS change_remaining FROM cash  ";

    $sql_total .= " WHERE (date_only BETWEEN '" . Mike::e($start) . "' AND '" . Mike::e($end) . "') ";

    if ($args['user'] == 'all') {

    } else {

        $sql_total .= "AND user_id = '" . Mike::e($user_id) . "' ";

    }

// print $sql_total;

    $sql_total_result = $db->query($sql_total);

    $sql_total_row = $sql_total_result->fetch_assoc();

    $sql_total_result->free();

    $cash_minus_change = $sql_total_row['amount'] - $sql_total_row['change_remaining'];
    print NAIRA . number_format($cash_minus_change, 2);

    ?>


  </h1>

  <h1 class="text-info text-right">POS:


    <?php

    $sql_total = "SELECT SUM(amount) AS amount FROM pos  ";

    $sql_total .= " WHERE (date_only BETWEEN '" . Mike::e($start) . "' AND '" . Mike::e($end) . "') ";

    if ($args['user'] == 'all') {

    } else {

        $sql_total .= "AND user_id = '" . Mike::e($user_id) . "' ";

    }

    $sql_total_result = $db->query($sql_total);

    $sql_total_row = $sql_total_result->fetch_assoc();

    $sql_total_result->free();

    print NAIRA . number_format($sql_total_row['amount'], 2);

    ?>

  </h1>

  <h1 class="text-info text-right">Transfer:


    <?php

    $sql_total = "SELECT SUM(amount) AS amount FROM transfer  ";

    $sql_total .= " WHERE (date_only BETWEEN '" . Mike::e($start) . "' AND '" . Mike::e($end) . "') ";

    if ($args['user'] == 'all') {

    } else {

        $sql_total .= "AND user_id = '" . Mike::e($user_id) . "' ";

    }

    $sql_total_result = $db->query($sql_total);

    $sql_total_row = $sql_total_result->fetch_assoc();

    $sql_total_result->free();

    print NAIRA . number_format($sql_total_row['amount'], 2);

    ?>

  </h1>

  <h1 class="text-info text-right">Discount:


    <?php

    $sql_total = "SELECT SUM(amount) AS amount FROM discount  ";

    $sql_total .= " WHERE (date_only BETWEEN '" . Mike::e($start) . "' AND '" . Mike::e($end) . "') ";

    if ($args['user'] == 'all') {

    } else {

        $sql_total .= "AND user_id = '" . Mike::e($user_id) . "' ";

    }

    $sql_total_result = $db->query($sql_total);

    $sql_total_row = $sql_total_result->fetch_assoc();

    $sql_total_result->free();

    print NAIRA . number_format($sql_total_row['amount'], 2);

    ?>

  </h1>


  <h1 class="text-info text-right">Profit:


    <?php

    $sql_total = "SELECT SUM(profit) AS amount FROM transactions  ";

    $sql_total .= " WHERE (date_only BETWEEN '" . Mike::e($start) . "' AND '" . Mike::e($end) . "') ";

    if ($args['user'] == 'all') {

    } else {

        $sql_total .= "AND sold_by = '" . Mike::e($user_id) . "' ";

    }

    $sql_total_result = $db->query($sql_total);

    $sql_total_row = $sql_total_result->fetch_assoc();

    // exit(print_r($sql_total));

    $sql_total_result->free();

    print NAIRA . number_format($sql_total_row['amount'], 2);

    ?>

  </h1>

  <h1 class="text-info text-right">Complementary:



    <?php

    $sql_total = "SELECT SUM(amount) AS amount FROM complementary  ";

    $sql_total .= " WHERE (date_only BETWEEN '" . Mike::e($start) . "' AND '" . Mike::e($end) . "') ";

    if ($args['user'] == 'all') {

    } else {

        $sql_total .= "AND user_id = '" . Mike::e($user_id) . "' ";

    }

    $sql_total_result = $db->query($sql_total);

    $sql_total_row = $sql_total_result->fetch_assoc();

    $sql_total_result->free();

    print NAIRA . number_format($sql_total_row['amount'], 2);

    ?>


  </h1>

  <h1 class="text-info text-right">Debt:



    <?php

    $sql_total = "SELECT SUM(amount - amount_paid) AS amount FROM debt  ";

    $sql_total .= " WHERE (date_only BETWEEN '" . Mike::e($start) . "' AND '" . Mike::e($end) . "') ";

    if ($args['user'] == 'all') {

    } else {

        $sql_total .= "AND user_id = '" . Mike::e($user_id) . "' ";

    }

    $sql_total .= "AND cleared =  0 ";

    $sql_total_result = $db->query($sql_total);

    $sql_total_row = $sql_total_result->fetch_assoc();

    $sql_total_result->free();

    print NAIRA . number_format($sql_total_row['amount'], 2);

    ?>


  </h1>


  <div class="text-right">

    <?php if ($args['user'] == 'all'): ?>

    <a target="_blank" class="btn btn-success"
      href="<?php print Mike::url_for("/report/sales_analysis/print.php?date=" . Mike::h($start) . "&date2=" . Mike::h($end))?>">Print
      End Of Day</a>

    <?php else: ?>

    <a target="_blank" class="btn btn-success"
      href="<?php print Mike::url_for("/report/sales_analysis/print.php?date=" . Mike::h($start) . "&date2=" . Mike::h($end) . "&user_id=" . Mike::h($args['user']))?>">Print
      End Of Day</a>

    <?php endif;?>


    <?php if ($args['user'] == 'all'): ?>

    <a class="btn btn-success"
      href="<?php print Mike::url_for("/report/sales_analysis/mail.php?date=" . Mike::h($start) . "&date2=" . Mike::h($end))?>">Send Mail</a>

    <?php else: ?>

    <a class="btn btn-success"
      href="<?php print Mike::url_for("/report/sales_analysis/mail.php?date=" . Mike::h($start) . "&date2=" . Mike::h($end) . "&user_id=" . Mike::h($args['user']))?>">Send Mail</a>

    <?php endif;?>


  </div>



  <?php }?>


  <?php require_once SHARED_PATH . '/table_footer.php';?>
  