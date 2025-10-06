<?php require_once '../private/initialize.php'; ?>

<?php Mike::require_login(); ?>

<?php Role::allow('table_tracking'); ?>

<?php

$sql = 'SELECT DISTINCT tracking_no,sold_by,table_no FROM temp_transactions ';

$sql .= 'WHERE sent = 1 ';

// Check if search parameter is provided to sort by specific table (no filtering)
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search_term = $db->real_escape_string($_GET['search']);
    $sql .= 'ORDER BY CASE WHEN table_no = "' . $search_term . '" THEN 0 ELSE 1 END, id DESC ';
} else {
    $sql .= 'ORDER BY id DESC ';
}

// print $sql;
// Uncomment the line below to debug SQL queries
// echo "<!-- SQL: " . $sql . " -->";

$result = $db->query($sql);


if ($result->num_rows >= 1) {
    while ($row = $result->fetch_assoc()):
        $user = Admin::find_by_id($row['sold_by']);

        $sql_r = "SELECT remarks FROM remarks WHERE tracking_no = '" . Mike::e($row['tracking_no']) . "' ";

        $result_r = $db->query($sql_r);

        $row_r = $result_r->fetch_assoc();
        ?>
    <div class="my-5 py-3 <?php echo (isset($_GET['search']) && !empty($_GET['search']) && $row['table_no'] == $_GET['search']) ? 'table-highlight' : ''; ?>" id="table<?php print $row['table_no']; ?>">
      <table class="table table-bordered text-center" ">
				  <caption style=" caption-side: top;" class="h4 text-secondary text-center mb-4">
        <img class="img-fluid mr-3 rounded-circle" style="height:80px; width:80px"
          src="<?php print Mike::url_for('/images/profile/' . $user->file) ?>"><?php print Mike::f($user->username) ?> (Table:
        <?php print $row['table_no']; ?>&nbsp; <?php print Mike::h($row_r['remarks'] ?? 'No Remark') ?>)
        <a class="btn btn-info"
          href="<?php print Mike::url_for('/table_tracking/discount?tracking_no=' . Mike::h($row['tracking_no'])) ?>">Discount</a>
        <?php $check_bill = Query::check_bill($row['tracking_no']); ?>
        &nbsp;&nbsp;&nbsp; <a class="btn btn-primary"
          href="<?php print Mike::url_for('/table_tracking/transfer_all?tracking_no=' . Mike::h($row['tracking_no'])) ?>">Transfer
          All</a>

        &nbsp;&nbsp;&nbsp; <a class="btn btn-danger"
          href="<?php print Mike::url_for('/table_tracking/void_all?tracking_no=' . Mike::h($row['tracking_no'])) ?>">Void
          All</a>
        </caption>
        <thead>
          <tr>
            <th scope="col">#</th>
            <th scope="col">Item</th>
            <th scope="col">QTY</th>
            <th scope="col">AMT</th>
            <th scope="col">Time</th>
            <th scope="col">Status</th>
            <th scope="col">&nbsp;</th>
          </tr>

        </thead>
        <tbody>
        <?php
        $sql_item = "SELECT * FROM temp_transactions WHERE tracking_no = '" . Mike::e($row['tracking_no']) . "' ";
        $sql_item .= 'AND sent = 1 ';
        $sql_item .= 'ORDER BY id DESC ';
        $sql_item_result = $db->query($sql_item);
        $i = 1;
        while ($row_item = $sql_item_result->fetch_assoc()):
            $product = Store::find_by_idnumber($row_item['product_id']);
            ?>
            <tr>
                <th scope="row"><?php print $i++; ?></th>
                <td><?php print Mike::f($product->name) ?></td>
                <td><?php print Mike::f($row_item['qty_sold']) ?></td>
                <td><?php print NAIRA . number_format($row_item['total_amount'], 2) ?></td>
                <td>
                    <?php print Mike::h($row_item['time_only']);?>
                </td>
                <td>
                <i class="mdi mdi-checkbox-blank-circle <?php if ($row_item['seen'] == '1'): ?> text-success <?php else: ?> text-danger <?php endif ?>"></i>
                &nbsp;&nbsp;&nbsp;
                <i class="mdi mdi-checkbox-blank-circle
                    <?php if ($row_item['served'] == '1'): ?>
                        text-success
                    <?php else: ?>
                        text-danger
                    <?php endif ?>">
                </i>
              </td>
              <td>
                <a class="btn btn-info float-left" href="<?php print Mike::url_for('/table_tracking/transfer?id=' . Mike::h($row_item['id'])) ?>">Transfer</a>
                <a class="btn btn-danger float-right" href="<?php print Mike::url_for('/table_tracking/void?id=' . Mike::h($row_item['id'])) ?>">Void</a>
                <div style="clear: both;"></div>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
      <h3>
        <?php

        $sql_sum = "SELECT SUM(total_amount) AS total_amount FROM temp_transactions WHERE tracking_no = '" . Mike::e($row['tracking_no']) . "' ";

        $sql_sum .= 'AND served = 1 ';

        $result_sum = $db->query($sql_sum);

        $row_sum = $result_sum->fetch_assoc();

        // Discount

        $discount = Query::discount($row['tracking_no']);

        $row_discount = $discount['discount'] ?? 0;

        print 'Total ' . NAIRA . number_format((float) $row_sum['total_amount'] - (float) $row_discount, 2);

        ?>

        <?php

        if ($row_discount >= 1) {
            print "<span style='font-size:13px;'>( Has Discounts of " . NAIRA . Mike::e(number_format($row_discount, 2)) . ') </span> ';
        } else {
            // Do Nothing
        }
        ?>

        <br>

      </h3>
    </div>


  <?php endwhile;
} else { ?>

  <h2 class="text-danger">There's no Current activity</h2>

<?php } ?>