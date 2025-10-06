<?php  require_once '../../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('receipt');?>

<?php if (Kwed::is_post_request()) {
	
	$args = $_POST;

	$start = $args['start'];

	$end = $args['end'];

	$user_id = $args['user'];

	$start_convert = date("F j, Y", strtotime($start));

	$end_convert = date("F j, Y", strtotime($end));


	$sql = "SELECT * FROM receipt ";

	$sql .= " WHERE (date_only BETWEEN '".Kwed::e($start)."' AND '".Kwed::e($end)."') ";

	if ($user_id == 0) {
		# code...
	}else{

		$sql .= "AND user_id = '".Kwed::e($user_id)."' ";
	}

	$sql .= "ORDER BY  total_amount DESC ";

	// print $sql;

	$result =$db->query($sql);

	if ($result->num_rows < 1) {
		
		print "<h1 class='text-danger'>No Result Found</h1>";

		die();
	}


	 ?>





             <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">

			<caption style="caption-side: top;" class="h3 text-danger text-center">Printed Receipt 
				<?php

				$user = Admin::find_by_id($user_id);

				 print Kwed::f($user->username ?? "All") ?> For <?php print Kwed::h($start_convert." TO ".$end_convert) ?></caption>			 

                <thead>
                    <tr>

                        <th>#</th>                      
                        <th>Tracking NO</th>
                        <th>Amount</th>
                        <th>User</th>
                        <th>Date</th>
                        <th class="invisible"></th>
                    </tr>
                </thead>
                <tbody>
                                          
		<?php

		    $i = 1;

		 while ($row = $result->fetch_assoc()): 

            $sum_transactions = Transaction::sum_transaction($row['tracking_code']); 

            $user = Admin::find_by_id($row['user_id'])

            ?>		  
		    
		    <tr>
		        <td><?php print $i++; ?></td>
		        <td><a target="_blank" class="text-danger font-weight-bolder" href="<?php print Kwed::url_for("/show_tracking/?tracking_no=".Kwed::h($row['tracking_code'])) ?>"><?php print Kwed::f($row['tracking_code']) ?> (View Items)</a></td>
		        <td><?php print NAIRA. Kwed::h(number_format($sum_transactions['total_amount'],2)) ?></td>		        
		        <td><?php print Kwed::f($user->username) ?></td>
		        <td><?php print Kwed::h(date("F j, Y, g:i a",strtotime($row['date_only']." ".$row['time_only']))) ?></td>
		        <td><a class="text-danger" href="<?php print Kwed::url_for("/cashier/receipt/print?tracking_no=".Kwed::h($row['tracking_code'])) ?>">Re Print</a></td>
		    </tr>


		<?php endwhile ?>
                                               

                                        </tbody>
                                    </table>


<?php } ?>                                


<?php require_once SHARED_PATH.'/table_footer.php'; ?>