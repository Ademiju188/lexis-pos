<?php  require_once '../../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php //Role::allow('sales_analysis');?>

<?php if (Kwed::is_post_request()) {

	$args = $_POST;

	$start = $args['start'];

	$end = $args['end'];

	// $result = Discount::find_by_date($args['start'], $args['end']);

	// if (count($result) < 1) {

	// 	print "<h1 class='text-danger'>No Result Found</h1>";

	// 	die();
	// }


	$mysqli = new mysqli("localhost","secretsl_lateef","9FS37p5n#YFr@u",STORE_DB);

	// Check connection
	if ($mysqli -> connect_errno) {
	echo "Failed to connect to MySQL: " . $mysqli -> connect_error;
	exit();
	}	


    $sql ="SELECT * FROM req ";

    $sql .= " WHERE (date_only BETWEEN '".Kwed::e($start)."' AND '".Kwed::e($end)."') ";


    $sql .="ORDER BY  id DESC ";	

	// print $sql;


	$result = $mysqli->query($sql);

	if ($result->num_rows < 1) {

		print "<h1 class='text-danger'>No Result Found</h1>";

		die();
	}	


	 ?>




<div class="table-responsive mb-3">

             <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
		<caption style="caption-side: top;" class="h2 text-danger text-center">Result For <?php print Kwed::h($start." - ".$end) ?></caption>
                <thead>
                    <tr>
                        <th>#</th>
						<th>Serial</th>
						<th>Product</th>
                        <th>Requested</th>
                        <th>Released</th>
						<th>Store Man</th>
						<th>Date</th>
						<th>Status</th>
                        <th>Approved By</th>
						<th>Date Approved</th>
                    </tr>
                </thead>
                <tbody>

		<?php

		    $i = 1;
			

		 while ($row = $result->fetch_assoc()):

$sql_b = "SELECT * FROM store ";

$sql_b .="WHERE id_number ='".Kwed::e($row['product_id'])."' ";

// print  $sql;

$result_b = $mysqli->query($sql_b);		

$row_b = $result_b->fetch_assoc();

		 $admin_id = Admin::find_by_id($row['admin_id']);

		 $user_id = Admin::find_by_id($row['user_id']);
		  ?>

		    <tr>
		        <td><?php print $i++; ?></td>
		        <td><?php print Kwed::f($row['serial']) ?></td>
				<td><?php print Kwed::f($row_b['name']) ?></td>
		        <td><?php print  Kwed::h(number_format($row['qty_requested'])) ?></td>
				<td><?php print  Kwed::h(number_format($row['qty_release'] ?? 0)) ?></td>
				<td><?php print Kwed::f($user_id->full_name) ?></td>
				<td><?php print Kwed::f($row['date_only']." ".$row['time_only']) ?></td>
				<td><?php
				
				if ($row['status'] == 1) {
					print "Approved";
				}else{
					print "Pending";
				}
				
				?></td>

				<td><?php print Kwed::f($admin_id->full_name ?? '') ?></td>				

				<td><?php print Kwed::f($row['date_only_approved']." ".$row['time_only_approved']) ?></td>
			
		    </tr>


		<?php endwhile ?>


                                        </tbody>
                                    </table>
                                </div>


<?php } ?>


<?php require_once SHARED_PATH.'/table_footer.php'; ?>
