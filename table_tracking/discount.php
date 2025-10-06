<?php  require_once '../private/initialize.php';  ?>

<?php Mike::require_login(); ?>

<?php Role::allow('table_tracking');?>

<?php 


$tracking_no = $_GET['tracking_no'];

$transaction = TempTransaction::find_by_tracking_no($tracking_no);

$product = Store::find_by_idnumber($transaction->product_id);

$user = Admin::find_by_id($transaction->sold_by);

$sum_total = TempTransaction::sum_transaction($transaction->tracking_no);

if (!$transaction) {
    

    $session->message("Transaction not found");
    Mike::redirect_to(Mike::url_for("/table_tracking/"));
}

  $sql = "SELECT * FROM discount ";
  $sql .= "WHERE tracking_no = '".Mike::e($transaction->tracking_no)."' ";

  // print $sql;
  $result_discount = $db->query($sql);

  if ($result_discount->num_rows >= 1) {
    
    $session->message("Discount already added to this table");

    Mike::redirect_to(Mike::url_for("/table_tracking/"));

  }

?>

<?php 



 if (Mike::is_post_request()) {


    $discount = (float)$_POST['amount'] ?? 0;

    if ($discount >= $sum_total['total_amount']) {

   $session->message("Enter a valid discount");

    Mike::redirect_to(Mike::url_for("/table_tracking/"));
    }

  if ($discount != "") {

  // $sql = "SELECT * FROM discount ";
  // $sql .= "WHERE tracking_no = '".mysqli_real_escape_string($db,$transaction->tracking_no)."' ";
  // $count_discount = mysqli_query($db,$sql);

  // if (mysqli_num_rows($count_discount) >= 1) {
  //   $sql = "UPDATE discount SET ";
  //   $sql .="amount = '".mysqli_real_escape_string($db,$discount)."' ";
  //   mysqli_query($sql);
  // }else{
    $sql ="INSERT INTO  discount  (user_id,  amount,  tracking_no, date_only, time_only,waiter_id) " ;
    $sql .="VALUES( ";
    $sql .="'".mysqli_real_escape_string($db,$logged_user->id)."', ";
    $sql .="'".mysqli_real_escape_string($db,$discount)."', ";
    $sql .="'".mysqli_real_escape_string($db,$transaction->tracking_no)."', ";
    $sql .="'".mysqli_real_escape_string($db,$date_only)."', ";
    $sql .="'".mysqli_real_escape_string($db,$time_only)."', ";
    $sql .="'".mysqli_real_escape_string($db,$transaction->sold_by)."' ";
    $sql .=") ";

    // print $sql;
    $result = mysqli_query($db,$sql);
  // }          

  if ($result === TRUE) {

    $session->message("Discount Added With Success");
    Mike::redirect_to(Mike::url_for("/table_tracking/"));
  }
  }else{
    //Do Nothing;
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
<table class="table table-bordered">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Product Name</th>
      <th scope="col">QTY</th>
      <th scope="col">Amount</th>
      <th scope="col">Time</th>
    </tr>
  </thead>
  <tbody>

<?php


$i = 1;

$to_void = TempTransaction::find_by_tracking_all($tracking_no);
 foreach ($to_void as $key):

$product = Store::find_by_idnumber($key->product_id);

  ?>    
    <tr>
      <th scope="row"><?php print $i++ ?></th>
      <td><?php print Mike::h($product->name) ?></td>
      <td><?php print Mike::h($key->qty_sold) ?></td>
      <td><?php print NAIRA. Mike::h(number_format($key->total_amount,2)) ?></td>
      <td>
        

        <?php 
            print Mike::h($key->time_only);
          ?>   


      </td>
    </tr>
<?php endforeach; ?>
  </tbody>
</table>


            <form class="needs-validation" novalidate 
            action="<?php print Mike::h(get_current_path()."?tracking_no=".Mike::h($transaction->tracking_no)) ?>" method="POST">

            
            <div class="form-row">
                    <div class="col-md-4 mb-4">
                        <label for="validationCustom01">Waiter Name</label>
                        <input value="<?php print Mike::f($user->username) ?>" readonly type="text" class="form-control" id="validationCustom01"  >                        
                    </div>

                <div class="col-md-4 mb-4">
                        <label for="validationCustom01">Table NO</label>
                        <input value="<?php print Mike::h($transaction->table_no) ?>" readonly type="number" class="form-control" id="validationCustom01"  >                        
                    </div>  

                <div class="col-md-4 mb-4">
                        <label for="validationCustom01">Total Amount</label>
                        <input value="<?php print Mike::h($sum_total['total_amount']) ?>" readonly type="number" class="form-control" id="validationCustom01"  >                        
                </div>  
                                                                                         
                <div class="col-md-4 mb-2">
                  
                  <label>Discount Amount</label>
                   <input required name="amount"  type="number" class="form-control" id="validationCustom01"  >

                </div>

                </div>   
                       

                <div><small class="text-danger">This action cannot be undone</small></div>
                <button class="btn btn-gradient-danger mb-4 mt-3" type="submit">Apply</button>

            </form>   
                                    

   

                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div> <!-- end row -->
        

                    </div> <!-- container-fluid -->

                </div> <!-- content -->

<?php require_once SHARED_PATH.'/general_footer.php'; ?>