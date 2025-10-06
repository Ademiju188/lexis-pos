<?php  require_once '../../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('sales_analysis');?>

<?php if (Kwed::is_post_request()) {

	$args = $_POST;

	$start = $args['start'];

	$end = $args['end'];

	$user_id = $args['user'];

	$start_convert = date("F j, Y", strtotime($start));

	$end_convert = date("F j, Y", strtotime($end));



	$sql = "SELECT product_id, SUM(qty_sold) AS qty_sold,  ";

	$sql .= "SUM(total_amount) AS total_amount ";

	$sql .= "FROM transactions ";

	$sql .= " WHERE (date_only BETWEEN '".Kwed::e($start)."' AND '".Kwed::e($end)."') ";

	if ($args['user'] == 'all') {

	}else{

	$sql .= "AND sold_by = '".Kwed::e($user_id)."' ";

	}


	$sql .= "GROUP BY product_id ";

	// print $sql;

	$result =$db->query($sql);

	if ($result->num_rows < 1) {

		print "<h1 class='text-danger'>No Result Found</h1>";

		die();
	}


	 ?>




<div class="table-responsive">

<table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">

			<caption style="caption-side: top;" class="h3 text-danger text-center">Sales Report for 
				<?php

				$user = Admin::find_by_id($user_id);

				 print Kwed::f($user->username) ?> For <?php print Kwed::h($start_convert." TO ".$end_convert) ?></caption>

                <thead>
                    <tr>
                        <th>#</th>
                        <th>ID Number</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Sub Category</th>
                        <th>Open With</th>
                        <th>QTY Sold</th>
                        <th>Closed With</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>

		<?php

		    $i = 1;

		 while ($row = $result->fetch_assoc()):

		 $product = Store::find_by_idnumb($row['product_id']);

		 $category = Category::find_by_id($product->cat_id);

		 $subcategory = SubCategory::find_by_id($product->subcat_id);

		 $sql = "SELECT * FROM `shop_open` ";

		 $sql .= "WHERE product_id = '".Kwed::e($product->id_number)."' ";

		 $sql .= "AND (date_only BETWEEN '".Kwed::e($start)."' AND '".Kwed::e($start)."') ";

		 // print $sql;

		 $open_result = $db->query($sql);

		 $open_row = $open_result->fetch_assoc();



		// Closing SQL Query		 

		 $end_plus_one = date('Y-m-d', strtotime("+1 day", strtotime($start)));

		 $sql_close = "SELECT * FROM `shop_open` ";

		 $sql_close .= "WHERE product_id = '".Kwed::e($product->id_number)."' ";

		 $sql_close .= "AND (date_only BETWEEN '".Kwed::e($end_plus_one)."' AND '".Kwed::e($end_plus_one)."') ";

		 // print $sql;

		 $close_result = $db->query($sql_close);

		 $close_row = $close_result->fetch_assoc();

		  ?>

		    <tr>
		        <td><?php print $i++; ?></td>
		        <td><?php print Kwed::f($row['product_id']) ?></td>
		        <td><?php print Kwed::f($product->name) ?></td>
		        <td><?php print Kwed::f($category->name) ?></td>
		        <td><?php print Kwed::f($subcategory->name) ?></td>
		        <td><?php print Kwed::h(number_format($open_row['balance'])) ?></td>
		        <td><?php print Kwed::f($row['qty_sold']) ?></td>
		        <td><?php print Kwed::h(number_format($close_row['balance'])) ?></td>
		        <td><?php print NAIRA. Kwed::f(number_format($row['total_amount'],2)) ?></td>
		    </tr>


		<?php endwhile ?>


                                        </tbody>
                                    </table>
</div>									



<br><br>
<h1 class="text-info text-right">Total:

<?php

$sql_total = "SELECT SUM(total_amount) AS total_amount FROM receipt  ";

$sql_total .= " WHERE (date_only BETWEEN '".Kwed::e($start)."' AND '".Kwed::e($end)."') ";

if ($args['user'] == 'all') {

}else{

$sql_total .= "AND user_id = '".Kwed::e($user_id)."' ";

}

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA. number_format($sql_total_row['total_amount'],2);


?>


</h1>

<h1 class="text-info text-right">Cash:


<?php

$sql_total = "SELECT SUM(amount) AS amount, SUM(change_remaining) AS change_remaining FROM cash  ";

$sql_total .= " WHERE (date_only BETWEEN '".Kwed::e($start)."' AND '".Kwed::e($end)."') ";

if ($args['user'] == 'all') {

}else{

$sql_total .= "AND user_id = '".Kwed::e($user_id)."' ";

}


// print $sql_total;

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

$cash_minus_change = $sql_total_row['amount'] - $sql_total_row['change_remaining'];
print NAIRA. number_format($cash_minus_change,2);


?>


</h1>

<h1 class="text-info text-right">POS:


<?php

$sql_total = "SELECT SUM(amount) AS amount FROM pos  ";

$sql_total .= " WHERE (date_only BETWEEN '".Kwed::e($start)."' AND '".Kwed::e($end)."') ";

if ($args['user'] == 'all') {

}else{

$sql_total .= "AND user_id = '".Kwed::e($user_id)."' ";

}


$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA. number_format($sql_total_row['amount'],2);


?>

</h1>

<h1 class="text-info text-right">Transfer:


<?php

$sql_total = "SELECT SUM(amount) AS amount FROM transfer  ";

$sql_total .= " WHERE (date_only BETWEEN '".Kwed::e($start)."' AND '".Kwed::e($end)."') ";

if ($args['user'] == 'all') {

}else{

$sql_total .= "AND user_id = '".Kwed::e($user_id)."' ";

}

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA. number_format($sql_total_row['amount'],2);


?>

</h1>

<h1 class="text-info text-right">Discount:


<?php

$sql_total = "SELECT SUM(amount) AS amount FROM discount  ";

$sql_total .= " WHERE (date_only BETWEEN '".Kwed::e($start)."' AND '".Kwed::e($end)."') ";

if ($args['user'] == 'all') {

}else{

$sql_total .= "AND user_id = '".Kwed::e($user_id)."' ";

}

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA. number_format($sql_total_row['amount'],2);


?>

</h1>


<h1 class="text-info text-right">Complementary:



<?php

$sql_total = "SELECT SUM(amount) AS amount FROM complementary  ";

$sql_total .= " WHERE (date_only BETWEEN '".Kwed::e($start)."' AND '".Kwed::e($end)."') ";

if ($args['user'] == 'all') {

}else{

$sql_total .= "AND user_id = '".Kwed::e($user_id)."' ";

}

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA. number_format($sql_total_row['amount'],2);


?>


</h1>

<h1 class="text-info text-right">Debt:



<?php

$sql_total = "SELECT SUM(amount - amount_paid) AS amount FROM debt  ";

$sql_total .= " WHERE (date_only BETWEEN '".Kwed::e($start)."' AND '".Kwed::e($end)."') ";

if ($args['user'] == 'all') {

}else{

$sql_total .= "AND user_id = '".Kwed::e($user_id)."' ";

}

$sql_total .= "AND cleared =  0 ";

$sql_total_result = $db->query($sql_total);

$sql_total_row = $sql_total_result->fetch_assoc();

$sql_total_result->free();

print NAIRA. number_format($sql_total_row['amount'],2);


?>


</h1>


<div class="text-right">

	<?php 	if ($args['user'] == 'all'):?>

<a target="_blank" class="btn btn-success" href="<?php print Kwed::url_for("/report/sales_analysis/print.php?date=".Kwed::h($start)."&date2=".Kwed::h($end)) ?>">Print End Of Day</a>		

	<?php else: ?>

<a target="_blank" class="btn btn-success" href="<?php print Kwed::url_for("/report/sales_analysis/print.php?date=".Kwed::h($start)."&date2=".Kwed::h($end)."&user_id=".Kwed::h($args['user'])) ?>">Print End Of Day</a>		

	<?php endif; ?>

	
</div>



<?php } ?>


<?php require_once SHARED_PATH.'/table_footer.php'; ?>
