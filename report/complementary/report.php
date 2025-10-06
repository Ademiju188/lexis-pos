<?php require_once '../../private/initialize.php'; ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('sales_analysis'); ?>

<?php if (Kwed::is_post_request()) {

	$args = $_POST;

	$start = $args['start'];

	$end = $args['end'];

	$result = Complementary::find_by_date($args['start'], $args['end']);

	if (count($result) < 1) {

		print "<h1 class='text-danger'>No Result Found</h1>";

		die();
	}


	?>




	<div class="table-responsive">

		<table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap"
			style="border-collapse: collapse; border-spacing: 0; width: 100%;">
			<caption style="caption-side: top;" class="h2 text-danger text-center">Result For
				<?php print Kwed::h($start . " - " . $end) ?>
			</caption>
			<thead>
				<tr>
					<th>#</th>
					<th>Receiver's Name</th>
					<th>Receiver's Phone</th>
					<th>Total VAT</th>
					<th>Total Service Charge</th>
					<th>Total Consumer Tax</th>
					<th>Amount</th>
					<th>tracking_no</th>
					<th>Waiter Name</th>
					<th>Date</th>
				</tr>
			</thead>
			<tbody>

				<?php

				$i = 1;

				foreach ($result as $key):
					$vatServiceCharges = VATServiceCharge::findByTrackingNumber($key->tracking_no, 'complementary', $args['start'], $args['end']);
					$user = Admin::find_by_id($key->user_id);
					?>

					<tr>
						<td><?php print $i++; ?></td>
						<td><?php print Kwed::f($key->given_to) ?></td>
						<td><?php print Kwed::f($key->given_phone) ?></td>
						<td><?php print NAIRA . Kwed::h(number_format($vatServiceCharges['vat'], 2)) ?></td>
						<td><?php print NAIRA . Kwed::h(number_format($vatServiceCharges['service_charge'], 2)) ?></td>
						<td><?php print NAIRA . Kwed::h(number_format($vatServiceCharges['consumer_tax'], 2)) ?></td>
						<td><?php print NAIRA . Kwed::f(number_format($key->amount, 2)) ?></td>
						<td><a target="_blank" class="text-success font-weight-bolder"
								href="<?php print Kwed::url_for("/show_tracking/?tracking_no=" . Kwed::h($key->tracking_no)) ?>"><?php print Kwed::f($key->tracking_no) ?>
								(View Items)</a></td>
						<td><?php print Kwed::f($user->username) ?></td>
						<td><?php print Kwed::h(date("F j, Y, g:i a", strtotime($key->date_only . " " . $key->time_only))) ?>
						</td>
					</tr>


				<?php endforeach ?>


			</tbody>
		</table>

		<h1 class="text-info text-right">Conplementary:



			<?php

			$sql_total = "SELECT SUM(amount) AS amount FROM complementary  ";

			$sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";

			$sql_total_result = $db->query($sql_total);

			$sql_total_row = $sql_total_result->fetch_assoc();

			$sql_total_result->free();

			print NAIRA . number_format($sql_total_row['amount'], 2);


			?>


		</h1>
	</div>

<?php } ?>


<?php require_once SHARED_PATH . '/table_footer.php'; ?>