<?php  require_once '../../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('sales_analysis');?>

<?php if (Kwed::is_post_request()) {

	$args = $_POST;

	$start = $args['start'];

	$end = $args['end'];

	$start_convert = date("F j, Y", strtotime($start));

	$end_convert = date("F j, Y", strtotime($end));    

	$result = Debtor::find_by_date($args['start'], $args['end']);

	if (count($result) < 1) {

		print "<h1 class='text-danger'>No Result Found</h1>";

		die();
	}


	 ?>




<div class="table-responsive">

             <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
			<h3 style="caption-side: top;" class="text-danger text-center">Debtors Report for
				<?php print Kwed::h($start_convert." TO ".$end_convert) ?></h3>
                <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Customer Name</th>
                                                <th>Customer Phone</th>
                                                <th>Total VAT</th>
                                                <th>Total Service Charge</th>
                                                <th>Total Consumer Tax</th>
                                                <th>Total Amt(Debt)</th>
                                                <th>Amt Paid</th>
                                                <th>Amt Owing</th>
                                                <th>Tracking NO</th>
                                                <th>Given BY</th>
                                                <th>Date Given</th>
                                                <th>Debt Cleared</th>
                                                <th>Date Cleared</th>
                                                <th>Cleared BY</th>
                                            </tr>
                </thead>
                <tbody>

<?php

    $i = 1;

 foreach ($result as $key):
    $user = Admin::find_by_id($key->user_id);

    $user_cleared = Admin::find_by_id($key->cleared_by);
    $vatServiceCharges = VATServiceCharge::findByTrackingNumber($key->tracking_no, 'debit', $args['start'], $args['end']);
 
  ?>
    
    <tr>
        <td><?php print $i++; ?></td>
        <td><?php print Kwed::h($key->given_to) ?></td>
        <td><?php print Kwed::h($key->given_phone) ?></td>
        <td><?php print NAIRA. Kwed::h(number_format($vatServiceCharges['vat'],2)) ?></td>
        <td><?php print NAIRA. Kwed::h(number_format($vatServiceCharges['service_charge'],2)) ?></td>
        <td><?php print NAIRA. Kwed::h(number_format($vatServiceCharges['consumer_tax'],2)) ?></td>
        <td><?php print NAIRA. Kwed::h(number_format($key->amount,2)) ?></td>
        <td><?php print NAIRA. Kwed::h(number_format($key->amount_paid,2)) ?></td>
        <td><?php print NAIRA. Kwed::h(number_format($key->amount - $key->amount_paid,2)) ?></td>
        <td><a target="_blank" class="text-success font-weight-bolder" href="<?php print Kwed::url_for("/show_tracking/?tracking_no=".Kwed::h($key->tracking_no)) ?>"><?php print Kwed::f($key->tracking_no) ?> (View Items)</a></td>
        <td><?php print Kwed::h($user->username) ?></td>
		<td><?php print Kwed::h(date("F j, Y, g:i a",strtotime($key->date_only." ".$key->time_only))) ?></td>
		<td><?php if ($key->cleared == 0) {
			print "No";
		}else{

			print "Yes";
		} ?></td>
		<td><?php print $key->date_cleared." ".$key->time_cleared ?></td>
		<td><?php print Kwed::h($user_cleared->username ?? "N/A") ?></td>
    </tr>


<?php endforeach ?>


                                        </tbody>
                                    </table>

						<h1 class="text-info text-right">Total Debt:



					<?php
						$sql_total = "SELECT SUM(amount) AS amount FROM debt  ";

						$sql_total .= " WHERE (date_only BETWEEN '".Kwed::e($start)."' AND '".Kwed::e($end)."') ";

						$sql_total_result = $db->query($sql_total);

						$sql_total_row = $sql_total_result->fetch_assoc();

						$sql_total_result->free();

						print NAIRA. number_format($sql_total_row['amount'],2);


																		?>


																		</h1>
                                </div>

<?php } ?>


<?php require_once SHARED_PATH.'/table_footer.php'; ?>
