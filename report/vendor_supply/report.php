<?php  require_once '../../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('sales_by_item');?>

<?php if (Kwed::is_post_request()) {
	
	$args = $_POST;

	$start = $args['start'];

	$end = $args['end'];

	$item = $args['user'];

	$start_convert = date("F j, Y", strtotime($start));

	$end_convert = date("F j, Y", strtotime($end));



	$sql = "SELECT name, id_number  ";

	$sql .= "FROM store ";

	$sql .= "WHERE name = '".Kwed::e($item)."' OR id_number = '".Kwed::e($item)."' ";

	$sql .= "ORDER BY name,id_number ";

	// print $sql;

	$result =$db->query($sql);

	if ($result->num_rows < 1) {
		
		print "<h1 class='text-danger'>No item found with the name or id number</h1>";

		die();
	}

	$row = $result->fetch_assoc();

	$sql_t = "SELECT sum(qty_sold) AS qty_sold, sum(total_amount) AS total_amount FROM transactions ";

	$sql_t .= "WHERE product_id = '".Kwed::e($row['id_number'])."'  ";

	$sql_t .= " AND (date_only BETWEEN '".Kwed::e($start)."' AND '".Kwed::e($end)."') ";

	// print $sql_t;

	$result_t = $db->query($sql_t);

	$row_t = $result_t->fetch_assoc();

	 ?>





             <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">

			<caption style="caption-side: top;" class="h3 text-danger">Sales by Item Report for 
				<?php

				 print Kwed::f($row['name']) ?> Between <?php print Kwed::h($start_convert." TO ".$end_convert) ?></caption>			 

                <thead>
                    <tr>
                        <th>ID Number</th>                      
                        <th>Product</th>
                        <th>QTY Sold</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                                          
		    
		    <tr>
		        <td><?php print $row['id_number'] ?></td>
		        <td><?php print Kwed::f($row['name']) ?></td>
		        <td><?php print Kwed::f($row_t['qty_sold'] ?? '0') ?></td>
		        <td><?php print NAIRA. Kwed::f(number_format($row_t['total_amount'],2)) ?></td>
		    </tr>
                                 

<?php } ?>                                


<?php require_once SHARED_PATH.'/table_footer.php'; ?>