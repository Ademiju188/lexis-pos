<?php  require_once '../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php 


$tracking_no = $_GET['tracking_no'];

$transaction = Transaction::find_by_tracking_no($tracking_no);


if (!$transaction) {
    
    $session->message("Transaction Not Found");
    Kwed::redirect_to(Kwed::url_for("/"));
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
Purchased Item for  <?php print Kwed::h($tracking_no) ?>                                    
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
                                    <th>Product Name</th>
                                    <th>QTY</th>
                                    <th>Total Amount</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                          
<?php

    $i = 1;

 foreach (Transaction::find_by_tracking_all($tracking_no) as $key):

$product =  Store::find_by_idnumb($key->product_id);    

// $category = Category::find_by_id($store->cat_id);

// $subcategory = SubCategory::find_by_id($store->subcat_id);

  ?>
    
    <tr>
        <td><?php print $i++; ?></td>
        <td><?php print Kwed::h($product->name) ?></td>
        <td><?php print Kwed::h($key->qty_sold) ?></td>
        <td><?php print NAIRA. Kwed::h(number_format($key->total_amount,2)) ?></td>
        <td><?php print Kwed::h(date("F j, Y, g:i a",strtotime($key->date_only." ".$key->time_only))) ?></td>
    </tr>


<?php endforeach ?>
                                               

                                        </tbody>
                                    </table>
                                <h1 class="text-right">Total: <?php

                                $sum_transactions = Transaction::sum_transaction($transaction->tracking_no);

                                print NAIRA. Kwed::e(number_format($sum_transactions['total_amount'],2));
                                   ?></h1>          
                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div> <!-- end row -->
        

                    </div> <!-- container-fluid -->

                </div> <!-- content -->

<?php require_once SHARED_PATH.'/general_footer.php'; ?>
<?php require_once SHARED_PATH.'/table_footer.php'; ?>