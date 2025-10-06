<?php  require_once '../../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('sub_category');?>

<?php 


 if (Kwed::is_post_request()) {

   $args = $_POST['sub_category'];

// print_r($args);
// die();

   $sub_category = new SubCategory($args);
   $result = $sub_category->save();
   if ($result === true) {
     $new_id = $sub_category->id;
     $session->message('Stock Sub Category  created with success.');
     Kwed::redirect_to(Kwed::url_for("/inventory/sub_category/"));
   }else {
    // $errors = $result;
   }
 }
 else {
   $sub_category = new SubCategory;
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
                            <?php echo Kwed::display_errors($sub_category->errors); ?>                                   
                                <form class="needs-validation"  
                                action="<?php print Kwed::h(get_current_path()) ?>" method="POST">
                                    <div class="form-row">
                                        <div class="col-md-6 mb-4">
                                            <label for="validationCustom01">Name</label>
                                            <input value="<?php print Kwed::h($sub_category->name) ?>" name="sub_category[name]" type="text" class="form-control" id="validationCustom01"  required>
                                            <div class="invalid-feedback">
                                                Please enter a sub category name!
                                            </div>
                                        </div>

                            <div class="col-md-6">
                                <div id="select" class="form-group mb-4">
                                    <label>Category</label>
                                    <select required name="sub_category[cat_id]" class="custom-select" required>

                            <option value="" selected disabled>Choose</option>
            
                            <?php foreach (Category::find_all() as $key): ?>
                                <option value="<?php print Kwed::h($key->id) ?>">
                                    <?php print Kwed::h($key->name) ?></option>
                            <?php endforeach ?>

                            </select>
                            <div class="valid-feedback">Category Selected</div>
                            <div class="invalid-feedback">
                                Please Select the field
                            </div>
                        </div>
                    </div>                                        
                                    </div>  

                                    <div class="form-row">
                                        <div class="col-md-6 mb-4">
                                            <label for="validationCustom01">Color Code Ex. #3c8dbc;</label>
                                            <input value="<?php print Kwed::h($sub_category->color) ?>" name="sub_category[color]" type="text" class="form-control" id="validationCustom01" >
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

<?php require_once SHARED_PATH.'/general_footer.php'; ?>