<?php

require_once '../private/initialize.php'; 


$sql = "SELECT * FROM ".SELLING_POINT2." ";

$sql .= "WHERE stock_in < 10 ";

$sql .= "ORDER BY id desc  ";

$sql .= "LIMIT 20 ";

$result = $db->query($sql);




while ($row = $result->fetch_assoc()):

    $product = Store::find_by_idnumb($row['id_number']);

?>

<a href="<?php print Kwed::url_for("/inventory/store/transfer?id_numb=".Kwed::h($row['id_number'])) ?>" class="text-dark">
    <div class="inbox-item">
        <div class="inbox-item-img float-left mr-3"><img src="<?php print Kwed::url_for("/images/products/".$product->file)?>" class="thumb-md rounded-circle" alt=""></div>
        <h6 class="inbox-item-author mt-0 mb-1"><?php print Kwed::h($product->name) ?></h6>
        <p class="inbox-item-text text-muted mb-0"><a href="<?php print Kwed::url_for("/inventory/store/transfer?id_numb=".Kwed::h($row['id_number'])) ?>">Adjust  &rarr;</a></p>
        <p class="inbox-item-date text-muted"><?php print Kwed::h($row['stock_in']) ?></p>
    </div>
</a>

<?php endwhile; ?> 