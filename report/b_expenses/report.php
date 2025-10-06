<?php  require_once '../../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('business_expenses');?>

<?php if (Kwed::is_post_request()) {
	
	$args = $_POST;

	$start = $args['start'];

	$end = $args['end'];

	$result = Expenses::find_by_date($args['start'], $args['end']);

	if (count($result) < 1) {
		
		print "<h1 class='text-danger'>No Result Found</h1>";

		die();
	}


	 ?>




<div class="table-responsive">

             <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
		<caption style="caption-side: top;" class="h2 text-danger text-center">Result For <?php print Kwed::h($start." - ".$end) ?></caption>             	
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Reason</th>
                        <th>Amount</th>
                        <th>Money From</th>
                        <th>Money TO</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                                          
		<?php

		    $i = 1;

		 foreach ($result as $key):
		 	
		 $user = Admin::find_by_id($key->money_from);
		  ?>
		    
		    <tr>
		        <td><?php print $i++; ?></td>
		        <td><?php print Kwed::f($key->reason) ?></td>
		        <td><?php print NAIRA. Kwed::f(number_format($key->amount,2)) ?></td>
		        <td><?php print Kwed::f($user->username) ?></td>
		        <td><?php print Kwed::f($key->money_to) ?></td>
		        <td><?php print Kwed::h(date("F j, Y, g:i a",strtotime($key->date_only." ".$key->time_only))) ?></td>
		    </tr>


		<?php endforeach ?>
                                               

                                        </tbody>
                                    </table>
                                </div>

<?php } ?>                                


<?php require_once SHARED_PATH.'/table_footer.php'; ?>