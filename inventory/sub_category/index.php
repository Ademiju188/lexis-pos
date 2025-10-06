<?php  require_once '../../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('sub_category');?>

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
                                    <h4 class="page-title">All Categories
</h4>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->

                        <div class="row">
                            <div class="col-12">
                                <div class="card m-b-20">
                                    <div class="card-body">

<a class="btn btn-danger" href="<?php print Kwed::url_for("/inventory/sub_category/new") ?>">New Sub Category</a> 

<br><br>

     
<table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
        <thead>
            <tr>
                <th>#</th>
                <th>Category</th>
                <th>Sub Cateory</th>
                <th>Total Products</th>
                <th>&nbsp;</th>
                <th>&nbsp;</th>
            </tr>
            </thead>
            <tbody>
                                          
<?php

    $i = 1;

    $result = Query::join_cat_and_sub();

 while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php print $i++; ?></td>
        <td><?php print Kwed::f($row['name']) ?></td>
        <td><?php print Kwed::f($row['sub_category']) ?></td>
        <td><?php print Kwed::f(count(Store::find_by_sub_cat_all($row['sub_cat_id']))) ?></td>
        <td>
            <a href="<?php print Kwed::url_for("/inventory/store/new?id=".Kwed::h($row['cat_id'])."&sub_cat=".Kwed::h($row['sub_cat_id'])) ?>" class="btn btn-success">Create</a>
        </td>

        <td>
            <a href="<?php print Kwed::url_for("/inventory/sub_category/view?id=".$row['sub_cat_id']) ?>" class="btn btn-success">View</a>
        </td>        
    </tr>


<?php endwhile; ?>
                                               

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