<?php  require_once '../../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('receive_cash');?>

<?php

    $i = 1;

  $sql = "SELECT * FROM bill WHERE c_printed = 0 ";

  $sql .= "AND date_only = '".$date_only."' ";

  $sql .= "ORDER BY id DESC ";

  // print $sql;

  $result = $db->query($sql);

  while ($row = $result->fetch_assoc()): 
  
      $sum_transactions = TempTransaction::sum_transaction($row['tracking_code']); 

      $user = Admin::find_by_id($row['user_id']);
  
  ?>

		    <tr>
		        <td><?php print $i++; ?></td>
		        <td><?php print Kwed::f($row['table_no']) ?></td>
		        <td><?php print Kwed::f($row['tracking_code']) ?></td>
		        <td><?php print NAIRA. Kwed::h(number_format($sum_transactions['total_amount'],2)) ?></td>		        
		        <td><?php print Kwed::f($user->username) ?></td>
		        <td><?php print Kwed::f($row['date_only']." ".$row['time_only']) ?></td>
		        <td><a class="text-danger" href="<?php print Kwed::url_for("/cashier/bill/print?tracking_no=".Kwed::h($row['tracking_code'])) ?>">Print</a></td>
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
