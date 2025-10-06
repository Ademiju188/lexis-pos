<?php  require_once '../../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('kitchen_sales');?>


<?php if (Kwed::is_post_request()) {
	
	$args = $_POST;

	$start = $args['start'];

	$end = $args['end'];

	$start_convert = date("F j, Y", strtotime($start));

	$end_convert = date("F j, Y", strtotime($end));



	$sql = "SELECT product_id, SUM(qty_sold) AS qty_sold  ";

	$sql .= "FROM transactions ";

	$sql .= " WHERE (date_only BETWEEN '".Kwed::e($start)."' AND '".Kwed::e($end)."') ";

	$sql .= "GROUP BY product_id ";

	// print $sql;

	$result =$db->query($sql);

	if ($result->num_rows < 1) {
		
		print "<h1 class='text-danger'>No Result Found</h1>";

		die();
	}


	 ?>





             <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">

			<caption style="caption-side: top;" class="h3 text-danger text-center">Sales Report for 
			Kitchen <?php print Kwed::h($start_convert." TO ".$end_convert) ?></caption>

			 

                <thead>
                    <tr>
                        <th>#</th>                      
                        <th>Product</th>
                        <!-- <th>Category</th> -->
                        <!-- <th>Sub Category</th> -->
                        <th>QTY Sold</th>
                    </tr>
                </thead>
                <tbody>
                                          
		<?php

		    $i = 1;

		 while ($row = $result->fetch_assoc()):

		 $product = Store::find_by_idnumb($row['product_id']);

		 $category = Category::find_by_id($product->cat_id);

		 $subcategory = SubCategory::find_by_id($product->subcat_id);

		if ($category->name != KITCHEN_CATEGORY) {continue;}

		  ?>
		    
		    <tr>
		        <td><?php print $i++; ?></td>
		        <td><?php print Kwed::f($product->name) ?></td>
		        <!-- <td><?php //print Kwed::f($category->name) ?></td>
		        <td><?php //print Kwed::f($subcategory->name) ?></td> -->
		        <td><?php print Kwed::f($row['qty_sold']) ?></td>
		    </tr>


		<?php endwhile ?>
                                               

                                        </tbody>
                                    </table>

<br>

<div class="text-right">

<a target="_blank" class="btn btn-danger" href="<?php print Kwed::url_for("/sales/kitchen/print?date=".Kwed::h($start)."&date2=".Kwed::h($end)) ?>">Print End Of Day</a>		


	
</div>



<br><br>                                   

<?php } ?>                                


<?php require_once SHARED_PATH.'/table_footer.php'; ?>