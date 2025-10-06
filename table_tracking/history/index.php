<?php  require_once '../../private/initialize.php';  ?>

<?php Mike::require_login(); ?>

<?php Role::allow('table_tracking_history');?>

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
                                    <h4 class="page-title">Table Tracking History
</h4>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->

                        <div class="row">
                            <div class="col-12">
                                <div class="card m-b-20">
                                    <div class="card-body">
    
                                    <div class="form-row">

                                    <div class=" col-md-4 mb-4">
                                      <label for="user">Table NO</label>
                                      <input autofocus id="user" class="form-control" type="text" name="">
                                    </div>

                                        <div class="col-md-4 mb-4">
                                            <label for="validationCustom01">Start</label>
                                            <input id="start" value="<?php print $date_only ?>" name="" type="date" class="form-control" id="validationCustom01" >
                                        </div>

                                        <div class="col-md-4 mb-4">
                                            <label for="validationCustom01">End</label>
                                            <input value="<?php print $date_only ?>" id="end" name="" type="date" class="form-control" id="validationCustom01" >
                                        </div>                                        
                                    </div>
                                    

                                    <button id="search_sales_report" class="btn btn-danger mb-4 mt-3" type="">Search</button>                                    


                <div class="text-center">

                <img  id="loading_icon" class="img-fluid" src="<?php print Mike::url_for("/images/loading_icon.gif") ?>">    
                </div>     

            <div id="show_result"></div>

                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div> <!-- end row -->
        

                    </div> <!-- container-fluid -->

                </div> <!-- content -->

<?php require_once SHARED_PATH.'/general_footer.php'; ?>