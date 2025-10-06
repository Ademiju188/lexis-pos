<?php  require_once '../private/initialize.php';

Mike::require_login();

if (Mike::is_post_request()) {
  
  $args = $_POST;

  // print_r($args);

  // die();

$table = CustTable::find_by_tracking_no_single(['tracking_no' => $args['track_no'],'user' => $logged_user->username]);

if (!$table) {

  print "<script>alert('There was a problem adding this item, please refresh your page')</script>";

  die();
}
// die();

$product = Shop::find_by_idnumb($args['id'],['qty' => '1']);

if ($args['val'] > $product->stock_in) {print "<script>alert('Please refresh the page')</script>";die();}

$find_store = Store::find_by_idnumb($product->id_number);

$total_amount = (int)$args['val'] * (float)$find_store->selling_price;

$profit = (float)$find_store->selling_price - (float)$find_store->cost_price;
  

    // $update_product = $temp->merge_attributes($args) ;

  $sql = "UPDATE temp_transactions SET qty_sold = '".Mike::e($args['val'])."', ";

  $sql .= " total_amount =  '".Mike::e($total_amount)."', ";

  $sql .= " profit =  '".Mike::e($profit * (int)$args['val'])."' ";

  $sql .= "WHERE tracking_no =  '".Mike::e($args['track_no'])."' ";

  $sql .= "AND product_id = '".Mike::e($args['id'])."' ";

  $sql .= "AND sent = 0 ";

  // print $sql;

  // die();

  $result = $db->query($sql);

    if ($result) {?>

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

    <?php }else{

      print "<script>alert('There was a problem')</script>";
    }


}