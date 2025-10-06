<?php  require_once '../../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('category');?>

<?php $id = $_GET['id'] ?>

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

                                </div>
                            </div>
                        </div>
                        <!-- end row -->

                        <div class="row">
                            <div class="col-12">
                                <div class="card m-b-20">
                                    <div class="card-body"> <br><br>                                   
     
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
                                    <th>Re Order</th>
                                    <th class="invisible"></th>
                                    <th class="invisible"></th>
                                    <th class="invisible"></th>
                                    <th class="invisible"></th>
                                </tr>
            </thead>
            <tbody>
                                          
<?php

    $i = 1;

 foreach (Store::find_by_sub_cat_all($id) as $key):
 $category = Category::find_by_id($key->cat_id);
$subcategory = SubCategory::find_by_id($key->subcat_id);
 
 ?>
    
    <tr>
        <td><?php print $i++; ?></td>
        <td><?php print Kwed::h($key->id_number) ?></td>
        <td><?php print Kwed::h($key->name) ?></td>
        <td><?php print Kwed::h($category->name) ?></td>
        <td><?php print Kwed::h($subcategory->name) ?></td>
        <td><?php print Kwed::h(number_format($key->stock_in)) ?></td>
        <td><?php print NAIRA. Kwed::h(number_format($key->cost_price,2)) ?></td>
        <td><?php print NAIRA. Kwed::h(number_format($key->selling_price,2)) ?></td>
        <td><?php print Kwed::h($key->re_order) ?></td>

        <td><a class="text-info" href="<?php print Kwed::url_for("/inventory/store/edit?id=".Kwed::h($key->id)) ?>">Edit</a></td>

        <td><a class="text-info" href="<?php print Kwed::url_for("/inventory/store/transfer?id_numb=".Kwed::h($key->id_number)) ?>">Transfer</a></td>
        
        <td><a class="text-info" href="<?php print Kwed::url_for("/inventory/store/adjust?id_numb=".Kwed::h($key->id_number)) ?>">Adjust</a></td> 

        <td class="warn"><a class="text-info delete_btn warn" href="<?php print Kwed::url_for("/inventory/store/delete?id=".Kwed::h($key->id)) ?>">Delete</a></td>         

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