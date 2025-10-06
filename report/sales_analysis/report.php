<?php require_once '../../private/initialize.php'; ?>

<?php Mike::require_login(); ?>

<?php Role::allow('sales_analysis'); ?>

<?php if (Mike::is_post_request()) {

    function getTrackingNumbers($startDate, $endDate, $categoryRow, $user_id, $args)
    {
        global $db;

        $sql = "SELECT transactions.tracking_no FROM transactions ";
        $sql .= "INNER JOIN store ON transactions.product_id = store.id_number ";
        $sql .= "WHERE (transactions.date_only BETWEEN '" . $startDate . "' AND '" . $endDate . "') ";
        $sql .= "AND store.cat_id = '" . Mike::e($categoryRow['id']) . "' ";

        if ($args['user'] !== 'all') {
            $sql .= "AND transactions.sold_by = '" . Mike::e($user_id) . "' ";
        }

        $result = $db->query($sql);
        $trackingNumbers = [];

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $trackingNumbers[] = $row['tracking_no'];
            }
        }

        return $trackingNumbers;
    }

    $args = $_POST;

    $start = $args['start'];

    $end = $args['end'];

    $user_id = $args['user'];

    $start_convert = date("F j, Y", strtotime($start));

    $end_convert = date("F j, Y", strtotime($end));

    $categorySql = "SELECT * FROM category ";

    $categoryResult = $db->query($categorySql);

    if ($categoryResult->num_rows < 1) {
        print "<h1 class='text-danger'>Category not Result Found</h1>";
        die();
    }

    $i = 1;
    $site = (object) Site::find_by_id(1);
    ?>
    <h3 style="caption-side: top;" class="text-danger text-center">Sales Report for
        <?php print Mike::h($start_convert . " TO " . $end_convert) ?>
    </h3>

    <?php

    // Helper function for shop balances
    function getShopBalance($productId, $date)
    {
        global $db;

        $stmt = $db->prepare("SELECT balance FROM shop_open 
                          WHERE product_id = ? AND date_only = ?");
        $stmt->bind_param('ss', $productId, $date);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc()['balance'] ?? 0;
    }

    // Validate date inputs
    try {
        $startDate = (new DateTime($start))->format('Y-m-d');
        $endDate = (new DateTime($end))->format('Y-m-d');
    } catch (Exception $e) {
        die("Invalid date format: " . $e->getMessage());
    }

    // Initialize totals
    $totalAmount = 0;
    $trackingNumbers = [];
    $allTrackingNumbers = [];

    // Main category loop
    while ($categoryRow = $categoryResult->fetch_assoc()) {
        // Prepare main query with parameterized statements
        // $sql = "SELECT transactions.*, store.*, 
        //     SUM(transactions.qty_sold) AS qty_sold,
        //     SUM(transactions.total_amount) AS total_amounts
        //     FROM transactions
        //     INNER JOIN store ON transactions.product_id = store.id_number
        //     WHERE transactions.date_only BETWEEN ? AND ?
        //     AND store.cat_id = ?";
        
        
        $sql = "SELECT transactions.*, store.*, 
            SUM(transactions.qty_sold) AS qty_sold,
            SUM(transactions.total_amount) AS total_amounts
        FROM transactions
        INNER JOIN store 
            ON transactions.product_id = store.id_number
        WHERE transactions.date_only BETWEEN ? AND ?
        AND store.cat_id = ?";


        $params = [$startDate, $endDate, $categoryRow['id']];
        $types = 'ssi';

        // Add user filter if needed
        if ($args['user'] !== 'all' && is_numeric($user_id)) {
            $sql .= " AND transactions.sold_by = ?";
            $params[] = $user_id;
            $types .= 'i';
        }

        $sql .= " GROUP BY transactions.product_id";

        // Prepare and execute main query
        $stmt = $db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) { ?>
            <div class="table-responsive mb-4">
                <h4 class="text-primary text-left">
                    <?= Mike::h($categoryRow['name']) ?>
                </h4>
                <table class="table table-striped table-bordered table-hover" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <!-- <th>Tracking No.</th> -->
                            <th>ID Number</th>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Sub Category</th>
                            <th>Open With</th>
                            <th>Closed With</th>
                            <th>QTY Sold</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $totalCatAmount = 0;
                        $i = 1;
                        while ($row = $result->fetch_assoc()) {
                            // Pre-fetch related data
                            $product = Store::find_by_idnumb($row['id_number']);
                            $category = Category::find_by_id($product->cat_id);
                            $subcategory = SubCategory::find_by_id($product->subcat_id);
                            $allTrackingNumbers[] = $row['tracking_no'];
                            // Get opening/closing balances with prepared statements
                            $openBalance = getShopBalance($product->id_number, $startDate);
                            $closeBalance = getShopBalance($product->id_number, $endDate);
                            ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <!-- <td><?= Mike::h($row['tracking_no']) ?></td> -->
                                <td><?= Mike::f($row['id_number']) ?></td>
                                <td><?= Mike::f($product->name) ?></td>
                                <td><?= Mike::f($category->name) ?></td>
                                <td><?= Mike::f($subcategory->name) ?></td>
                                <td><?= Mike::h(number_format($openBalance)) ?></td>
                                <td><?= Mike::h(number_format($closeBalance)) ?></td>
                                <td><?= Mike::h($row['qty_sold']) ?></td>
                                <td><?= NAIRA . Mike::h(number_format($row['total_amounts'], 2)) ?></td>
                            </tr>
                            <?php
                            $totalCatAmount += $row['total_amounts'];
                            $totalAmount += $row['total_amounts'];
                        }
                        ?>
                        <tr>
                            <td colspan="15" class="text-right">
                                <h5 class="text-danger">₦<?= number_format($totalCatAmount, 2) ?></h5>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <?php
        }
        $stmt->close();
    }
    ?>

    <br><br>
    <h1 class="text-info text-right">Total:

      <?php

      $sql_total = "SELECT SUM(total_amount) AS total_amount FROM receipt  ";

      $sql_total = "SELECT SUM(amount_paid) AS amount_paid FROM receipt  ";

      $sql_total_2 = "SELECT SUM(amount) AS amount FROM discount  ";

      $sql_total .= " WHERE (date_only BETWEEN '" . $startDate . "' AND '" . $endDate . "') ";

      $sql_total_2 .= " WHERE (date_only BETWEEN '" . $startDate . "' AND '" . $endDate . "') ";

      if ($args['user'] == 'all') {
      } else {
        $sql_total .= "AND user_id = '" . Mike::e($user_id) . "' ";

        $sql_total_2 .= "AND waiter_id = '" . Mike::e($user_id) . "' ";
      }

      $sql_total_result = $db->query($sql_total);

      $sql_total_result_2 = $db->query($sql_total_2);

      $sql_total_row = $sql_total_result->fetch_assoc();

      $sql_total_row_2 = $sql_total_result_2->fetch_assoc();


      $sql_total_result->free();

      $sql_total_result_2->free();

      print NAIRA . number_format($totalAmount, 2);

      ?>


    </h1>

    <h1 class="text-info text-right">Total + VAT:

        <?php
        $sql_total = "SELECT SUM(total_amount) AS total_amount FROM receipt  ";
        $sql_total_2 = "SELECT SUM(amount) AS amount FROM discount  ";
        $sql_total .= " WHERE (date_only BETWEEN '" . $startDate . "' AND '" . $endDate . "') ";
        $sql_total_2 .= " WHERE (date_only BETWEEN '" . $startDate . "' AND '" . $endDate . "') ";
        if ($args['user'] == 'all') {
        } else {
            $sql_total .= "AND user_id = '" . Mike::e($user_id) . "' ";
            $sql_total_2 .= "AND waiter_id = '" . Mike::e($user_id) . "' ";
        }

        $sql_total_result = $db->query($sql_total);
        $sql_total_result_2 = $db->query($sql_total_2);
        $sql_total_row = $sql_total_result->fetch_assoc();
        $sql_total_row_2 = $sql_total_result_2->fetch_assoc();
        $sql_total_result->free();
        $sql_total_result_2->free();

        $vat_sql_total = "SELECT SUM(vat) AS `vat_sum` FROM `vat_service_charges` ";
        $vat_sql_total .= " WHERE (date BETWEEN '" . $startDate . "' AND '" . $endDate . "') AND `type` = 'successful'";
        if ($args['user'] !== 'all') {
            $trackingNumbersImploded = "'" . implode("','", $allTrackingNumbers) . "'";
            $vat_sql_total .= " AND `tracking_no` IN ($trackingNumbersImploded)";
        }
        $vat_sql_total_result = $db->query($vat_sql_total);
        $vat_sql_total_row = $vat_sql_total_result->fetch_assoc();
        $vat_sql_total_result->free();

        print NAIRA . number_format($totalAmount + $vat_sql_total_row['vat_sum'], 2);

        ?>


    </h1>

    <h1 class="text-info text-right">Cash:
        <?php

        $sql_total = "SELECT SUM(amount) AS amount, SUM(change_remaining) AS change_remaining FROM cash  ";

        $sql_total .= " WHERE (date_only BETWEEN '" . $startDate . "' AND '" . $endDate . "') ";

        if ($args['user'] == 'all') {
        } else {

            // $trackingNumbersList = implode("','", $trackingNumbers); 
            $trackingNumbersImploded = "'" . implode("','", $allTrackingNumbers) . "'";
            $sql_total .= " AND `tracking_no` IN ($trackingNumbersImploded)";

            // $sql_total .= "AND user_id = '" . Mike::e($user_id) . "' ";
    
            // $getUser = $db->query("SELECT * FROM `users` WHERE `id` = '$user_id'");
            // $username = strtolower($getUser->fetch_assoc()['username']);
    
            // $sql_total .= " AND tracking_no LIKE '" . Mike::e($username) . "_%' ";
        }
        // print $sql_total;
    
        $sql_total_result = $db->query($sql_total);

        $sql_total_row = $sql_total_result->fetch_assoc();

        $sql_total_result->free();

        $cash_minus_change = $sql_total_row['amount'] - $sql_total_row['change_remaining'];
        print NAIRA . number_format($cash_minus_change, 2);

        ?>


    </h1>

    <h1 class="text-info text-right">POS:
        <?php

        $sql_total = "SELECT SUM(amount) AS amount FROM pos  ";

        $sql_total .= " WHERE (date_only BETWEEN '" . $startDate . "' AND '" . $endDate . "') ";

        if ($args['user'] == 'all') {
        } else {

            $trackingNumbersImploded = "'" . implode("','", $allTrackingNumbers) . "'";
            $sql_total .= " AND `tracking_no` IN ($trackingNumbersImploded)";

            // $sql_total .= "AND user_id = '" . Mike::e($user_id) . "' ";
    
            // $getUser = $db->query("SELECT * FROM `users` WHERE `id` = '$user_id'");
            // $username = strtolower($getUser->fetch_assoc()['username']);
    
            // $sql_total .= " AND tracking_no LIKE '" . Mike::e($username) . "_%' ";
        }

        $sql_total_result = $db->query($sql_total);

        $sql_total_row = $sql_total_result->fetch_assoc();

        $sql_total_result->free();

        print NAIRA . number_format($sql_total_row['amount'], 2);

        ?>

    </h1>

    <h1 class="text-info text-right">Transfer:
        <?php

        $sql_total = "SELECT SUM(amount) AS amount FROM transfer  ";

        $sql_total .= " WHERE (date_only BETWEEN '" . $startDate . "' AND '" . $endDate . "') ";

        if ($args['user'] == 'all') {
        } else {

            $trackingNumbersImploded = "'" . implode("','", $allTrackingNumbers) . "'";
            $sql_total .= " AND `tracking_no` IN ($trackingNumbersImploded)";

            // $sql_total .= " AND tracking_no LIKE '" . Mike::e($username) . "_%' ";
        }

        $sql_total_result = $db->query($sql_total);

        $sql_total_row = $sql_total_result->fetch_assoc();

        $sql_total_result->free();

        print NAIRA . number_format($sql_total_row['amount'], 2);

        ?>

    </h1>

    <h1 class="text-info text-right">Discount:
        <?php
        $sql_total = "SELECT SUM(amount) AS amount FROM discount  ";

        $sql_total .= " WHERE (date_only BETWEEN '" . $startDate . "' AND '" . $endDate . "') ";

        if ($args['user'] == 'all') {
        } else {

            // $sql_total .= "AND waiter_id = '" . Mike::e($user_id) . "' ";
    
            $trackingNumbersImploded = "'" . implode("','", $allTrackingNumbers) . "'";
            $sql_total .= " AND `tracking_no` IN ($trackingNumbersImploded)";

            // $sql_total .= " AND tracking_no LIKE '" . Mike::e($username) . "_%' ";
        }
        // echo $sql_total;
        $sql_total_result = $db->query($sql_total);

        $sql_total_row = $sql_total_result->fetch_assoc();

        $sql_total_result->free();

        print NAIRA . number_format($sql_total_row['amount'], 2);

        ?>

    </h1>

    <h1 class="text-info text-right">Profit:
        <?php

        $sql_total = "SELECT SUM(profit) AS amount FROM transactions  ";

        $sql_total .= " WHERE (date_only BETWEEN '" . $startDate . "' AND '" . $endDate . "') ";

        if ($args['user'] == 'all') {
        } else {

            $trackingNumbersImploded = "'" . implode("','", $allTrackingNumbers) . "'";
            $sql_total .= " AND `tracking_no` IN ($trackingNumbersImploded)";

            // $sql_total .= "AND sold_by = '" . Mike::e($user_id) . "' ";
            // $getUser = $db->query("SELECT * FROM `users` WHERE `id` = '$user_id'");
            // $username = strtolower($getUser->fetch_assoc()['username']);
    
            // $sql_total .= " AND tracking_no LIKE '" . Mike::e($username) . "_%' ";
        }

        $sql_total_result = $db->query($sql_total);

        $sql_total_row = $sql_total_result->fetch_assoc();

        // exit(print_r($sql_total));
    
        $sql_total_result->free();

        print NAIRA . number_format($sql_total_row['amount'], 2);

        ?>

    </h1>

    <h1 class="text-info text-right">Complementary:
        <?php

        $sql_total = "SELECT SUM(amount) AS amount FROM complementary  ";

        $sql_total .= " WHERE (date_only BETWEEN '" . $startDate . "' AND '" . $endDate . "') ";

        if ($args['user'] == 'all') {
        } else {

            $trackingNumbersImploded = "'" . implode("','", $allTrackingNumbers) . "'";
            $sql_total .= " AND `tracking_no` IN ($trackingNumbersImploded)";

            // $sql_total .= "AND user_id = '" . Mike::e($user_id) . "' ";
    
            // $getUser = $db->query("SELECT * FROM `users` WHERE `id` = '$user_id'");
            // $username = strtolower($getUser->fetch_assoc()['username']);
    
            // $sql_total .= " AND tracking_no LIKE '" . Mike::e($username) . "_%' ";
        }

        $sql_total_result = $db->query($sql_total);

        $sql_total_row = $sql_total_result->fetch_assoc();

        $sql_total_result->free();

        print NAIRA . number_format($sql_total_row['amount'], 2);

        ?>


    </h1>

    <h1 class="text-info text-right">Debt:
        <?php

        $sql_total = "SELECT SUM(amount - amount_paid) AS amount FROM debt  ";

        $sql_total .= " WHERE (date_only BETWEEN '" . $startDate . "' AND '" . $endDate . "') ";

        if ($args['user'] == 'all') {
        } else {

            $trackingNumbersImploded = "'" . implode("','", $allTrackingNumbers) . "'";
            $sql_total .= " AND `tracking_no` IN ($trackingNumbersImploded)";

            // $sql_total .= "AND user_id = '" . Mike::e($user_id) . "' ";
    
            // $getUser = $db->query("SELECT * FROM `users` WHERE `id` = '$user_id'");
            // $username = strtolower($getUser->fetch_assoc()['username']);
    
            // $sql_total .= " AND tracking_no LIKE '" . Mike::e($username) . "_%' ";
        }

        $sql_total .= "AND cleared =  0 ";

        $sql_total_result = $db->query($sql_total);

        $sql_total_row = $sql_total_result->fetch_assoc();

        $sql_total_result->free();

        print NAIRA . number_format($sql_total_row['amount'], 2);

        ?>


    </h1>

    <h1 class="text-info text-right">VAT:
        <?php

        $sql_total = "SELECT SUM(vat) AS `vat_sum` FROM `vat_service_charges` ";

        $sql_total .= " WHERE (date BETWEEN '" . $startDate . "' AND '" . $endDate . "') AND `type` = 'successful' ";

        if ($args['user'] !== 'all') {
            $trackingNumbersImploded = "'" . implode("','", $allTrackingNumbers) . "'";
            $sql_total .= " AND `tracking_no` IN ($trackingNumbersImploded)";
        }

        $sql_total_result = $db->query($sql_total);

        $sql_total_row = $sql_total_result->fetch_assoc();

        $sql_total_result->free();

        print NAIRA . number_format($sql_total_row['vat_sum'], 2);

        ?>


    </h1>

    <h1 class="text-info text-right">Service Charge:

        <?php

        $sql_total = "SELECT SUM(`service_charge`) AS `service_charge_sum` FROM `vat_service_charges` ";

        $sql_total .= " WHERE (date BETWEEN '" . $startDate . "' AND '" . $endDate . "') AND `type` = 'successful' ";

        if ($args['user'] !== 'all') {
            $trackingNumbersImploded = "'" . implode("','", $allTrackingNumbers) . "'";
            $sql_total .= " AND `tracking_no` IN ($trackingNumbersImploded)";
        }

        $sql_total_result = $db->query($sql_total);

        $sql_total_row = $sql_total_result->fetch_assoc();

        $sql_total_result->free();

        print NAIRA . number_format($sql_total_row['service_charge_sum'], 2);

        ?>


    </h1>

    <h1 class="text-info text-right">Consumer Tax:

        <?php

        $sql_total = "SELECT SUM(`consumer_tax`) AS `consumer_tax_sum` FROM `vat_service_charges` ";

        $sql_total .= " WHERE (date BETWEEN '" . $startDate . "' AND '" . $endDate . "') AND `type` = 'successful' ";

        if ($args['user'] !== 'all') {
            $trackingNumbersImploded = "'" . implode("','", $allTrackingNumbers) . "'";
            $sql_total .= " AND `tracking_no` IN ($trackingNumbersImploded)";
        }

        $sql_total_result = $db->query($sql_total);

        $sql_total_row = $sql_total_result->fetch_assoc();

        $sql_total_result->free();

        print NAIRA . number_format($sql_total_row['consumer_tax_sum'], 2);

        ?>


    </h1>


    <div class="text-right">

        <?php if ($args['user'] == 'all'): ?>

            <a target="_blank" class="btn btn-success"
                href="<?php print Mike::url_for("/report/sales_analysis/print.php?date=" . Mike::h($start) . "&date2=" . Mike::h($end)) ?>">Print
                End Of Day</a>

        <?php else: ?>

            <a target="_blank" class="btn btn-success"
                href="<?php print Mike::url_for("/report/sales_analysis/print.php?date=" . Mike::h($start) . "&date2=" . Mike::h($end) . "&user_id=" . Mike::h($args['user'])) ?>">Print
                End Of Day</a>

        <?php endif; ?>


        <?php if ($args['user'] == 'all'): ?>

            <a class="btn btn-success"
                href="<?php print Mike::url_for("/report/sales_analysis/mail.php?date=" . Mike::h($start) . "&date2=" . Mike::h($end)) ?>">Send
                Mail</a>

        <?php else: ?>

            <a class="btn btn-success"
                href="<?php print Mike::url_for("/report/sales_analysis/mail.php?date=" . Mike::h($start) . "&date2=" . Mike::h($end) . "&user_id=" . Mike::h($args['user'])) ?>">Send
                Mail</a>

        <?php endif; ?>


    </div>



<?php } ?>


<?php require_once SHARED_PATH . '/table_footer.php'; ?>