<?php  require_once '../../private/initialize.php';  ?>

<?php Mike::require_login(); ?>

<?php Role::allow('sales_analysis');?>

<?php if (Mike::is_post_request()) {

	$args = $_POST;

	$start = $args['start'];

	$end = $args['end'];

	$result = Discount::find_by_date($args['start'], $args['end']);

	if (count($result) < 1) {

		print "<h1 class='text-danger'>No Result Found</h1>";

		die();
	}


	 ?>




<div class="table-responsive mb-3">

             <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
		<caption style="caption-side: top;" class="h2 text-danger text-center">Result For <?php print Mike::h($start." - ".$end) ?></caption>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Given By</th>
                        <th>Amount</th>
                        <th>Tracking NO</th>
						<th>Waiter Name</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>

		<?php

		    $i = 1;

		 foreach ($result as $key):

		 $admin_id = Admin::find_by_id($key->user_id);

		 $waiter_id = Admin::find_by_id($key->waiter_id);
		  ?>

		    <tr>
		        <td><?php print $i++; ?></td>
		        <td><?php print Mike::f($admin_id->username) ?></td>
		        <td><?php print NAIRA. Mike::f(number_format($key->amount,2)) ?></td>

<td><a target="_blank" class="text-success font-weight-bolder" href="<?php print Mike::url_for("/show_tracking/?tracking_no=".Mike::h($key->tracking_no)) ?>"><?php print Mike::f($key->tracking_no) ?> (View Items)</a></td>							
		        <td><?php print Mike::f($waiter_id->username) ?></td>
		        <td><?php print date("F j, Y, g:i a",strtotime($key->date_only." ".$key->time_only)) ?></td>
		    </tr>


		<?php endforeach ?>


                                        </tbody>
                                    </table>
                                </div>

																<h1 class="text-info text-right">Total:

																<?php

																$sql_total = "SELECT SUM(amount) AS total_amount FROM discount  ";

																$sql_total .= " WHERE (date_only BETWEEN '".Mike::e($start)."' AND '".Mike::e($end)."') ";

																$sql_total_result = $db->query($sql_total);

																$sql_total_row = $sql_total_result->fetch_assoc();

																$sql_total_result->free();

																print NAIRA. number_format($sql_total_row['total_amount'],2);

																$final_total = $sql_total_row['total_amount'];


																?>


																</h1>

<?php } ?>


<?php require_once SHARED_PATH.'/table_footer.php'; ?>
