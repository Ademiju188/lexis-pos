<?php  require_once '../../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('receive_cash');?>

<?php

    $i = 1;

 foreach (ReceiveCash::find_by_date($date_only, $date_only) as $key):

  $sql = "SELECT amount, amount_paid FROM `debt` ";

  $sql .= "WHERE tracking_no = '".Kwed::e($key->tracking_no)."' ";

  // print $sql;

  $result = $db->query($sql);

  $row = $result->fetch_assoc();

  $total_debt_balance = (float)$row['amount'] - (float)$row['amount_paid'];

  $total_balance = (float)$key->amount - $total_debt_balance ;

$user = Admin::find_by_id($key->user_id);

  ?>

    <tr>
        <td><?php print $i++; ?></td>
        <td><?php print Kwed::h($user->username) ?></td>
        <td><?php print Kwed::h($key->table_no) ?></td>
        <td><a target="_blank" class="text-success font-weight-bolder" href="<?php print Kwed::url_for("/show_tracking/?tracking_no=".Kwed::h($key->tracking_no)) ?>"><?php print Kwed::f($key->tracking_no) ?> (View Items)</a></td> 
        <td><?php print NAIRA. Kwed::h(number_format($total_balance,2)) ?></td>
        <td><?php print Kwed::h(date("F j, Y, g:i a",strtotime($key->date_only." ".$key->time_only))) ?></td>
        <td><a id="<?php print Kwed::h($key->id) ?>" class="btn btn-danger cash_received" href="javascript:void(0)">Received</a></td>
    </tr>


<?php endforeach ?>


    <script type="text/javascript">
      $(".cash_received").click(function() {
        var cash_received = $(this).attr('id');

        $(this).hide();
        // alert(cash_received)
        $.get({
          url: "cash_received.php",
          data: {cash_received:cash_received},
          success: function(data) {

          }
        })
      })
    </script>
