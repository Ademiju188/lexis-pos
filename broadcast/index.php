<?php  require_once '../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('category');?>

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
                                    <h4 class="page-title">All Broadcasts
</h4>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->

                        <div class="row">
                            <div class="col-12">
                                <div class="card m-b-20">
                                    <div class="card-body">

<a class="btn btn-danger" href="<?php print Kwed::url_for("/broadcast/new") ?>">New Broadcast</a> 

<br><br>                                   
     
<table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Sender</th>
                                                <th>Receiver</th>
                                                <th>Message</th>
                                                <th>Date</th>
                                                <!-- <th>Action</th> -->
                                            </tr>
            </thead>
            <tbody>
                                          
<?php

    $i = 1;

 foreach (Broadcast::find_all(['order_by' => 'id DESC']) as $key): 
    $sender  = Admin::find_by_id($key->user_id);

    ?>
    
    <tr>
        <td><?php print $i++; ?></td>
        <td><?php print Kwed::h($sender->username) ?></td>
        <td><?php print Kwed::h($key->receiver) ?></td>
        <td><?php print Kwed::h($key->message) ?></td>
        <td><?php print date("D M, Y, g:i a",strtotime($key->date_only." ".$key->time_only)) ?></td>
        <td><a class="btn btn-danger warn" href="delete?id=<?php print $key->id ?>">Delete</a></td>
        <!-- <td>
            <button class="btn btn-success">View</button>
        </td> -->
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