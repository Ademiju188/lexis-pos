<?php require_once '../../private/initialize.php'; ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('category'); ?>

<?php


if (Kwed::is_post_request()) {

    $args = $_POST['category'];

    // print_r($args);
// die();

    $category = new Category($args);
    $result = $category->save();
    if ($result === true) {
        $new_id = $category->id;
        $session->message('Category created with success.');
        Kwed::redirect_to(Kwed::url_for("/inventory/category/"));
    } else {
        // $errors = $result;
    }
} else {
    $category = new Category;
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
                        <h4 class="page-title">New Category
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
                            <form class="needs-validation" action="<?php print Kwed::h(get_current_path()) ?>"
                                method="POST">
                                <div class="form-row">
                                    <div class="col-md-3 mb-4">
                                        <label for="validationCustom01">Name</label>
                                        <input value="<?php print Kwed::h($category->name) ?>" name="category[name]"
                                            type="text" class="form-control" id="validationCustom01" required>
                                        <div class="invalid-feedback">
                                            Please enter a category name!
                                        </div>
                                    </div>
                                </div>
                                <button class="btn btn-gradient-danger mb-4 mt-3" type="submit">Create</button>
                            </form>




                        </div>
                    </div>
                </div> <!-- end col -->
            </div> <!-- end row -->


        </div> <!-- container-fluid -->

    </div> <!-- content -->

    <?php require_once SHARED_PATH . '/general_footer.php'; ?>