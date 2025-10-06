<?php  require_once '../../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('voided_items');?>

<?php if (Kwed::is_post_request()) {
	
	$args = $_POST;

	$start = $args['start'];

	$end = $args['end'];

	$start_convert = date("F j, Y", strtotime($start));

	$end_convert = date("F j, Y", strtotime($end));	

	$result = Auth::find_by_date($args['start'], $args['end']);

	if (count($result) < 1) {
		
		print "<h1 class='text-danger'>No Result Found</h1>";

		die();
	}


	 ?>




<!-- <div class="table-responsive"> -->

             <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">

		<caption style="caption-side: top;" class="h3 text-danger text-center">Auth Items Report for 
				<?php print Kwed::h($start_convert." TO ".$end_convert) ?></caption>

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <!-- <th>Tracking NO</th> -->
                        <th>QTY</th>
                        <th>Voided By</th>
                        <th>Collected By</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                                          
		<?php

		    $i = 1;

		 foreach ($result as $key):

		 $product = Store::find_by_idnumb($key->product_id);

		 $voided_by = Admin::find_by_id($key->voided_by);

		 $auth_by = Admin::find_by_id($key->user_id);


		  ?>
		    
		    <tr>
		        <td><?php print $i++; ?></td>
		        <td><?php print Kwed::f($product->name) ?></td>
		        <!-- <td><?php //print Kwed::f($key->tracking_no) ?></td> -->
		        <td><?php print Kwed::f($key->qty) ?></td>
		        <td><?php print Kwed::f($voided_by->username) ?></td>
		        <td><?php print Kwed::f($auth_by->username) ?></td>
		        <td><?php print Kwed::h(date("F j, Y, g:i a",strtotime($key->date_only." ".$key->time_only))) ?></td>
		    </tr>


		<?php endforeach ?>
                                               

                                        </tbody>
                                    </table>
                                <!-- </div> -->

<?php } ?>                                


<?php require_once SHARED_PATH.'/table_footer.php'; ?>