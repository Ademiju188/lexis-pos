<?php include_once "connect.php"; ?>

<?php  require_once '../../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('sales_analysis');?>

<?php require_once SHARED_PATH.'/general_header.php'; ?>


            <!-- Left Sidebar End -->

            <!-- ============================================================== -->
            <!---------------------------------  Custom css file ---------------------------------------------->
            <link rel="stylesheet" href="custom.css">
            <!----------------x-----------------  Custom css file --------------------------x-------------------->
            <!-- Start right Content here -->
            <!-- ============================================================== -->
            <div class="content-page">
                <!-- Start content -->
                <div class="content">
                    <div class="container-fluid">

                        <div class="row">
                            <div class="col-sm-12">
                                <div class="page-title-box">
                                    <h4 class="page-title">General Report</h4>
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
                                      <label for="user">User</label>
                                      <select id="user" class="form-control">
                                        <option value="all">All</option>                                          
                                        <?php foreach (Admin::find_all(['rank' => SELLER,'order_by' => 'username ASC']) as $key): ?>
                                            <option value="<?php print Kwed::h($key->id) ?>"><?php print Kwed::f($key->username) ?></option>
                                        <?php endforeach ?>
                                      </select>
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


                
                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div> <!-- end row -->



                        
                        <button id="search_general_report" class="btn btn-danger mb-4 mt-3" type="">Search</button>                                    


                        <div class="text-center">

                        <img  id="loading_icon" class="img-fluid" src="<?php print Kwed::url_for("/images/loading_icon.gif") ?>">    
                        </div>     

                        <div id="show_general_report"></div>


                    </div> <!-- container-fluid -->

                </div> <!-- content -->

<?php require_once SHARED_PATH.'/general_footer.php'; ?>