<?php  require_once '../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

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
                                    <h4 class="page-title">SECRETS Store</h4>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->

                        <div class="row">
                            <div class="col-12">
                                <div class="card m-b-20">
                                    <div class="card-body">

<div class="mb-4">

<a class="btn btn-danger" href="new">New Requisition</a>    

</div>    


<h1 class="text-success mb-5" style="float: right ;">Store Value: (<?php 

$sql = "SELECT SUM(stock_in * cost_price) AS grand_total FROM store "; 
// print $sql;
$grand_total =  $db->query($sql);
$grand_total_row = $grand_total->fetch_assoc();

print NAIRA. number_format($grand_total_row['grand_total'],2);


?>)
</h1>    

<div style="clear: both;"></div>

     
<table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
        <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Id Numb</th>
                                    <th>Product Name</th>
                                    <th>Category</th>
                                    <th>Sub Category</th>
                                    <!-- <th>In Stock</th> -->
                                </tr>
            </thead>
            <tbody>
                                          
<?php

    $i = 1;

 foreach (Store::find_all() as $key):
$category = Category::find_by_id($key->cat_id);
$subcategory = SubCategory::find_by_id($key->subcat_id);
  ?>
    
    <tr>
        <td><?php print $i++; ?></td>
        <td><?php print Kwed::h($key->id_number) ?></td>
        <td><?php print Kwed::h($key->name) ?></td>
        <td><?php print Kwed::h($category->name) ?></td>
        <td><?php print Kwed::h($subcategory->name) ?></td>
        <!-- <td><?php //print Kwed::h(number_format($key->stock_in)) ?></td> -->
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