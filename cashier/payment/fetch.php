<?php require_once '../../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php //Role::allow('receive_cash');
?>

<?php

$i = 1;

$sql = "SELECT table_no, COUNT('qty_sold') AS total_count, tracking_no, sold_by, date_only, time_only FROM  temp_transactions ";

$sql .= "GROUP BY tracking_no ORDER BY tracking_no DESC ";

$result = $db->query($sql);

while ($row = $result->fetch_assoc()):

  $sqlb = "SELECT * FROM bill WHERE tracking_code = '" . Kwed::e($row['tracking_no']) . "' ";

  $resultb = $db->query($sqlb);

  $rowb = $resultb->fetch_assoc();

  if ($rowb['c_printed'] == 1) :

    $user = Admin::find_by_id($row['sold_by']);

    $sum_total = TempTransaction::sum_transaction($row['tracking_no']);


    $discountTotal = 0;
    $sql_discount = "SELECT  amount  AS discount_amount FROM discount ";
    $sql_discount .= "WHERE tracking_no = '" . Kwed::e($row['tracking_no']) . "' ";
    // print $sql_discount;
    $discount_result = $db->query($sql_discount);

    if ($discount_result->num_rows >= 1) {
      $discount_row = $discount_result->fetch_assoc();
      $discountTotal =  $discount_row['discount_amount'];
    }
?>

    <tr>
      <td><?php print $i++; ?></td>

      <td><?php print Kwed::h($row['tracking_no']); ?></td>
      <td><?php print Kwed::h($row['table_no']); ?></td>

      <td><?php print NAIRA . Kwed::h(number_format($sum_total['total_amount'] - $discountTotal, 2)) ?></td>
      <td><?php print Kwed::f($user->full_name) ?></td>
      <td>
        <?php print Kwed::h(date("F j, Y, g:i a", strtotime($row['date_only'] . " " . $row['time_only']))) ?>
      </td>
      <td><a type="button" class="btn btn-danger"
          href="<?php print Kwed::url_for("/w/check?tracking_no=" . Kwed::h($row['tracking_no'])) ?>">
          Proceed</a></td>
    </tr>

  <?php endif; ?>

<?php endwhile ?>