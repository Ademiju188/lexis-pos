<?php

require_once '../private/initialize.php'; ?>

<table class="table table-vertical">

<tbody>

    <?php

    $sql = "SELECT * FROM temp_transactions WHERE sent = 1 ";

    $sql .= "LIMIT 15 ";

    // print $sql;

    $result = $db->query($sql);

     while ($row = $result->fetch_assoc()):
        $user = Admin::find_by_id($row['sold_by']);
        $product = Store::find_by_idnumb($row['product_id']);
      ?>                                              
<tr>
    <td>
        <img src="<?php print Kwed::url_for("/images/profile/".$user->file)?>" alt="user-image" class="thumb-sm rounded-circle mr-2" /> <?php print Kwed::f($user->username)  ?>
    </td>

    <td><?php print Kwed::f($product->name) ?>(<?php print Kwed::h(number_format($row['qty_sold'])) ?>)</td>
    <td><?php if ($row['seen'] == 1):?>
        <i class="mdi mdi-checkbox-blank-circle text-success"></i>
    <?php else: ?>
    <i class="mdi mdi-checkbox-blank-circle text-danger"></i>

    <?php endif; ?>

    &nbsp;

    <?php if ($row['served'] == 1):?>
        <i class="mdi mdi-checkbox-blank-circle text-success"></i>
    <?php else: ?>
    <i class="mdi mdi-checkbox-blank-circle text-danger"></i>

    <?php endif; ?>
    </td>
    <td>
        <?php print NAIRA. number_format($row['total_amount']) ?>
    </td>
    <td>
        <?php print  date("D M, Y, g:i a",strtotime($row['date_only']." ".$row['time_only']));?>  
    </td>
    <td>
        <button type="button" class="btn btn-secondary btn-sm waves-effect waves-light">Transfer</button>
    </td>
</tr>
<?php endwhile ?>                                                
                                              
                                            </tbody>
                                        </table>