<?php

require_once '../private/initialize.php';?>

<table class="table table-vertical mb-1">

  <tbody>
    <?php

$sql = "SELECT product_id, SUM(qty_sold) as qty_sold, SUM(total_amount) AS total_amount FROM transactions ";

$sql .= "WHERE date_only = '" . mysqli_real_escape_string($db, $date_only) . "' ";

$sql .= "GROUP BY product_id DESC ORDER BY total_amount DESC LIMIT 10 ";
// print $sql;
$result = mysqli_query($db, $sql);

while ($row = $result->fetch_assoc()):

    $product = Store::find_by_idnumb($row['product_id']);

    ?>
    <tr>
      <td class="text-left">
        <img src="<?php print Kwed::url_for("/images/products/" . $product->file)?>" alt="user-image"
          class="thumb-sm mr-2 rounded-circle" /> <?php print Kwed::f($product->name)?>
      </td>
      <td class="text-left">
        <?php print Kwed::h(number_format($row['qty_sold']))?>
      </td>

      <td class="text-left">
        <?php print NAIRA . number_format($row['total_amount'], 2)?>
      </td>
    </tr>
    <?php endwhile;?>

  </tbody>
</table>