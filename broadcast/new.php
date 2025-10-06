<?php  require_once '../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php //Role::allow('category');?>

<?php 


 if (Kwed::is_post_request()) {

   $args = $_POST['broadcast'];

// print_r($args);
// die();

   $broadcast = new Broadcast($args);
   $result = $broadcast->save();
   if ($result === true) {
     $new_id = $broadcast->id;
     $session->message('Broadcast sent with success.');
     Kwed::redirect_to(Kwed::url_for("/broadcast/"));
   }else {
    // $errors = $result;
   }
 }
 else {
   $broadcast = new Broadcast();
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
                                    <h4 class="page-title">New Broadcast</h4>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->

                        <div class="row">
                            <div class="col-12">
                                <div class="card m-b-20">
                                    <div class="card-body">
                        <?php echo Kwed::display_errors($broadcast->errors); ?>                                   
                                <form class="needs-validation"  
                                action="<?php print Kwed::h(get_current_path()) ?>" method="POST">

                            <div class="form-row">
                                <div class="col-md-4">
                                <label for="exampleFormControlSelect1">User</label>
                                <select name="broadcast[receiver]" class="form-control" id="exampleFormControlSelect1">
              <!-- <option value="All">All</option> -->
              <option value="Waiter">Waiter</option>
              <option value="Bar Man">Bar Man</option>
              <option value="Cocktail Bar">Cocktail Bar</option>
              <option value="Kitchen">Kitchen</option>
                                </select>
                            </div>
                        </div>

                                <div class="form-group">

                                <label for="">Message</label>
                                <textarea class="form-control" name="broadcast[message]" id="" cols="30" rows="10"><?php print nl2br($broadcast->message) ?></textarea>

                                </div>                                   
                                    <button class="btn btn-gradient-danger mb-4 mt-3" type="submit">Create</button>
                                </form>    
                                    

   

                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div> <!-- end row -->
        

                    </div> <!-- container-fluid -->

                </div> <!-- content -->

<?php require_once SHARED_PATH.'/general_footer.php'; ?>