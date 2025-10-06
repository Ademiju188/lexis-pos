<?php  require_once '../../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('shop');?>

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
                                    <h4 class="page-title">Shop
</h4>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->

                        <div class="row">
                            <div class="col-12">
                                <div class="card m-b-20">
                                    <div class="card-body">
     
<table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
        <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Id Numb</th>
                                    <th>Product Name</th>
                                    <th>Category</th>
                                    <th>Sub Category</th>
                                    <th>In Stock</th>
                                    <th>Cost Price</th>
                                    <th>Selling Price</th>
                                </tr>
            </thead>
            <tbody>
                                          
<?php

    $i = 1;

 foreach (Shop::find_all(['order_by' => 'id_number']) as $key):

$store =  Store::find_by_idnumb($key->id_number);    

$category = Category::find_by_id($store->cat_id);

$subcategory = SubCategory::find_by_id($store->subcat_id);

  ?>
    
    <tr>
        <td><?php print $i++; ?></td>
        <td><?php print Kwed::h($key->id_number) ?></td>
        <td><?php print Kwed::h($store->name) ?></td>
        <td><?php print Kwed::h($category->name) ?></td>
        <td><?php print Kwed::h($subcategory->name) ?></td>
        <td><?php print Kwed::h($key->stock_in) ?></td>
        <td><?php print NAIRA. Kwed::h(number_format($store->cost_price,2)) ?></td>
        <td><?php print NAIRA. Kwed::h(number_format($store->selling_price,2)) ?></td>
    </tr>


<?php endforeach ?>
                                               

                                        </tbody>
                                    </table>

                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div> <!-- end row -->
        

                    </div> <!-- container-fluid -->

                </div> <!-- content -->

<?php require_once SHARED_PATH.'/general_footer.php'; ?>
<?php require_once SHARED_PATH.'/table_footer.php'; ?>