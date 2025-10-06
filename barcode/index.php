<?php  require_once '../private/initialize.php';  ?>

<?php Mike::require_login(); ?>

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
                                    <h4 class="page-title">Barcodes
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
                <th>Name</th>
                <th>Barcode Number</th>
                <th>Barcode Image</th>
                <th>&nbsp;</th>
            </tr>
            </thead>
            <tbody>
                                          
<?php

    $i = 1;

    foreach (Store::find_all() as $key):

    ?>

    <tr>
        <td><?php print $i++; ?></td>
        <td><?php print Mike::f($key->name) ?></td>
        <td><?php print Mike::f($key->id_number) ?></td>
        <td><img class="img-fluid mr-3" style="width: 100px; height:50px;" src="<?php print Mike::url_for("/assets/images/barcodes/".$key->barcode_image) ?>" ?>&nbsp;&nbsp;</td>
        <td>
		    <a class="text-danger" target="_self" href="<?php print Mike::url_for("/barcode/print?id_number=".Mike::h($key->id_number)) ?>">Print</a>
        </td> 
    </tr>


<?php endforeach; ?>
                                               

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