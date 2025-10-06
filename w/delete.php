<?php  require_once '../private/initialize.php';

Mike::require_login();
Mike::is_waiter();

if (Mike::is_post_request()) {
  
  $args = $_POST;

  // print_r($args);

  // die();


  $transaction = TempTransaction::find_by_id($args['id']);

  if ($transaction->sold_by == $logged_user->id) {
  	
  	$transaction->delete();

  }else{

  	print "<script>alert('You cannot delete someone else's transaction')</script>";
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
    // var interval = null;
            $.get({
        url: "<?php print Mike::url_for("/w/sum.php") ?>",
        data:{track_no:track_no},            
        success:function(data) {
          $("#sum").html(data)
          // clearInterval(interval);
        }
      })
    }


    sum(track_no); 
  
</script>
