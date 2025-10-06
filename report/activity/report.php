<?php  require_once '../../private/initialize.php';  ?>
<?php Kwed::require_login(); ?>
<?php Role::allow('store_inflow');?>

<?php if (Kwed::is_post_request()) {
	
	$args = $_POST;

	$start = $args['start'];

	$end = $args['end'];

	$start_convert = date("F j, Y", strtotime($start));

	$end_convert = date("F j, Y", strtotime($end));	

	$result = Notification::find_by_date($args['start'], $args['end']);

	if (count($result) < 1) {
		
		print "<h1 class='text-danger'>No Result Found</h1>";

		die();
	}


	 ?>




<!-- <div class="table-responsive"> -->

             <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">

		<caption style="caption-side: top;" class="h3 text-danger text-center">User Activities Report for 
				<?php print Kwed::h($start_convert." TO ".$end_convert) ?></caption>

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Message</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                                          
		<?php

		    $i = 1;

		 foreach ($result as $key):
		  ?>
		    
		    <tr>
		        <td><?php print $i++; ?></td>
		        <td><?php print Kwed::f($key->note) ?></td>
		        <td><?php print Kwed::h(date("F j, Y, g:i a",strtotime($key->date_only." ".$key->time_only))) ?></td>
		    </tr>


		<?php endforeach ?>
                                               

                                        </tbody>
                                    </table>
                                <!-- </div> -->

<?php } ?>                                


<?php require_once SHARED_PATH.'/table_footer.php'; ?>