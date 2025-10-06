<?php  require_once '../private/initialize.php';  ?>


<?php

Mike::require_login();

Mike::is_waiter();

$args = $_GET;

$sql = "SELECT SUM(total_amount) AS total_amount FROM temp_transactions WHERE tracking_no = '".Mike::e($args['track_no'])."' ";

// print $sql;

$result = $db->query($sql);

$row = $result->fetch_assoc();

  $discount = Query::discount($args['track_no']);  

  $row_discount = $discount['discount'] ?? 0; 

print number_format($row['total_amount'] - $row_discount,2);

?>

<script type="text/javascript">
	
      function sum(track_no) {
    // var interval = null;
            $.get({
        url: "<?php print Mike::url_for("/w/sum.php") ?>",
        data:{track_no:track_no},            
        success:function(data) {
          $(".sum").html(data)
          // clearInterval(interval);
        }
      })
    }


    sum(track_no);     


	
</script>
