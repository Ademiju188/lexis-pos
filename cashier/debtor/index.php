<?php  require_once '../../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('debtors');?>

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
                                    <h4 class="page-title">All Debtors</h4>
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
                                                <th>Customer Name</th>
                                                <th>Customer Phone</th>
                                                <th>Total Amt(Debt)</th>
                                                <th>Amt Paid</th>
                                                <th>Amt Owing</th>
                                                <th>Tracking NO</th>
                                                <th>Cashier</th>
                                                <th>Date</th>
                                                <th class="invisible"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                          
<?php

    $i = 1;

 foreach (Debtor::find_all(['order_by' => 'id DESC', 'cleared' => '0']) as $key):
    $user = Admin::find_by_id($key->user_id);
    if ($key->cleared == '1') { continue; }
  ?>
    
    <tr>
        <td><?php print $i++; ?></td>
        <td><?php print Kwed::h($key->given_to) ?></td>
        <td><?php print Kwed::h($key->given_phone) ?></td>
        <td><?php print NAIRA. Kwed::h(number_format($key->amount,2)) ?>
        <td><?php print NAIRA. Kwed::h(number_format($key->amount_paid,2)) ?>
        <td><?php print NAIRA. Kwed::h(number_format($key->amount - $key->amount_paid,2)) ?></td>
        <td><a target="_blank" class="text-success font-weight-bolder" href="<?php print Kwed::url_for("/show_tracking/?tracking_no=".Kwed::h($key->tracking_no)) ?>"><?php print Kwed::f($key->tracking_no) ?> (View Items)</a></td>
        <td><?php print Kwed::h($user->username) ?></td>
<td><?php print Kwed::h(date("F j, Y, g:i a",strtotime($key->date_only." ".$key->time_only))) ?></td>
        <td><a class="btn btn-warning " href="check.php?tracking_no=<?php print Kwed::h($key->tracking_no) ?>">Clear</a></td>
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