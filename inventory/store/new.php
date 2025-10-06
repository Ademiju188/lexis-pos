<?php
require_once '../../private/initialize.php';
require_once("../../vendor/autoload.php");

?>

<?php Kwed::require_login(); ?>

<?php Role::allow('store'); ?>

<?php

$get_args = $_GET;

$category = Category::find_by_id($get_args['id']);

$sub_category = SubCategory::find_by_id($get_args['sub_cat']);

if (!$category) {
    $session->message("Category not found");
    Kwed::redirect_to(Kwed::url_for("/inventory/category/"));
}

if (!$sub_category) {
    $session->message("Sub Category not found");
    Kwed::redirect_to(Kwed::url_for("/inventory/sub_category/"));
}

$new_id_number = generate_id_number();

function validateFutureDate(string $date): bool
{
    $expiresAt = strtotime($date);
    $today = strtotime(date('Y-m-d'));
    return $expiresAt > $today;
}

if (Kwed::is_post_request()) {

    $args = $_POST['store'];

    $barcode = Mike::random_barcode();
    
    $args['id_number'] = $new_id_number;

    // Image name inside the barcode folder
    $barimage_dir = '../../assets/images/barcodes/' . $args['id_number'] . "  " . $args['name'] . ".png";

    // Image name inside the database
    $barimage = $args['id_number'] . "  " . $args['name'] . ".png";

    // Color of the generated barcode image
    $color = [0, 0, 0];

    $args['cat_id'] = $category->id;

    $args['subcat_id'] = $sub_category->id;

    $args['barcode_image'] = $barimage;

    $generator = new Picqer\Barcode\BarcodeGeneratorPNG();
    file_put_contents($barimage_dir, $generator->getBarcode($args['id_number'], $generator::TYPE_CODE_128, 3, 50, $color));

    $args['cat_id'] = $category->id;

    $args['subcat_id'] = $sub_category->id;

    // if (!validateFutureDate($args['expires_at'])) {
    //     $session->message("Invalid: The expiration date must be a future date.");
    //     Kwed::redirect_to(Kwed::url_for("/inventory/store/new?id=" . $get_args['id'] . "&sub_cat=" . $get_args['sub_cat'] . ""));
    // }

    if (empty($_FILES['file']['name'])) {

        $args['file'] = NULL;

        $store = new Store($args);

        $result = $store->save();

        if ($result) {

            $new_id = $store->id;

            $store_arr = (array) $store;

            $store_arr['product_id'] = $store->id;

            $store_arr['qty'] = $args['stock_in'];

            $store_arr['destination'] = "Store";

            $report = new StoreInflow($store_arr);

            $result = $report->save();

            if ($result) {
                $session->message('Product created with success.');
                Kwed::redirect_to(Kwed::url_for("/inventory/store/"));
            }

        }
    } else {

        // =============  File Upload Code d  ===========================================

        $target_dir = "../../images/products/";

        // unlink($target_dir);

        // $_FILES["file"]["name"] = Kwed::random_number();

        $target_file = $target_dir . basename($_FILES["file"]["name"]);

        $uploadOk = 1;

        $ext = pathinfo($target_file, PATHINFO_EXTENSION);

        $newFileName = $username . Kwed::random_number() . ".$ext";

        // $_FILES["file"]["size"];

        // Check if file already exists

        if (file_exists($target_file)) {

            $session->message("Sorry, file already exists.");

            Kwed::redirect_to(Kwed::url_for("/inventory/store/new?id=" . $get_args['id'] . "&sub_cat=" . $get_args['sub_cat'] . ""));

            $uploadOk = 0;
        }



        // Check file size -- Kept for 7Mb

        if ($_FILES["file"]["size"] > 3000000) {

            $session->message("Sorry, your file is too large.");

            Kwed::redirect_to(Kwed::url_for("/inventory/store/new?id=" . $get_args['id'] . "&sub_cat=" . $get_args['sub_cat'] . ""));

            $uploadOk = 0;

        }

        // Allow certain file formats

        if ($ext != "jpg" && $ext != "jpeg" && $ext != "png" && $ext != "gif") {

            $session->message("Sorry, only wmv, mp4 & avi files are allowed.");

            Kwed::redirect_to(Kwed::url_for("/inventory/store/new?id=" . $get_args['id'] . "&sub_cat=" . $get_args['sub_cat'] . ""));

            $uploadOk = 0;

        }

        // Check if $uploadOk is set to 0 by an error

        if ($uploadOk == 0) {

            $session->message("Sorry, your file was not uploaded.");

            Kwed::redirect_to(Kwed::url_for("/inventory/store/new?id=" . $get_args['id'] . "&sub_cat=" . $get_args['sub_cat'] . ""));

            // if everything is ok, try to upload file

        } else {

            if (move_uploaded_file($_FILES["file"]["tmp_name"], "../../images/products/" . $newFileName)) {

                $args['file'] = $newFileName;

                $store = new Store($args);

                $result = $store->save();

                if ($result === true) {

                    $new_id = $store->id;

                    $session->message('Product uploaded successfully.');

                    Kwed::redirect_to(Kwed::url_for("/inventory/store"));
                }

            } else {
                // $session->message('Sorry, there was an error uploading your file.');
                Kwed::redirect_to(Kwed::url_for("/inventory/store/new?id=" . $get_args['id'] . "&sub_cat=" . $get_args['sub_cat'] . ""));
            }
        }
    }



} else {
    $store = new Store;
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
                            Create new product under <?php

                            print Kwed::f($category->name . " - " . $sub_category->name);

                            ?>
                        </h4>
                    </div>
                </div>
            </div>
            <!-- end row -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-20">
                        <div class="card-body">
                            <?php echo Kwed::display_errors($category->errors); ?>
                            <?php echo Kwed::display_errors($store->errors); ?>
                            <form class="needs-validation"
                                action="<?php print Kwed::h(get_current_path() . "?id=" . Kwed::h($category->id) . "&sub_cat=" . Kwed::h($sub_category->id)) ?>"
                                method="POST" enctype="multipart/form-data">

                                <?php require_once 'formFields.php'; ?>

                                <button class="btn btn-gradient-danger mb-4 mt-3" type="submit">Create</button>
                            </form>




                        </div>
                    </div>
                </div> <!-- end col -->
            </div> <!-- end row -->


        </div> <!-- container-fluid -->

    </div> <!-- content -->

    <?php require_once SHARED_PATH . '/general_footer.php'; ?>