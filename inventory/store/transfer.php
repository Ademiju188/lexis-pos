<?php  require_once '../../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('store');?>

<?php


$get_args = $_GET;

// print_r($get_args);

$store = Store::find_by_idnumb($get_args['id_numb']);

$shop = Shop::find_by_idnumb($get_args['id_numb']);


if (!$store) {


    $session->message("Product not found");
    Kwed::redirect_to(Kwed::url_for("/inventory/store/"));
}

if ($store->stock_in < 1) {

    $session->message("Please Top Up Product Before Transfering");
    Kwed::redirect_to(Kwed::url_for("/inventory/store/"));

}


?>

<?php



 if (Kwed::is_post_request()) {

   $args = $_POST;


   if ( $args['qty'] >  $store->stock_in ) {

    $session->message("Sorry you cant transfer more than what you have in store.");
    Kwed::redirect_to(Kwed::url_for("/inventory/store/"));

}

   // print_r($args);

   // die();

   $args['id_number'] = $store->id_number;

   $store_arr = (array)$store;
   

   $store_arr['stock_in']  = $args['qty'];

if (!$shop) {

    $new_shop = new Shop($store_arr);

    $result = $new_shop->save();

    if ($result) {

    $store = Store::find_by_idnumb($get_args['id_numb']);

    $store_arr = (array)$store;

      $store_arr['after_qty'] = (int)$store->stock_in - (int)$args['qty'];

      $store_arr['before_qty'] = $store->stock_in;  


    $store_arr['stock_in'] = (int)$store_arr['stock_in'] - (int)$args['qty'];


   $store->merge_attributes($store_arr);

   $result = $store->save();
}



}else{

  $shop_arr = (array)$shop;

  $shop_arr['stock_in'] = (int)$shop_arr['stock_in'] + (int)$args['qty'];


   $shop->merge_attributes($shop_arr);

   $result = $shop->save();

   if ($result) {

    $store = Store::find_by_idnumb($get_args['id_numb']);

    $store_arr = (array)$store;

      $store_arr['after_qty'] = (int)$store->stock_in - (int)$args['qty'];

  $store_arr['before_qty'] = $store->stock_in;  

    $store_arr['stock_in'] = (int)$store_arr['stock_in'] - (int)$args['qty'];


   $store->merge_attributes($store_arr);

   $result = $store->save();

   }

  //    print_r($shop_arr);
  // die();
}

   if ($result) {

    $store_arr['product_id'] =  $store->id;

    $store_arr['qty'] =  $args['qty'];

    $store_arr['destination'] =  "shop";

    $report = new StoreOutflow($store_arr);

    $result = $report->save();

    if ($result) {

     $session->message('Product Transfered with success.');
     Kwed::redirect_to(Kwed::url_for("/inventory/store/"));

    }

  }

 }else {

 }


 ?>
<?php require_once SHARED_PATH.'/general_header.php'; ?>

<?php require_once SHARED_PATH.'/table_header.php'; ?>
            <!-- Left Sidebar End -->

            <!-- ============================================================== -->
            <!-- Start right Content here -->
            <!-- ============================================================== -->
            <div class="content-page">
                <!-- Start content -->
                <div class="content">
                    <div class="container-fluid">

                        <div class="row">
                            <div class="col-sm-12">
                                <div class="page-title-box">
                                    <h4 class="page-title">
Transfer Product
</h4>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->

                        <div class="row">
                            <div class="col-12">
                                <div class="card m-b-20">
                                    <div class="card-body">
                                <?php echo Kwed::display_errors($store->errors); ?>                               
            <form class="needs-validation" 
            action="<?php print Kwed::h(get_current_path()."?id_numb=".Kwed::h($store->id_number)) ?>" method="POST">
                <div class="form-row">
                    <div class="col-md-4 mb-4">
                        <label for="validationCustom01">Product Name</label>
                        <input value="<?php print Kwed::h($store->name) ?>" readonly type="text" class="form-control" id="validationCustom01"  >
                    </div>

                <div class="col-md-4 mb-4">
                        <label for="validationCustom01">Stock In</label>
                        <input value="<?php print Kwed::h($store->stock_in) ?>" readonly type="number" class="form-control" id="validationCustom01"  >
                    </div>

                <div class="col-md-4 mb-4">
                        <label for="validationCustom01">Re Order</label>
                        <input value="<?php print Kwed::h($store->re_order) ?>" readonly type="number" class="form-control" id="validationCustom01"  >
                    </div>

                </div>


            <div class="form-row">
                    <div class="col-md-6 mb-4">
                        <label for="validationCustom01">Cost Price</label>
                        <input value="<?php print Kwed::h($store->cost_price) ?>" readonly type="number" class="form-control" id="validationCustom01"  >
                    </div>

                <div class="col-md-6 mb-4">
                        <label for="validationCustom01">Selling Price</label>
                        <input value="<?php print Kwed::h($store->selling_price) ?>" readonly type="number" class="form-control" id="validationCustom01"  >
                    </div>
                </div>

                            <div class="form-row">
                                <div class="col-md-6 mb-4">
                                    <label for="validationCustom01">Qty</label>
                                    <input value="<?php print Kwed::h("") ?>" name="qty" type="number" class="form-control" id="validationCustom01"  required>
                                    <div class="invalid-feedback">
                                        Please enter a category name!
                                    </div>
                                </div>
                </div>

                <button class="btn btn-gradient-danger mb-4 mt-3" type="submit">Transfer</button>
            </form> 
                                    

   

                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div> <!-- end row -->
        

                    </div> <!-- container-fluid -->

                </div> <!-- content -->

<?php require_once SHARED_PATH.'/general_footer.php'; ?>