<?php  require_once '../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php 


 $id = (($_GET['id']));



   $admin = Admin::find_by_id($id);
  

   if ($admin == false) {

     Kwed::redirect_to(Kwed::url_for("/"));

   }


 if (Kwed::is_post_request()) {

   $args = $_POST['admin'];

if (empty($_FILES['file']['name'])) { 
    

    $args['file'] = $admin->file;

    $admin->merge_attributes($args);

    $result = $admin->save();

    if ($result) {
        
     $session->message('Profile was Updated successfully.');

     Kwed::redirect_to(Kwed::url_for("/users/"));
    }
    
}    

    // =============  File Upload Code d  ===========================================
    $target_dir = "../images/profile/";
    // unlink($target_dir);

    // $_FILES["file"]["name"] = Kwed::random_number();
    $target_file = $target_dir.basename($_FILES["file"]["name"]);
    $uploadOk = 1;
    $ext = pathinfo($target_file,PATHINFO_EXTENSION);
    $newFileName = Kwed::h($logged_user->username).Kwed::random_number().".$ext";
    // $_FILES["file"]["size"];

    // Check if file already exists
    if (file_exists($target_file)) {
        $session->message("Sorry, file already exists.");
        Kwed::redirect_to(Kwed::url_for("/users/edit?id=".$id));
        $uploadOk = 0;
    }

     // Check file size -- Kept for 7Mb
    if ($_FILES["file"]["size"] > 3000000) {
        $session->message("Sorry, your file is too large, Maximum size is 1mb.");
        Kwed::redirect_to(Kwed::url_for("/users/edit?id=".$id));
        $uploadOk = 0;
    }

    // Allow certain file formats
    if($ext != "jpg" && $ext != "jpeg" && $ext != "png" && $ext != "gif") {
        $session->message("Sorry, only jpep, jpg, png & gif images are allowed.");
        Kwed::redirect_to(Kwed::url_for("/users/edit?id=".$id));
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        $session->message("Sorry, your file was not uploaded.");
        Kwed::redirect_to(Kwed::url_for("/users/edit?id=".$id));
    // if everything is ok, try to upload file
    } else {
        if (move_uploaded_file($_FILES["file"]["tmp_name"], "../images/profile/".$newFileName)) {

    $args['file'] = $newFileName;

    $admin->merge_attributes($args);

    $result = $admin->save();

    if ($result) {
        
     $session->message('Profile was Updated successfully.');

     Kwed::redirect_to(Kwed::url_for("/users/"));
    }

        } else {
            $session->message('Sorry, there was an error uploading your file.');
            Kwed::redirect_to(Kwed::url_for("/users/edit?id=".$id));
        }
    }



 }else {

  // Display the form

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
Edit User                                    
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
                                action="<?php print Kwed::h(get_current_path()."?id=".Kwed::h($admin->id)) ?>" method="POST" enctype="multipart/form-data">

                            <?php require_once 'formFields.php'; ?>

                                    <button class="btn btn-gradient-danger mb-4 mt-3" type="submit">Edit</button>
                                </form>   
                                    

   

                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div> <!-- end row -->
        

                    </div> <!-- container-fluid -->

                </div> <!-- content -->

<?php require_once SHARED_PATH.'/general_footer.php'; ?>