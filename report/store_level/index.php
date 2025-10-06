<?php  require_once '../../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('store_level');?>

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
                                    <h4 class="page-title">Store Level Report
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
                    <th>ID Number</th>
                    <th>Product Name</th>
                    <!-- <th>Selling Price</th> -->
                    <!-- <th>Cost Price</th> -->
                    <th>Store Bal</th>                
                    <th>Menu Bal</th>                

                </tr>
            </thead>
            <tbody>
                                          
<?php

    $i = 1;

 foreach (Store::find_all() as $key):
    $shop = Shop::find_by_idnumb($key->id_number);
     ?>
    
    <tr>                                                           

        <td><?php print $i++; ?></td>
        <td><?php print Kwed::h(($key->id_number)) ?></td>
        <td><?php print Kwed::f($key->name) ?></td>
       <!--  <td><?php //print NAIRA. Kwed::f(number_format($key->selling_price,2)) ?></td>
        <td><?php //print NAIRA. Kwed::f(number_format($key->cost_price,2)) ?></td> -->
        <td><?php print Kwed::f($key->stock_in) ?></td>
        <td><?php print Kwed::f($shop->stock_in ?? '0') ?></td>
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