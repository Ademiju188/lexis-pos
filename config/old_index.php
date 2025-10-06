<?php  require_once '../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('config_app');?>

<?php 


$site = Site::find_by_id(1);

if (!$site) {
    
    $session->message("There was a problem");

    Kwed::redirect_to(Kwed::url_for("/config/"));

}

?>

<?php

  if (Kwed::is_post_request()) {


    // =============  File Upload Code d  ===========================================
    $target_dir = "../images/logos/";
    // unlink($target_dir);

    // $_FILES["file"]["name"] = Kwed::random_number();
    $target_file = $target_dir.basename($_FILES["file"]["name"]);
    $uploadOk = 1;
    $ext = pathinfo($target_file,PATHINFO_EXTENSION);
    $newFileName = Kwed::random_number().".$ext";
    // $_FILES["file"]["size"];

    // Check if file already exists
    if (file_exists($target_file)) {
        $session->message("Sorry, file already exists.");
        Kwed::redirect_to(Kwed::url_for("/config/"));
        $uploadOk = 0;
    }

     // Check file size -- Kept for 7Mb
    if ($_FILES["file"]["size"] > 1000000) {
        $session->message("Sorry, your file is too large, Maximum size is 1mb.");
        Kwed::redirect_to(Kwed::url_for("/config/"));
        $uploadOk = 0;
    }

    // Allow certain file formats
    if($ext != "jpg" && $ext != "jpeg" && $ext != "png" && $ext != "gif") {
        $session->message("Sorry, only jpep, jpg, png & gif images are allowed.");
        Kwed::redirect_to(Kwed::url_for("/config/"));
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        $session->message("Sorry, your file was not uploaded.");
        Kwed::redirect_to(Kwed::url_for("/config/"));
    // if everything is ok, try to upload file
    } else {
        if (move_uploaded_file($_FILES["file"]["tmp_name"], "../images/logos/".$newFileName)) {

        $args = $_POST['site'];

       $args['logo'] = $newFileName;

       // print_r($args);


  $site->merge_attributes($args); //This will have the form Values not the Database Values Anymore..

  $result = $site->save();

       if ($result === true) {

         $session->message('Picture Updated With Success.');
         Kwed::redirect_to(Kwed::url_for("/config/"));


       }

        } else {
            $session->message('Sorry, there was an error uploading your file.');
            Kwed::redirect_to(Kwed::url_for("/config/"));
        }
    }

}else {
   // Do Nothing..
 }


    ?>


<?php require_once SHARED_PATH.'/general_header.php'; ?>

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
                            <h4>Update Company Infomation</h4>
                        </div>                 
                    </div>
                </div>
                <div class="widget-content widget-content-area">                         


            <?php echo Kwed::display_errors($site->errors); ?>                                   
                    <form class="needs-validation"  
                    action="<?php print Kwed::h(get_current_path()) ?>" method="POST" enctype="multipart/form-data">
                        <div class="form-row">
                            <div class="col-md-6 mb-4">
                                <label for="validationCustom01">Site name</label>
                                <input value="<?php print Kwed::h($site->company_name) ?>" name="site[company_name]" type="text" class="form-control" id="validationCustom01"  required>
                                <div class="invalid-feedback">
                                    Please enter a site name!
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label for="validationCustomUsername">Phone</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="inputGroupPrepend">+234</span>
                                    </div>
                                    <input value="<?php print Kwed::h($site->phone) ?>" name="site[phone]" type="number" class="form-control" id="validationCustomUsername" placeholder="Phone" aria-describedby="inputGroupPrepend" required>
                                    <div class="invalid-feedback">
                                        Please enter a valid phone number.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                                                                  

                    <div class="col-md-12 mb-4">
                        <label for="validationCustom01">Address </label>
                        <input value="<?php print Kwed::h($site->company_address) ?>" name="site[company_address]" type="text" class="form-control" id="validationCustom01"  >
                        <div class="invalid-feedback">
                            Please enter Company Address
                        </div>
                    </div>  

                    <div class="col-md-12">
                        
                <label for="upload_logo" class="btn btn-info">Upload Logo</label>

                <input class="d-none" type="file" name="file" id="upload_logo">

                    </div>                  
                        </div>                                    


                        <button class="btn btn-gradient-danger mb-4 mt-3" type="submit">Update</button>
                    </form>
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