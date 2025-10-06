<?php  require_once '../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('create_user');?>

<?php 


 if (Kwed::is_post_request()) {

   $args = $_POST['admin'];

// print_r($args);
// die();

   $admin = new Admin($args);
   $result = $admin->save();
   if ($result === true) {
     $new_id = $admin->id;
     $session->message('User created with success.');
     Kwed::redirect_to(Kwed::url_for("/users/"));
   }else {
    // $errors = $result;
   }
 }
 else {
   $admin = new Admin;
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
New User                                    
</h4>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->

                        <div class="row">
                            <div class="col-12">
                                <div class="card m-b-20">
                                    <div class="card-body">
<?php echo Kwed::display_errors($admin->errors); ?>                                                                    
                                <form class="needs-validation"  
                                action="" method="POST">

                            <?php require_once 'formFields.php'; ?>

                                    <button class="btn btn-gradient-danger mb-4 mt-3" type="submit">Create</button>
                                </form>   
                                    

   

                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div> <!-- end row -->
        

                    </div> <!-- container-fluid -->

                </div> <!-- content -->

<?php require_once SHARED_PATH.'/general_footer.php'; ?>