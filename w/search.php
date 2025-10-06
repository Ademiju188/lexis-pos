<?php  require_once '../private/initialize.php';  ?>

<?php Mike::require_login();

Mike::is_waiter();
?>

<?php

$search_product = $_GET['search_product'] ?? '';

$sql = "SELECT * FROM ".SELLING_POINT." ";

$sql .="WHERE name LIKE '%".Mike::e($search_product)."%' ";

if ($siteinfo->barcode) {
  $sql .="OR barcode_image LIKE '%".Mike::e($search_product)."%' ";
}


$result = $db->query($sql);

if ($result->num_rows >= 1):
while ($row = $result->fetch_assoc()):
  $sub_category = SubCategory::find_by_id($row['subcat_id']);
  $product = Store::find_by_idnumb($row['id_number']);

  $find_bal = Shop::find_by_idnumb($product->id_number);

  if ($find_bal->stock_in < 1) { continue; }
  ?>
  <div class="col-xl-3 col-6 col-md-4">
    <div class="card product card-default" style="background: <?php print Mike::h($sub_category->color); ?>">
      <div class="">
        <div class="d-flex justify-content-between">
          <span class="qty">
            Qty:<?php print Mike::h($find_bal->stock_in) ?>
          </span>
          <p class="price">
            <?php print NAIRA. Mike::h(number_format($product->selling_price,2)) ?>
          </p>
        </div>
        <div class="text-center mt-1">
        
        <!-- <img class="img-fluid w-100 mb-2" style="height: 150px;" src="<?php //print Mike::url_for("/images/products/".Mike::h($product->file)) ?>" alt="">   -->

              <!-- <?php if($product->file != ''): ?>
                  <img class="img-fluid w-100 mb-2" style="height: 150px;" src="<?php print Mike::url_for("/images/products/".Mike::h($product->file)) ?>" alt="">                  
              <?php endif; ?>  -->      

          <span class="h6 mb-2 text-white d-block"><?php print Mike::f($product->name) ?></span>
          <button  id="<?php print Mike::h($row['id_number']) ?>" class="btn btn-block btn-primary add_product">Add</button>
        </div>
      </div>
    </div>
  </div>
<?php endwhile;
else:?>
<h1>No Product found</h1>

<?php endif;?>


<script type="text/javascript">

var track_no = $(".get_tracking_no").attr('id');


    function sent(track_no) {
    // var interval = null;
            $.get({
        url: "<?php print Mike::url_for("/w/sent.php") ?>",
        data:{track_no:track_no},
        success:function(data) {
          $(".sent").html(data)
          // clearInterval(interval);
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
          $(".sum").html(data)
          // clearInterval(interval);
        }
      })
    }


    sum(track_no);



$(".add_product").click(function() {

var id = $(this).attr('id');

// alert(id);

$.post({
    url: "<?php print Mike::url_for("/w/add.php") ?>",
    data:{id:id,track_no:track_no},
    success:function(data) {
      $(".fbbk").html(data)
      // clearInterval(interval);
    }
  })

})

$("#clear_list").click(function() {


$.post({
    url: "<?php print Mike::url_for("/w/clear.php") ?>",
    data:{track_no:track_no},
    success:function(data) {
      $(".fbbk").html(data)
      // clearInterval(interval);
    }
  })

})


$("#confirm_btn").click(function() {


$.post({
    url: "<?php print Mike::url_for("/w/confirm.php") ?>",
    data:{track_no:track_no},
    success:function(data) {
      $(".fbbk").html(data)
      // clearInterval(interval);
    }
  })

})

</script>
