<?php  require_once '../../private/initialize.php';  ?>

<?php Mike::require_login(); ?>

<?php Role::allow('table_tracking_history');?>

<?php if (Mike::is_post_request()) {
	
	$args = $_POST;

	$start = $args['start'];

	$end = $args['end'];

	$tracking_no = $args['user'];

	$start_convert = date("F j, Y", strtotime($start));

	$end_convert = date("F j, Y", strtotime($end));



	$sql = "SELECT product_id, SUM(qty_sold) AS qty_sold,  ";

	$sql .= "SUM(total_amount) AS total_amount ";

	$sql .= "FROM transactions ";

	$sql .= " WHERE (date_only BETWEEN '".Mike::e($start)."' AND '".Mike::e($end)."') ";

	$sql .= "AND table_no = '".Mike::e($tracking_no)."' ";

	$sql .= "GROUP BY product_id ";

	// print $sql;

	$result =$db->query($sql);

	if ($result->num_rows < 1) {
		
		print "<h1 class='text-danger'>No Result Found</h1>";

		die();
	}


	 ?>





             <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">

			<caption style="caption-side: top;" class="h3 text-danger">Table Report for Table
				<?php

				 print Mike::f($tracking_no) ?> Between <?php print Mike::h($start_convert." TO ".$end_convert) ?></caption>			 

                <thead>
                    <tr>
                        <th>#</th>                      
                        <th>Product</th>
<!--                         <th>Category</th>
                        <th>Sub Category</th> -->
                        <th>QTY Sold</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                                          
		<?php

		    $i = 1;

		 while ($row = $result->fetch_assoc()):

		 $product = Store::find_by_idnumb($row['product_id']);

		 // $category = Category::find_by_id($product->cat_id);

		 // $subcategory = SubCategory::find_by_id($product->subcat_id);

		  ?>
		    
		    <tr>
		        <td><?php print $i++; ?></td>
		        <td><?php print Mike::f($product->name) ?></td>
		        <!-- <td><?php //print Mike::f($category->name) ?></td>
		        <td><?php //print Mike::f($subcategory->name) ?></td> -->
		        <td><?php print Mike::f($row['qty_sold']) ?></td>
		        <td><?php print NAIRA. Mike::f(number_format($row['total_amount'],2)) ?></td>
		    </tr>


		<?php endwhile ?>
                                               

                                        </tbody>
                                    </table>                                 
                                 

<?php } ?>                                


<?php require_once SHARED_PATH.'/table_footer.php'; ?>