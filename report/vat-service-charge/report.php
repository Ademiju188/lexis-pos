<?php
require_once '../../private/initialize.php';
Mike::require_login();
Role::allow('sales_analysis');
$site = (object) Site::find_by_id(1);

$args = $_POST;
$start = $args['start'];
$end = $args['end'];
$user_id = ($args['user'] !== 'all') ? $args['user'] : NULL;
$start_convert = date("F j, Y", strtotime($start));
$end_convert = date("F j, Y", strtotime($end));

$startDate = (new DateTime($start))->format('Y-m-d');
$endDate = (new DateTime($end))->format('Y-m-d');

$vatServiceCharges = VATServiceCharge::get($startDate, $endDate, $user_id);
$totalSum = ['total_vat' => 0, 'total_service_charge' => 0];
$i = 0;
?>

<h3 style="caption-side: top;" class="text-danger text-center">
    VAT / Service Charge Report for <?php print Mike::h($start_convert . " TO " . $end_convert) ?>
</h3>

<div class="table-responsive">
    <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
        <thead>
            <tr>
                <th>#</th>
                <th>Tracking No.</th>
                <th>VAT Amount</th>
                <th>Service Charge</th>
                <th>Consumer Tax</th>
                <th>Waiter Name</th>
                <th>Date</th>
                <th>Time</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($vatServiceCharges as $data) : ?>
                <tr>
                    <td><?= ++$i ?></td>
                    <td><?= $data['tracking_no'] ?></td>
                    <td><?= NAIRA . number_format($data['vat'], 2) ?></td>
                    <td><?= NAIRA . number_format($data['service_charge'], 2) ?></td>
                    <td><?= NAIRA . number_format($data['consumer_tax'], 2) ?></td>
                    <td><?= $data['username'] ?></td>
                    <td><?= (new DateTime($data['date']))->format('d M, Y') ?></td>
                    <td><?= (new DateTime($data['time']))->format('h:i:s A') ?></td>
                </tr>
                <?php
                $totalSum['total_vat'] += $data['vat'];
                $totalSum['total_service_charge'] += $data['service_charge'];
                $totalSum['total_consumer_tax'] += $data['consumer_tax'];
                ?>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="2" class="text-danger fw-bolder" style="font-size: 20px;">Total</th>
                <th class="text-danger fw-bolder" style="font-size: 20px;"><?= NAIRA . number_format($totalSum['total_vat'], 2) ?></th>
                <th class="text-danger fw-bolder" style="font-size: 20px;"><?= NAIRA . number_format($totalSum['total_service_charge'], 2) ?></th>
                <th class="text-danger fw-bolder" style="font-size: 20px;"><?= NAIRA . number_format($totalSum['total_consumer_tax'], 2) ?></th>
                <th colspan="4"></th>
            </tr>
        </tfoot>
    </table>
</div>

<!-- <div class="text-right">
    <?php if ($args['user'] == 'all') : ?>

        <a target="_blank" class="btn btn-success"
            href="<?php print Mike::url_for("/report/vat-service-charge/print.php?date=" . Mike::h($start) . "&date2=" . Mike::h($end)) ?>">Print
            End Of Day</a>

    <?php else: ?>

        <a target="_blank" class="btn btn-success"
            href="<?php print Mike::url_for("/report/vat-service-charge/print.php?date=" . Mike::h($start) . "&date2=" . Mike::h($end) . "&user_id=" . Mike::h($args['user'])) ?>">Print
            End Of Day</a>

    <?php endif; ?>
</div> -->