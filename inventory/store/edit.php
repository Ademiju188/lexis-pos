<?php 
    require_once '../../private/initialize.php'; 
    require_once("../../vendor/autoload.php");    
?>

<?php Kwed::require_login(); ?>

<?php Role::allow('store'); ?>

<?php


$id = $_GET['id'];

// print_r($args);

$store = Store::find_by_id($id);
$new_id_number = $store->id_number;
if (!$store) {


    $session->message("Product not found");
    Kwed::redirect_to(Kwed::url_for("/inventory/store/"));
}


if (Kwed::is_post_request()) {

    $args = $_POST['store'];
    // exit(json_encode($args));
    if (empty($_FILES['file']['name'])) {

        $args = $_POST['store'];

        $args['id_number'] = $new_id_number;

        $barcode = Mike::random_barcode();

        // if ( empty($args['id_number']) ) $args['id_number'] = $barcode;
    
        // Image name inside the barcode folder
        $barimage_dir = '../../assets/images/barcodes/'.$args['id_number']."  ".$args['name'].".png";
    
        // Image name inside the database
        $barimage = $args['id_number']."  ".$args['name'].".png";
        
        // Color of the generated barcode image
        $color = [0, 0, 0];
    
        $args['barcode_image'] = $barimage;
    
        $generator = new Picqer\Barcode\BarcodeGeneratorPNG();
        file_put_contents($barimage_dir, $generator->getBarcode($args['id_number'], $generator::TYPE_CODE_128, 3, 50, $color));    
    
        $args['file'] = $store->file;

        $store->merge_attributes($args);

        // foreach (Department::get() as $department) {
        //     if ((isset($department['store_update'])) && $department['store_update'] === '1') {
        //         $scc = Department::updateStoreItem(
        //             $department['host'],
        //             $department['username'], 
        //             $department['database'],
        //             $department['password'] ?? '', 
        //             $id,
        //             $args
        //         );
        //     }   
        // }

        $result = $store->save();

        if ($result) {

            $session->message("Product Updates  With Success");

            Kwed::redirect_to(Kwed::url_for("/inventory/store"));
        }

    }

    // =============  File Upload Code d  ===========================================
    $target_dir = "../../images/products/";
    // unlink($target_dir);

    // $_FILES["file"]["name"] = Kwed::random_number();
    $target_file = $target_dir . basename($_FILES["file"]["name"]);
    $uploadOk = 1;
    $ext = pathinfo($target_file, PATHINFO_EXTENSION);
    $newFileName = Kwed::h($logged_user->username) . Kwed::random_number() . ".$ext";
    // $_FILES["file"]["size"];

    // Check if file already exists and delete it
    if (file_exists($target_file)) {
        unlink($target_file); // Delete the existing file
    }

    // Check file size -- Kept for 7Mb
    if ($_FILES["file"]["size"] > 1000000) {
        $session->message("Sorry, your file is too large, Maximum size is 1mb.");
        Kwed::redirect_to(Kwed::url_for("/inventory/store/edit?id=" . $id));
        $uploadOk = 0;
    }

    // Allow certain file formats
    if ($ext != "jpg" && $ext != "jpeg" && $ext != "png" && $ext != "gif") {
        $session->message("Sorry, only jpep, jpg, png & gif images are allowed.");
        Kwed::redirect_to(Kwed::url_for("/inventory/store/edit?id=" . $id));
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        $session->message("Sorry, your file was not uploaded.");
        Kwed::redirect_to(Kwed::url_for("/inventory/store/edit?id=" . $id));
        // if everything is ok, try to upload file
    } else {
        if (move_uploaded_file($_FILES["file"]["tmp_name"], "../../images/products/" . $newFileName)) {

            $args = $_POST['store'];

            $args['file'] = $newFileName;

            $store->merge_attributes($args);

            $result = $store->save();

            foreach (Department::get() as $department) {
                if ((isset($department['store_update'])) && $department['store_update'] === '1') {
                    Department::updateStoreItem(
                        $department['host'], 
                        $department['username'], 
                        $department['database'],
                        $department['password'] ?? '', 
                        $id,
                        $args
                    );
                }
            }

            if ($result) {

                $session->message("Product Updates  With Success");

                Kwed::redirect_to(Kwed::url_for("/inventory/store"));
            }

        } else {
            $session->message('Sorry, there was an error uploading your file.');
            Kwed::redirect_to(Kwed::url_for("/inventory/store/edit?id=" . $id));
        }
    }



}


?>
<?php require_once SHARED_PATH . '/general_header.php'; ?>

<?php require_once SHARED_PATH . '/table_header.php'; ?>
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
                            Edit Product
                        </h4>
                    </div>
                </div>
            </div>
            <!-- end row -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-20">
                        <div class="card-body">
                            <?php echo Kwed::display_errors($store->errors); ?>
                            <form class="needs-validation"
                                action="<?php print Kwed::h(get_current_path() . "?id=" . Kwed::h($store->id)) ?>"
                                method="POST" enctype="multipart/form-data">

                                <?php require_once 'formFields.php'; ?>

                                <button class="btn btn-gradient-danger mb-4 mt-3" type="submit">Edit</button>
                            </form>




                        </div>
                    </div>
                </div> <!-- end col -->
            </div> <!-- end row -->


        </div> <!-- container-fluid -->

    </div> <!-- content -->

    <?php require_once SHARED_PATH . '/general_footer.php'; ?>