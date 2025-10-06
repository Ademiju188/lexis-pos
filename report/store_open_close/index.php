<?php  require_once '../../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('store_open_close');?>

<?php require_once SHARED_PATH.'/general_header.php'; ?>

<?php require_once SHARED_PATH.'/table_header.php'; ?>

<?php require_once SHARED_PATH.'/form_header.php'; ?>


        <!--  BEGIN CONTENT PART  -->
        <div id="content" class="main-content">
            <div class="container">            
                <div class="row">
                    <div class="col-lg-12 layout-spacing col-md-12">
                        <div class="statbox widget box box-shadow">
                            <div class="widget-header">
                                <div class="row">
                                    <div class="col-xl-12 col-md-12 col-sm-12 col-12">
                                        <h4>Store Open/Close Report</h4>
                                    </div>                 
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">                         

                                    <div class="form-row">
                                        <div class="col-md-6 mb-4">
                                            <label for="validationCustom01">Start</label>
                                            <input id="start" value="<?php print $date_only ?>" name="" type="date" class="form-control" id="validationCustom01" >
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <label for="validationCustom01">End</label>
                                            <input value="<?php print $date_only ?>" id="end" name="" type="date" class="form-control" id="validationCustom01" >
                                        </div>                                        
                                    </div>                                    
                                    <button id="search_report" class="btn btn-gradient-danger mb-4 mt-3" type="">Search</button>

                <br>

                <div class="text-center">

                <img  id="loading_icon" class="img-fluid" src="<?php print Kwed::url_for("/images/loading_icon.gif") ?>">    
                </div>     

            <div id="show_result">
                

            </div>
                            </div>
                        </div>
                    </div>
                </div>



            </div>
        </div>
        <!--  END CONTENT PART  -->


    </div>
    <!-- END MAIN CONTAINER -->
    
    <!--  BEGIN FOOTER  -->
    
<?php require_once SHARED_PATH.'/general_footer.php'; ?>

<?php require_once SHARED_PATH.'/form_footer.php'; ?>