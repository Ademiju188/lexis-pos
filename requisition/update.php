<?php  require_once '../private/initialize.php';

Kwed::require_login();


if (Kwed::is_post_request()) {
  
  $args = $_POST;

  // print_r($args);

  // die();

  

    // $update_product = $temp->merge_attributes($args) ;

  $sql = "UPDATE temp_req SET qty_requested = '".Kwed::e($args['val'])."' ";

  $sql .= "WHERE product_id =  '".Kwed::e($args['id'])."' ";

  $sql .= "AND serial  = '".Kwed::e($_SESSION['serial'])."'  ";


  // print $sql;

  // die();

  $result = $db->query($sql);

    if ($result) {?>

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
    var interval = null;
            $.get({
        url: "<?php print Kwed::url_for("/w/sum.php") ?>",
        data:{track_no:track_no},            
        success:function(data) {
          $("#sum").html(data)
          clearInterval(interval);
        }
      })
    }


    sum(track_no); 
  
</script>

    <?php }else{

      print "<script>alert('There was a problem')</script>";
    }


}