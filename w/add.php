<?php  require_once '../private/initialize.php';

Mike::require_login();

Mike::is_waiter();

if (Mike::is_post_request()) {
  
  $args = $_POST;

  // print_r($args);

  // die();

$table = CustTable::find_by_tracking_no_single(['tracking_no' => $args['track_no'],'user' => $logged_user->username]);

if (!$table) {

  print "<script>alert('There was a problem adding this item, please refresh your page')</script>";

  die();
}


$temp = TempTransaction:: order_sent(['sent' => '0', 'track_no' => $args['track_no'],'product_id' => $args['id']]);

// die();

$product = Shop::find_by_idnumb($args['id'],['qty' => '1']);

 $sql_bill = "SELECT * FROM bill WHERE tracking_code = '".Mike::e($args['track_no'])."' ";

 $result_bill = $db->query($sql_bill);

  // if ($result_bill->num_rows >= 1) {print "<script>alert('Bill Already Printed')</script>";die();}

$find_store = Store::find_by_idnumb($product->id_number);

$find_cat = Category::find_by_id($find_store->cat_id);

if ($product->stock_in < 1) {print "<script>alert('Product Out Of Stock')</script>";die();}

$category = Category::find_by_id($find_store->cat_id);

if (!$temp) {
    
    $new_product = new TempTransaction;

    $new_product->product_id = $product->id_number;

    $new_product->category = $category->name;

    $new_product->qty_sold = 1;

    $new_product->sold_by = $logged_user->id;

    $new_product->tracking_no = $args['track_no'];

    $new_product->date_only = $date_only;

    $new_product->time_only = $time_only;

    $new_product->table_no = $table->table_no;

    $new_product->sent = 0;

    $new_product->total_amount = $find_store->selling_price;
    
    $new_product->profit = (float)$find_store->selling_price - (float)$find_store->cost_price;

    $new_product->consumption = CONSUMPTION_FEE;

    $tax =  (VAT / 100) * $find_store->selling_price;
  

if ($find_cat->name == KITCHEN_CATEGORY) {
      $new_product->vat = $tax;
    }else{
      $new_product->vat = $tax;
    }

    // print "Ok ". $new_product->product_id;

    $result = $new_product->save();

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

}else{
  
}

}