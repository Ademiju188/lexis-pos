<?php require_once "connect.php"; ?>

<?php require_once '../../private/initialize.php'; ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('sales_analysis'); ?>

<link rel="stylesheet" href="style.css">

<?php if (Kwed::is_post_request()) :

    $args = $_POST;

    $start = $args['start'];

    $end = $args['end'];

    $user_id = $args['user'];

    $start_convert = date("F j, Y", strtotime($start));

    $end_convert = date("F j, Y", strtotime($end));

    $categorySql = "SELECT * FROM category ";

    $categoryResult = $db->query($categorySql);

    if ($categoryResult->num_rows < 1) {

        print "<h1 class='text-danger'>No Result Found</h1>";

        die();
    }

    $i = 1;

?>

    <?php
    $departments = [
        'restaurant',
        'club'
    ];
    ?>

    <h3 style="caption-side: top;" class="text-danger text-center mb-5">General Report for <?php print Kwed::h($start_convert . " TO " . $end_convert) ?></h3>
    <div class="table-responsive mb-4">
        <table id="html5-extension" class="table-striped table-bordered table-hover" style="width: 100%;">
            <tr>
                <th style="text-align: left;">#</th>
                <th style="text-align: left;">DESCRIPTION</th>
                <?php foreach ($departments as $department) : ?>
                    <th style="text-align: right;"><?php echo strtoupper($department); ?></th>
                <?php endforeach; ?>
                <th style="text-align: right;">GENERAL REPORT</th>
            </tr>
            <tr>
                <td style="text-align: left;">1</td>
                <td style="text-align: left;">CASH</td>
                <?php $sql_total_row_sum = [];
                foreach ($departments as $department) : ?>
                    <td style="text-align: right;">
                        <?php
                        $sql_total = "SELECT SUM(amount) AS amount, SUM(change_remaining) AS change_remaining FROM `{$department}` . `cash` ";
                        $sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
                        $sql_total_result = $db->query($sql_total);
                        $sql_total_row = $sql_total_result->fetch_assoc();
                        $sql_total_result->free();
                        $cash_minus_change = $sql_total_row['amount'] - $sql_total_row['change_remaining'];
                        print NAIRA . number_format($cash_minus_change, 2);
                        ?>
                    </td>
                <?php endforeach; ?>
                <td style="text-align: right;">
                    <?php
                    foreach ($departments as $department) {
                        $sql_totalA = "SELECT SUM(amount) AS amount, SUM(change_remaining) AS change_remaining FROM `{$department}` . `cash`  ";
                        $sql_totalA .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
                        $sql_total_resultA = $db->query($sql_totalA);
                        $sql_total_rowA = $sql_total_resultA->fetch_assoc();
                        $sql_total_resultA->free();
                        $cash_minus_changeA = $sql_total_rowA['amount'] - $sql_total_rowA['change_remaining'];
                        $sql_total_row_sum[] = (int) $cash_minus_changeA;
                    }
                    ?>
                    <?php print NAIRA . number_format(array_sum($sql_total_row_sum), 2); ?>
                </td>


            </tr>
            <tr>
                <td style="text-align: left;">2</td>
                <td style="text-align: left;">POS</td>
                <?php $sql_total_row_sum = [];
                foreach ($departments as $department) : ?>
                <td style="text-align: right;">
                    <?php
                        $sql_total = "SELECT SUM(amount) AS amount FROM `{$department}` . `pos` ";
                        $sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
                        $sql_total_result = $db->query($sql_total);
                        $sql_total_row = $sql_total_result->fetch_assoc();
                        $sql_total_result->free();
                        print NAIRA . number_format($sql_total_row['amount'], 2);
                    ?>
                </td>
                <?php endforeach; ?>
                <td style="text-align: right;">
                    <?php
                        foreach ($departments as $department) {
                            $sql_totalA = "SELECT SUM(amount) AS amount FROM `{$department}` . `pos`  ";
                            $sql_totalA .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') "; 
                            $sql_total_resultA = $db->query($sql_totalA);
                            $sql_total_rowA = implode($sql_total_resultA->fetch_assoc()); 
                            $sql_total_resultA->free();
                            $sql_total_row_sum [] = (int)$sql_total_rowA;
                        }
                    ?>
                    <?php print NAIRA . number_format(array_sum($sql_total_row_sum), 2); ?>
                </td>
            <tr>            
            <tr>
                <td style="text-align: left;">3</td>
                <td style="text-align: left;">TRANSFER</td>
                <?php $sql_total_row_sum = [];
                foreach ($departments as $department) : ?>
                <td style="text-align: right;">
                    <?php
                        $sql_total = "SELECT SUM(amount) AS amount FROM `{$department}` . `transfer` ";
                        $sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
                        $sql_total_result = $db->query($sql_total);
                        $sql_total_row = $sql_total_result->fetch_assoc();
                        $sql_total_result->free();
                        print NAIRA . number_format($sql_total_row['amount'], 2);
                    ?>
                </td>
                <?php endforeach; ?>
                <td style="text-align: right;">
                    <?php
                        foreach ($departments as $department) {
                            $sql_totalA = "SELECT SUM(amount) AS amount FROM `{$department}` . `transfer`  ";
                            $sql_totalA .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') "; 
                            $sql_total_resultA = $db->query($sql_totalA);
                            $sql_total_rowA = implode($sql_total_resultA->fetch_assoc()); 
                            $sql_total_resultA->free();
                            $sql_total_row_sum [] = (int)$sql_total_rowA;
                        }
                    ?>
                    <?php print NAIRA . number_format(array_sum($sql_total_row_sum), 2); ?>
                </td>
            <tr>
            <tr>
                <td style="text-align: left;">4</td>
                <td style="text-align: left;">PROFIT</td>
                <?php $sql_total_row_sum = [];
                foreach ($departments as $department) : ?>
                <td style="text-align: right;">
                    <?php
                        $sql_total = "SELECT SUM(profit) AS amount FROM `{$department}` . `transactions` ";
                        $sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
                        $sql_total_result = $db->query($sql_total);
                        $sql_total_row = $sql_total_result->fetch_assoc();
                        $sql_total_result->free();
                        print NAIRA . number_format($sql_total_row['amount'], 2);
                    ?>
                </td>
                <?php endforeach; ?>
                <td style="text-align: right;">
                    <?php
                        foreach ($departments as $department) {
                            $sql_totalA = "SELECT SUM(profit) AS amount FROM `{$department}` . `transactions`  ";
                            $sql_totalA .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') "; 
                            $sql_total_resultA = $db->query($sql_totalA);
                            $sql_total_rowA = implode($sql_total_resultA->fetch_assoc()); 
                            $sql_total_resultA->free();
                            $sql_total_row_sum [] = (int)$sql_total_rowA;
                        }
                    ?>
                    <?php print NAIRA . number_format(array_sum($sql_total_row_sum), 2); ?>
                </td>
            <tr>
            <tr>
                <td style="text-align: left;">5</td>
                <td style="text-align: left;">DISCOUNT</td>
                <?php $sql_total_row_sum = [];
                foreach ($departments as $department) : ?>
                <td style="text-align: right;">
                    <?php
                        $sql_total = "SELECT SUM(amount) AS amount FROM `{$department}` . `discount` ";
                        $sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
                        $sql_total_result = $db->query($sql_total);
                        $sql_total_row = $sql_total_result->fetch_assoc();
                        $sql_total_result->free();
                        print NAIRA . number_format($sql_total_row['amount'], 2);
                    ?>
                </td>
                <?php endforeach; ?>
                <td style="text-align: right;">
                    <?php
                        foreach ($departments as $department) {
                            $sql_totalA = "SELECT SUM(amount) AS amount FROM `{$department}` . `discount`  ";
                            $sql_totalA .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') "; 
                            $sql_total_resultA = $db->query($sql_totalA);
                            $sql_total_rowA = implode($sql_total_resultA->fetch_assoc()); 
                            $sql_total_resultA->free();
                            $sql_total_row_sum [] = (int)$sql_total_rowA;
                        }
                    ?>
                    <?php print NAIRA . number_format(array_sum($sql_total_row_sum), 2); ?>
                </td>
            <tr>
            <tr>
                <td style="text-align: left;">6</td>
                <td style="text-align: left;">COMPLEMENTARY</td>
                <?php $sql_total_row_sum = [];
                foreach ($departments as $department) : ?>
                <td style="text-align: right;">
                    <?php
                        $sql_total = "SELECT SUM(amount) AS amount FROM `{$department}` . `complementary` ";
                        $sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
                        $sql_total_result = $db->query($sql_total);
                        $sql_total_row = $sql_total_result->fetch_assoc();
                        $sql_total_result->free();
                        print NAIRA . number_format($sql_total_row['amount'], 2);
                    ?>
                </td>
                <?php endforeach; ?>
                <td style="text-align: right;">
                    <?php
                        foreach ($departments as $department) {
                            $sql_totalA = "SELECT SUM(amount) AS amount FROM `{$department}` . `complementary`  ";
                            $sql_totalA .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') "; 
                            $sql_total_resultA = $db->query($sql_totalA);
                            $sql_total_rowA = implode($sql_total_resultA->fetch_assoc()); 
                            $sql_total_resultA->free();
                            $sql_total_row_sum [] = (int)$sql_total_rowA;
                        }
                    ?>
                    <?php print NAIRA . number_format(array_sum($sql_total_row_sum), 2); ?>
                </td>
            <tr>
            <tr>
                <td style="text-align: left;">7</td>
                <td style="text-align: left;">DEBT</td>
                <?php $sql_total_row_sum = [];
                foreach ($departments as $department) : ?>
                <td style="text-align: right;">
                    <?php
                        $sql_total = "SELECT SUM(amount) AS amount FROM `{$department}` . `debt` ";
                        $sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
                        $sql_total_result = $db->query($sql_total);
                        $sql_total_row = $sql_total_result->fetch_assoc();
                        $sql_total_result->free();
                        print NAIRA . number_format($sql_total_row['amount'], 2);
                    ?>
                </td>
                <?php endforeach; ?>
                <td style="text-align: right;">
                    <?php
                        foreach ($departments as $department) {
                            $sql_totalA = "SELECT SUM(amount) AS amount FROM `{$department}` . `debt`  ";
                            $sql_totalA .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') "; 
                            $sql_total_resultA = $db->query($sql_totalA);
                            $sql_total_rowA = implode($sql_total_resultA->fetch_assoc()); 
                            $sql_total_resultA->free();
                            $sql_total_row_sum [] = (int)$sql_total_rowA;
                        }
                    ?>
                    <?php print NAIRA . number_format(array_sum($sql_total_row_sum), 2); ?>
                </td>
            <tr>
            <tr>
                <td style="text-align: left;">8</td>
                <td style="text-align: left;">TOTAL AMOUNT</td>
                <?php $sql_total_row_sum = [];
                foreach ($departments as $department) : ?>
                <td style="text-align: right;">
                    <?php
                        $sql_total = "SELECT SUM(total_amount) AS total_amount FROM `{$department}` . `receipt` ";
                        $sql_total .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
                        $sql_total_result = $db->query($sql_total);
                        $sql_total_row = $sql_total_result->fetch_assoc();
                        $sql_total_result->free();
                        print NAIRA . number_format($sql_total_row['total_amount'], 2);
                    ?>
                </td>
                <?php endforeach; ?>
                <td style="text-align: right;">
                    <?php
                        foreach ($departments as $department) {
                            $sql_totalA = "SELECT SUM(total_amount) AS total_amount FROM `{$department}` . `receipt`  ";
                            $sql_totalA .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') "; 
                            $sql_total_resultA = $db->query($sql_totalA);
                            $sql_total_rowA = implode($sql_total_resultA->fetch_assoc()); 
                            $sql_total_resultA->free();
                            $sql_total_row_sum [] = (int)$sql_total_rowA;
                        }
                    ?>
                    <?php print NAIRA . number_format(array_sum($sql_total_row_sum), 2); ?>
                </td>
            <tr>
            <tr>
                <th colspan="11" style="text-align: right;">
                    <h3 class="text-danger">
                        <?php
                            $sql_total_row_sum = [];
                            foreach ($departments as $department) {
                                $sql_totalA = "SELECT SUM(total_amount) AS total_amount FROM `{$department}` . `receipt`  ";
                                $sql_totalA .= " WHERE (date_only BETWEEN '" . Kwed::e($start) . "' AND '" . Kwed::e($end) . "') ";
                                $sql_total_resultA = $db->query($sql_totalA);
                                $sql_total_rowA = implode($sql_total_resultA->fetch_assoc());
                                $sql_total_resultA->free();
                                $sql_total_row_sum [] = (int)$sql_total_rowA;
                            }
                            print NAIRA . number_format(array_sum($sql_total_row_sum), 2);
                        ?>
                    </h3>
                </th>
            </tr>
        </table>
    <?php endif; ?>
    <?php require_once SHARED_PATH . '/table_footer.php'; ?>