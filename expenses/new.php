<?php  require_once '../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('new_expenses');?>

<?php 


 if (Kwed::is_post_request()) {

   $args = $_POST['expenses'];

// print_r($args);
// die();

   $expenses = new Expenses($args);
   $result = $expenses->save();
   if ($result === true) {
     $new_id = $expenses->id;
     $session->message('Expenses added with success.');
     Kwed::redirect_to(Kwed::url_for("/expenses/"));
   }else {
    // $errors = $result;
   }
 }
 else {
   $expenses = new Expenses;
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
                                    <h4 class="page-title">Create New Expenses</h4>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->

                        <div class="row">
                            <div class="col-12">
                                <div class="card m-b-20">
                                    <div class="card-body">
            <?php echo Kwed::display_errors($expenses->errors); ?>                                   
                    <form class="needs-validation"  
                    action="<?php print Kwed::h(get_current_path()) ?>" method="POST">                               
                    <div class="form-row">                                        

                    <div class="col-md-6 mb-4">
                        <label for="validationCustom01">Given To</label>
                        <input value="<?php print Kwed::h($expenses->money_to) ?>" name="expenses[money_to]" type="text" class="form-control" id="validationCustom01"  required>
                        <div class="invalid-feedback">
                            Please enter a who the money was given to
                        </div>
                    </div> 


                    <div class="col-md-6 mb-4">
                        <label for="validationCustomUsername">Amount</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text" id="inputGroupPrepend"><?php print NAIRA ?></span>
                            </div>
                            <input value="<?php print Kwed::h($expenses->amount) ?>" name="expenses[amount]" type="number" class="form-control" id="validationCustomUsername" placeholder="" aria-describedby="inputGroupPrepend" required>
                            <div class="invalid-feedback">
                                Please enter a valid Amount.
                            </div>
                        </div>
                    </div>                                               

                </div>

                <div class="form-row "> 

                    <div class="form-group col-12"> 

                        <label>Expenses Description</label>

                            <textarea name="expenses[reason]" required class="form-control" rows="4"><?php print Kwed::h($expenses->reason) ?></textarea>

                        <div class="invalid-feedback">
                            Please enter the expenses description.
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

<?php require_once SHARED_PATH.'/general_footer.php'; ?>