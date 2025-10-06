<?php  require_once '../private/initialize.php';

Kwed::require_login();

if (Kwed::is_post_request()) {
  
  $args = $_POST;

  // print_r($args);

  // die();


  $transaction = TempReq::find_by_id($args['id']);

  if ($transaction->user_id == $logged_user->id) {
  	
  	$transaction->delete();

  }else{

  	print "<script>alert('You cannot delete someone else's transaction')</script>";
  }


}?>


<script type="text/javascript">
  

var track_no = "<?php print $_SESSION['serial'] ?>";
  

    function sent(track_no) {
    var interval = null;
            $.get({
        url: "sent.php",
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
        url: "<?php print Kwed::url_for("/w/sum.php") ?>",
        data:{track_no:track_no},            
        success:function(data) {
          $("#sum").html(data)
          // clearInterval(interval);
        }
      })
    }


    sum(track_no); 
  
</script>
