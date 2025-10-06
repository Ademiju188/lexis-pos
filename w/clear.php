<?php  require_once '../private/initialize.php';

Mike::require_login();
Mike::is_waiter();

if (Mike::is_post_request()) {
  
  $args = $_POST;

  // print_r($args);

  // die();


  $transaction = TempTransaction::find_by_tracking_no($args['track_no']);

  if ($transaction->sold_by == $logged_user->id) {
  	
  	$sql = "DELETE FROM temp_transactions WHERE tracking_no = '".Mike::e($args['track_no'])."' ";

    $sql .= "AND sent = 0 ";

    // print $sql;

    $db->query($sql);

    // FIXED: Also delete from temp_cash, temp_pos, and temp_transfer for complete cleanup
    $sql_cash = "DELETE FROM temp_cash WHERE tracking_no = '".Mike::e($args['track_no'])."' ";
    $db->query($sql_cash);

    $sql_pos = "DELETE FROM temp_pos WHERE tracking_no = '".Mike::e($args['track_no'])."' ";
    $db->query($sql_pos);

    $sql_transfer = "DELETE FROM temp_transfer WHERE tracking_no = '".Mike::e($args['track_no'])."' ";
    $db->query($sql_transfer);

  }else{

  	print "<script>alert('You cannot clear someone else's transaction')</script>";
  }


}?>


<script type="text/javascript">
  

var track_no = $(".get_tracking_no").attr('id');  
  

    function sent(track_no) {
    var interval = null;
            $.get({
        url: "<?php print Mike::url_for("/w/sent.php") ?>",
        data:{track_no:track_no},            
        success:function(data) {
          $(".sent").html(data)
          clearInterval(interval);
        }
      })
    }


    sent(track_no); 
  

      function sum(track_no) {
    var interval = null;
            $.get({
        url: "<?php print Mike::url_for("/w/sum.php") ?>",
        data:{track_no:track_no},            
        success:function(data) {
          $("#sum").html(data)
          clearInterval(interval);
        }
      })
    }


    sum(track_no); 
  
</script>
