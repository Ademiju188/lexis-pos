<?php  require_once '../../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('bar_sales');?>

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
			Bar <?php print Kwed::h($start_convert." TO ".$end_convert) ?></caption>

			 

                <thead>
                    <tr>
                        <th>#</th>                      
                        <th>Category</th>
                        <th>Sub Category</th>
                        <th>Product</th>
                        <th>QTY Sold</th>
                    </tr>
                </thead>
                <tbody>
                                          
		<?php

		    $i = 1;

		 while ($row = $result->fetch_assoc()):

		 $product = Store::find_by_idnumb($row['product_id']);

		 $category = Category::find_by_id($product->cat_id);

		 $sub_category = SubCategory::find_by_id($product->subcat_id);

		if ($category->name == KITCHEN_CATEGORY) {continue;}

		if (( $sub_category->name == "WHISKEY")  || ($sub_category->name == "Hennessy VS small") || ($sub_category->name == "COCKTAIL") || ($sub_category->name == "SPIRIT") || ($sub_category->name == "WINE") || ($sub_category->name == "FOODS") && ($logged_user->rank == "Bar Man" ) ) {

			// print "Bar Man";
			// continue;
		}elseif (($sub_category->name == "BEER") ||( $sub_category->name == "SOFT")  || ($sub_category->name == "Champagne") || ($sub_category->name == "FOODS") || ($sub_category->name == "MISCELLANEOUS") || ($sub_category->name == "andre brut") && ($logged_user->rank == "Cocktail Bar" )  ) {
			
			// print "Cocktail Bar Man";

			// continue;
		}else{
			//Do Nothing
		}

		// print $logged_user->rank;
		  ?>
		    
		    <tr>
		        <td><?php print $i++; ?></td>
		        <td><?php print Kwed::f($category->name) ?></td>
		        <td><?php print Kwed::f($sub_category->name) ?></td>
		        <td><?php print Kwed::f($product->name) ?></td>
		        <td><?php print Kwed::f($row['qty_sold']) ?></td>
		    </tr>


		<?php endwhile ?>
                                               

                                        </tbody>
                                    </table>


<br>

<div class="text-right">

<a target="_blank" class="btn btn-danger" href="<?php print Kwed::url_for("/sales/bar/print?date=".Kwed::h($start)."&date2=".Kwed::h($end)) ?>">Print End Of Day</a>		


	
</div>

<br><br>                                   

<?php } ?>                                


<?php require_once SHARED_PATH.'/table_footer.php'; ?>