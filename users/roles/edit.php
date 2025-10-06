<?php  require_once '../../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('create_user');?>

<?php $id = $_GET['id'] ?? ''; ?>

<?php $user = Role::find_by_id($id) ?>

<?php 

if (!$user) {
    
    $session->message("Rank Not found");
    Kwed::redirect_to(Kwed::url_for("/users/roles"));
}

if (Kwed::is_post_request()) {
  
  $args = $_POST['roles'];

  // print_r($args);

  // die();


  $user->merge_attributes($args);

  $result = $user->save();

  if ($result) {
    
    $session->message("Priviledge Updated With Success");
    Kwed::redirect_to(Kwed::url_for("/users/roles"));
  }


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
                                    <h4 class="page-title">Roles / Priviledges
</h4>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->

                        <div class="row">
                            <div class="col-12">
                                <div class="card m-b-20">
                                    <div class="card-body">
     
<form action="<?php print Kwed::h(get_current_path()."?id=".Kwed::e($user->id)) ?>" method="POST">
<div class="row">
<div class="col-sm-3">
  <div class="form-group form-check">
    <input value="0" name="roles[dashboard]" type="hidden" class="form-check-input"> 
    <input id="dashboard_a" name="roles[dashboard]" value="1" type="checkbox" class="form-check-input"

      <?php if ($user->dashboard == '1'): ?>
                            checked
      <?php endif ?>

    >
    <label class="form-check-label" for="dashboard_a" >Dashboard</label>
  </div>
</div>

<div class="col-sm-3">
  <div class="form-group form-check">
    <input value="0" name="roles[waiter_sales]" type="hidden" class="form-check-input"> 
    <input id="waiter_sales" name="roles[waiter_sales]" value="1" type="checkbox" class="form-check-input"

      <?php if ($user->waiter_sales == '1'): ?>
                            checked
      <?php endif ?>

    >
    <label class="form-check-label" for="waiter_sales" >Waiter Sales Board</label>
  </div>
</div>

<div class="col-sm-3">
  <div class="form-group form-check">
    <input value="0" name="roles[bar_sales]" type="hidden" class="form-check-input"> 
    <input id="bar_sales" name="roles[bar_sales]" value="1" type="checkbox" class="form-check-input"

      <?php if ($user->bar_sales == '1'): ?>
                            checked
      <?php endif ?>

    >
    <label class="form-check-label" for="bar_sales" >Bar Served Report</label>
  </div>
</div>



<div class="col-sm-3">
  <div class="form-group form-check">
    <input value="0" name="roles[kitchen_sales]" type="hidden" class="form-check-input"> 
    <input id="kitchen_sales" name="roles[kitchen_sales]" value="1" type="checkbox" class="form-check-input"

      <?php if ($user->kitchen_sales == '1'): ?>
                            checked
      <?php endif ?>

    >
    <label class="form-check-label" for="kitchen_sales" >Kitchen Served Report</label>
  </div>
</div>



<div class="col-sm-3">
  <div class="form-group form-check">
    <input value="0" name="roles[sales_analysis]" type="hidden" class="form-check-input"> 
    <input id="sales_analysis" name="roles[sales_analysis]" value="1" type="checkbox" class="form-check-input"

      <?php if ($user->sales_analysis == '1'): ?>
                            checked
      <?php endif ?>

    >
    <label class="form-check-label" for="sales_analysis" >Sales Analysis</label>
  </div>
</div>

<div class="col-sm-3">
  <div class="form-group form-check">
    <input value="0" name="roles[business_expenses]" type="hidden" class="form-check-input"> 
    <input id="business_expenses" name="roles[business_expenses]" value="1" type="checkbox" class="form-check-input"

      <?php if ($user->business_expenses == '1'): ?>
                            checked
      <?php endif ?>

    >
    <label class="form-check-label" for="business_expenses" >Business Expenses</label>
  </div>
</div>

<div class="col-sm-3">
  <div class="form-group form-check">
    <input value="0" name="roles[voided_items]" type="hidden" class="form-check-input"> 
    <input id="voided_items" name="roles[voided_items]" value="1" type="checkbox" class="form-check-input"

      <?php if ($user->voided_items == '1'): ?>
                            checked
      <?php endif ?>

    >
    <label class="form-check-label" for="voided_items" >Voided Items</label>
  </div>
</div>
<div class="col-sm-3">
  <div class="form-group form-check">
    <input value="0" name="roles[sales_by_item]" type="hidden" class="form-check-input"> 
    <input id="sales_by_item" name="roles[sales_by_item]" value="1" type="checkbox" class="form-check-input"

      <?php if ($user->sales_by_item == '1'): ?>
                            checked
      <?php endif ?>

    >
    <label class="form-check-label" for="sales_by_item" >Sales by item</label>
  </div>
</div>

<div class="col-sm-3">
  <div class="form-group form-check">
    <input value="0" name="roles[store_open_close]" type="hidden" class="form-check-input"> 
    <input id="store_open_close" name="roles[store_open_close]" value="1" type="checkbox" class="form-check-input"

      <?php if ($user->store_open_close == '1'): ?>
                            checked
      <?php endif ?>

    >
    <label class="form-check-label" for="store_open_close" >Store open & close</label>
  </div>
</div>

<div class="col-sm-3">
  <div class="form-group form-check">
    <input value="0" name="roles[store_inflow]" type="hidden" class="form-check-input"> 
    <input id="store_inflow" name="roles[store_inflow]" value="1" type="checkbox" class="form-check-input"

      <?php if ($user->store_inflow == '1'): ?>
                            checked
      <?php endif ?>

    >
    <label class="form-check-label" for="store_inflow" >Store Inflow</label>
  </div>
</div>


<div class="col-sm-3">
  <div class="form-group form-check">
    <input value="0" name="roles[store_outflow]" type="hidden" class="form-check-input"> 
    <input id="store_outflow" name="roles[store_outflow]" value="1" type="checkbox" class="form-check-input"

      <?php if ($user->store_outflow == '1'): ?>
                            checked
      <?php endif ?>

    >
    <label class="form-check-label" for="store_outflow" >Store Outflow</label>
  </div>
</div>

<div class="col-sm-3">
  <div class="form-group form-check">
    <input value="0" name="roles[store_level]" type="hidden" class="form-check-input"> 
    <input id="store_level" name="roles[store_level]" value="1" type="checkbox" class="form-check-input"

      <?php if ($user->store_level == '1'): ?>
                            checked
      <?php endif ?>

    >
    <label class="form-check-label" for="store_level" >Store Level</label>
  </div>
</div>


<div class="col-sm-3">
  <div class="form-group form-check">
    <input value="0" name="roles[table_tracking]" type="hidden" class="form-check-input"> 
    <input id="table_tracking" name="roles[table_tracking]" value="1" type="checkbox" class="form-check-input"

      <?php if ($user->table_tracking == '1'): ?>
                            checked
      <?php endif ?>

    >
    <label class="form-check-label" for="table_tracking" >Table Tracking</label>
  </div>
</div>


<div class="col-sm-3">
  <div class="form-group form-check">
    <input value="0" name="roles[table_tracking_history]" type="hidden" class="form-check-input"> 
    <input id="table_history" name="roles[table_tracking_history]" value="1" type="checkbox" class="form-check-input"

 php     <?php if ($user->table_tracking_history == '1'): ?>
                            checked
      <?php endif ?>

    >
    <label class="form-check-label" for="table_history" >Table History</label>
  </div>
</div>

<div class="col-sm-3">
  <div class="form-group form-check">
    <input value="0" name="roles[category]" type="hidden" class="form-check-input"> 
    <input id="category" name="roles[category]" value="1" type="checkbox" class="form-check-input"

      <?php if ($user->category == '1'): ?>
                            checked
      <?php endif ?>

    >
    <label class="form-check-label" for="category" >Category</label>
  </div>
</div>

<div class="col-sm-3">
  <div class="form-group form-check">
    <input value="0" name="roles[sub_category]" type="hidden" class="form-check-input"> 
    <input id="sub_category" name="roles[sub_category]" value="1" type="checkbox" class="form-check-input"

      <?php if ($user->sub_category == '1'): ?>
                            checked
      <?php endif ?>

    >
    <label class="form-check-label" for="sub_category" >Sub Category</label>
  </div>
</div>

<div class="col-sm-3">
  <div class="form-group form-check">
    <input value="0" name="roles[shop]" type="hidden" class="form-check-input"> 
    <input id="shop" name="roles[shop]" value="1" type="checkbox" class="form-check-input"

      <?php if ($user->shop == '1'): ?>
                            checked
      <?php endif ?>

    >
    <label class="form-check-label" for="shop" >Shop</label>
  </div>
</div>

<div class="col-sm-3">
  <div class="form-group form-check">
    <input value="0" name="roles[store]" type="hidden" class="form-check-input"> 
    <input id="store" name="roles[store]" value="1" type="checkbox" class="form-check-input"

      <?php if ($user->store == '1'): ?>
                            checked
      <?php endif ?>

    >
    <label class="form-check-label" for="store" >Store</label>
  </div>
</div>

<div class="col-sm-3">
  <div class="form-group form-check">
    <input value="0" name="roles[bill]" type="hidden" class="form-check-input"> 
    <input id="bill" name="roles[bill]" value="1" type="checkbox" class="form-check-input"

      <?php if ($user->bill == '1'): ?>
                            checked
      <?php endif ?>

    >
    <label class="form-check-label" for="bill" >Bill</label>
  </div>
</div>

<div class="col-sm-3">
  <div class="form-group form-check">
    <input value="0" name="roles[receipt]" type="hidden" class="form-check-input"> 
    <input id="receipt" name="roles[receipt]" value="1" type="checkbox" class="form-check-input"

      <?php if ($user->receipt == '1'): ?>
                            checked
      <?php endif ?>

    >
    <label class="form-check-label" for="receipt" >Receipt</label>
  </div>
</div>

<div class="col-sm-3">
  <div class="form-group form-check">
    <input value="0" name="roles[receive_cash]" type="hidden" class="form-check-input"> 
    <input id="receive_cash" name="roles[receive_cash]" value="1" type="checkbox" class="form-check-input"

      <?php if ($user->receive_cash == '1'): ?>
                            checked
      <?php endif ?>

    >
    <label class="form-check-label" for="receive_cash" >Receive Cash</label>
  </div>
</div>

<div class="col-sm-3">
  <div class="form-group form-check">
    <input value="0" name="roles[debtors]" type="hidden" class="form-check-input"> 
    <input id="debtors" name="roles[debtors]" value="1" type="checkbox" class="form-check-input"

      <?php if ($user->debtors == '1'): ?>
                            checked
      <?php endif ?>

    >
    <label class="form-check-label" for="debtors" >Debtors</label>
  </div>
</div>

<div class="col-sm-3">
  <div class="form-group form-check">
    <input value="0" name="roles[new_expenses]" type="hidden" class="form-check-input"> 
    <input id="new_expenses" name="roles[new_expenses]" value="1" type="checkbox" class="form-check-input"

      <?php if ($user->new_expenses == '1'): ?>
                            checked
      <?php endif ?>

    >
    <label class="form-check-label" for="new_expenses" >Add Expenses</label>
  </div>
</div>

<div class="col-sm-3">
  <div class="form-group form-check">
    <input value="0" name="roles[all_expenses]" type="hidden" class="form-check-input"> 
    <input id="all_expenses" name="roles[all_expenses]" value="1" type="checkbox" class="form-check-input"

      <?php if ($user->all_expenses == '1'): ?>
                            checked
      <?php endif ?>

    >
    <label class="form-check-label" for="all_expenses" >View Expenses</label>
  </div>
</div>

<?php if ($logged_user->rank == "Admin"): ?>
  
<div class="col-sm-3">
  <div class="form-group form-check">
    <input value="0" name="roles[create_user]" type="hidden" class="form-check-input"> 
    <input id="create_user" name="roles[create_user]" value="1" type="checkbox" class="form-check-input"

      <?php if ($user->create_user == '1'): ?>
                            checked
      <?php endif ?>

    >
    <label class="form-check-label" for="create_user" >Manage User</label>
  </div>
</div>

<?php endif; ?>

<div class="col-sm-3">
  <div class="form-group form-check">
    <input value="0" name="roles[config_app]" type="hidden" class="form-check-input"> 
    <input id="config_app" name="roles[config_app]" value="1" type="checkbox" class="form-check-input"

      <?php if ($user->config_app == '1'): ?>
                            checked
      <?php endif ?>

    >
    <label class="form-check-label" for="config_app" >Config App</label>
  </div>
</div>

<div class="col-sm-3">
  <div class="form-group form-check">
    <input value="0" name="roles[end_day]" type="hidden" class="form-check-input"> 
    <input id="end_day" name="roles[end_day]" value="1" type="checkbox" class="form-check-input"

      <?php if ($user->end_day == '1'): ?>
                            checked
      <?php endif ?>

    >
    <label class="form-check-label" for="end_day" >End Day</label>
  </div>
</div>

</div>

<div>
    
    <button class="btn btn-danger" type="submit">Update</button>

</div>
</form>

                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div> <!-- end row -->
        

                    </div> <!-- container-fluid -->

                </div> <!-- content -->

<?php require_once SHARED_PATH.'/general_footer.php'; ?>
<?php require_once SHARED_PATH.'/table_footer.php'; ?>
