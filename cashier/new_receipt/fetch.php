<?php  require_once '../../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('receive_cash');?>

<?php

    $i = 1;

  $sql = "SELECT * FROM receipt WHERE c_printed = 0 ";

  $sql .= "AND date_only = '".$date_only."' ";

  $sql .= "ORDER BY id DESC ";

  // print $sql;

  $result = $db->query($sql);

  while ($row = $result->fetch_assoc()): 
  
            $sum_transactions = Transaction::sum_transaction($row['tracking_code']); 

            $user = Admin::find_by_id($row['user_id'])
  
  ?>

		    <tr>
		        <td><?php print $i++; ?></td>
		        <td><a target="_blank" class="text-danger font-weight-bolder" href="<?php print Kwed::url_for("/show_tracking/?tracking_no=".Kwed::h($row['tracking_code'])) ?>"><?php print Kwed::f($row['tracking_code']) ?> (View Items)</a></td>
		        <td><?php print NAIRA. Kwed::h(number_format($sum_transactions['total_amount'],2)) ?></td>		        
		        <td><?php print Kwed::f($user->username) ?></td>
		        <td><?php print Kwed::h(date("F j, Y, g:i a",strtotime($row['date_only']." ".$row['time_only']))) ?></td>
		        <td><a class="text-danger" href="<?php print Kwed::url_for("/cashier/receipt/print?tracking_no=".Kwed::h($row['tracking_code'])) ?>">Re Print</a></td>
		    </tr>



<?php endwhile ?>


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
