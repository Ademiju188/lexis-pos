<?php  require_once '../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('all_expenses');?>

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
                                    <h4 class="page-title">All Expenses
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
                    <th>Amount</th>
                    <th>Money From</th>
                    <th>Money To</th>
                    <th>Expenses Decription</th>
                    <th>Date</th>                
                </tr>
            </thead>
            <tbody>
                                          
<?php

    $i = 1;

 foreach (Expenses::find_today() as $key): 

    $user = Admin::find_by_id($key->money_from);

    ?>
    
    <tr>                                                           

        <td><?php print $i++; ?></td>
        <td><?php print NAIRA. Kwed::h(number_format($key->amount,2)) ?></td>
        <td><?php print Kwed::f($user->username) ?></td>
        <td><?php print Kwed::f($key->money_to) ?></td>
        <td><?php print Kwed::f($key->reason) ?></td>
        <td><?php print Kwed::h($key->date_only." ".$key->time_only) ?></td>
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