<?php  require_once '../../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('store_open_close');?>

<?php if (Kwed::is_post_request()) {
	
	$args = $_POST;

	$start = $args['start'];

	$end = $args['end'];

	$start_convert = date("F j, Y", strtotime($start));

	$end_convert = date("F j, Y", strtotime($end));	

	// $result = StoreInflow::find_by_date($args['start'], $args['end']);

	// if (count($result) < 1) {
		
	// 	print "<h1 class='text-danger'>No Result Found</h1>";

	// 	die();
	// }


	 ?>




<!-- <div class="table-responsive"> -->

             <table id="html5-extension" class="table table-striped table-bordered table-hover" style="width:100%">

		<caption style="caption-side: top;" class="h3 text-danger text-center">Store Open / Close Report for 
				<?php print Kwed::h($start_convert." TO ".$end_convert) ?></caption>

                <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Item</th>
      <th scope="col">Opened With</th>
      <th scope="col">Closed With</th>
      <th scope="col">Date Time</th>
    </tr>
                </thead>
  <tbody>

    <?php

    $sql = "SELECT * FROM store_open WHERE date_only BETWEEN '".$db->escape_string($start)."' ";

    $sql .= "AND '".$db->escape_string($end)."' ";

    // print $sql;

    // die();

    $result = $db->query($sql);

    $i = 1;


     while($row = $result->fetch_assoc()):

    $product = Store::find_by_idnumb($row['product_id']);


    $sql = "SELECT * FROM store_close WHERE date_only BETWEEN '".$db->escape_string($start)."' ";

    $sql .= "AND '".$db->escape_string($end)."' ";

    $sql .= "AND product_id = '".$row['product_id']."' ";

    // print $sql;

    // die();

    $result_b = $db->query($sql);

    $row_b = $result_b->fetch_assoc();

    // $user = Admin::find_by_id($row['user_id']);


      ?>
    <tr>
      <th scope="row"><?php

      print $i++

       ?></th>
      <td><?php print Kwed::h($product->name) ?></td>
      <td><?php print Kwed::h($row['balance']) ?></td>
      <td><?php print Kwed::h($row_b['balance']) ?></td>
      <td><?php print Kwed::h($row['date_only']) ?></td>
    </tr>

  <?php endwhile; ?>

  </tbody>
 </table>
                                <!-- </div> -->

<?php } ?>                                


<?php require_once SHARED_PATH.'/table_footer.php'; ?>