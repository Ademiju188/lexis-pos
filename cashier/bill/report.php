<?php  require_once '../../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('bill');?>

<?php if (Kwed::is_post_request()) {
	
	$args = $_POST;

	$start = $args['start'];

	$end = $args['end'];

	$user_id = $args['user'];

	$start_convert = date("F j, Y", strtotime($start));

	$end_convert = date("F j, Y", strtotime($end));

	$sql = "SELECT * FROM bill ";

	$sql .= " WHERE (date_only BETWEEN '".Kwed::e($start)."' AND '".Kwed::e($end)."') ";

	if ($args['user'] == 'all') {

    } else {

        $sql .= "AND user_id = '" . Kwed::e($user_id) . "' ";

    }

	$sql .= "ORDER BY id DESC ";

	// print $sql;

	$result =$db->query($sql);

	if ($result->num_rows < 1) {
		
		print "<h1 class='text-danger'>No Result Found</h1>";

		die();
	}


	 ?>





             <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">

			<caption style="caption-side: top;" class="h3 text-danger text-center">Printed Bill 
				<?php

				$user = Admin::find_by_id($user_id);

				 print Kwed::f($user->username) ?> For <?php print Kwed::h($start_convert." TO ".$end_convert) ?></caption>			 

                <thead>
                    <tr>

                        <th>#</th>                      
                        <th>Table NO</th>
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

			// if ($row['c_printed'] == 1) {continue;  }

            $sum_transactions = TempTransaction::sum_transaction($row['tracking_code']); 

            $user = Admin::find_by_id($row['user_id'])

            ?>		  
		    
		    <tr>
		        <td><?php print $i++; ?></td>
		        <td><?php print Kwed::f($row['table_no']) ?></td>
		        <td><?php print Kwed::f($row['tracking_code']) ?></td>
		        <td><?php print NAIRA. Kwed::h(number_format($sum_transactions['total_amount'],2)) ?></td>		        
		        <td><?php print Kwed::f($user->username) ?></td>
		        <td><?php print Kwed::f($row['date_only']." ".$row['time_only']) ?></td>
		        <td><a class="text-danger" href="<?php print Kwed::url_for("/cashier/bill/print?tracking_no=".Kwed::h($row['tracking_code'])) ?>">Re Print</a></td>
		    </tr>


		<?php endwhile ?>
                                               

                                        </tbody>
                                    </table>


<?php } ?>                                


<?php require_once SHARED_PATH.'/table_footer.php'; ?>