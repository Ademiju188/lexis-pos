<?php  require_once '../private/initialize.php';  ?>

<?php Mike::require_login(); ?>

<?php Role::allow('table_tracking');?>

<?php 


$tracking_no = $_GET['tracking_no'] ?? null;

if (!$tracking_no) {
    $session->message("Tracking number is required");
    Mike::redirect_to(Mike::url_for("/table_tracking/"));
}

$transaction = TempTransaction::find_by_tracking_no($tracking_no);

if (!$transaction) {
    $session->message("Transaction not found");
    Mike::redirect_to(Mike::url_for("/table_tracking/"));
}

$product = Store::find_by_idnumber($transaction->product_id);
$user = Admin::find_by_id($transaction->sold_by);

if (!$product) {
    $session->message("Product not found");
    Mike::redirect_to(Mike::url_for("/table_tracking/"));
}

if (!$user) {
    $session->message("User not found");
    Mike::redirect_to(Mike::url_for("/table_tracking/"));
}

$sql = "SELECT * FROM bill WHERE tracking_code = '".Mike::e($transaction->tracking_no)."' ";

$result = $db->query($sql);

// if ($result->num_rows >= 1) {

//     $session->message("You can not transfer after receipt has been printed.");
//     Mike::redirect_to(Mike::url_for("/table_tracking/"));  

// }



?>

<?php 



if (Mike::is_post_request()) {
    $destination = $_POST['destination'] ?? null;

    if (!$destination) {
        $session->message("Please select a destination table");
        Mike::redirect_to(Mike::url_for("/table_tracking/transfer_all?tracking_no=" . Mike::h($tracking_no)));
    }

    $find_active_single = CustTable::find_active_single($destination);

    if (!$find_active_single) {
        $session->message("The destination table is not active, please choose another table.");
        Mike::redirect_to(Mike::url_for("/table_tracking/transfer_all?tracking_no=" . Mike::h($tracking_no)));
    }

    try {
        // Start transaction
        $db->autocommit(false);
        
        // Get all items to be transferred
        $items_to_transfer = TempTransaction::find_by_tracking_all($tracking_no);
        
        if (empty($items_to_transfer)) {
            throw new Exception("No items found to transfer");
        }

        // Update all items
        $sql = "UPDATE temp_transactions SET 
                tracking_no = '" . Mike::e($find_active_single->tracking_no) . "', 
                table_no = '" . Mike::e($find_active_single->table_no) . "' 
                WHERE tracking_no = '" . Mike::e($tracking_no) . "'";

        $result = $db->query($sql);

        if (!$result) {
            throw new Exception("Failed to transfer items: " . $db->error);
        }

        // Log each individual item transfer
        foreach ($items_to_transfer as $item) {
            $product = Store::find_by_idnumber($item->product_id);
            $product_name = $product ? $product->name : 'Unknown Product';
            
            $sql = "INSERT INTO transfer_report 
                    (product_id, tracking_no, receiver_table, sender_table, user_id, date_only, time_only, qty, waiter_id) 
                    VALUES (
                        '" . mysqli_real_escape_string($db, $item->product_id) . "', 
                        '" . mysqli_real_escape_string($db, $tracking_no) . "', 
                        '" . mysqli_real_escape_string($db, $find_active_single->table_no) . "', 
                        '" . mysqli_real_escape_string($db, $transaction->table_no) . "', 
                        '" . mysqli_real_escape_string($db, $logged_user->id) . "', 
                        '" . mysqli_real_escape_string($db, $date_only) . "', 
                        '" . mysqli_real_escape_string($db, $time_only) . "', 
                        '" . mysqli_real_escape_string($db, $item->qty_sold) . "', 
                        '" . mysqli_real_escape_string($db, $item->sold_by) . "'
                    )";
            
            $result = $db->query($sql);
            
            if (!$result) {
                throw new Exception("Failed to log transfer for product {$product_name}: " . $db->error);
            }
        }
        
        // Commit transaction
        $db->commit();
        $db->autocommit(true);
        
        $session->message("All items transferred successfully");
        Mike::redirect_to(Mike::url_for("/table_tracking/"));
        
    } catch (Exception $e) {
        // Rollback transaction on error
        $db->rollback();
        $db->autocommit(true);
        $session->message("Transfer failed: " . $e->getMessage());
        Mike::redirect_to(Mike::url_for("/table_tracking/transfer_all?tracking_no=" . Mike::h($tracking_no)));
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
                                    <h4 class="page-title">Transfer All Items  From Table (<?php print Mike::h($transaction->table_no) ?>)</h4>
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
      <th scope="row"> 

        <?php print $i++; ?>
</th>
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
  
    <div class="form-group col-4">
    <label for="exampleFormControlSelect1">Tranfer Destination</label>
    <select name="destination" class="form-control" id="exampleFormControlSelect1">

      <?php 

      $table =  CustTable::find_active();

      foreach ($table as $key): 

        if ($key->tracking_no == $transaction->tracking_no) { continue; }

        ?>
      
      <option value="<?php print Mike::h($key->table_no) ?>"><?php print Mike::h($key->table_no) ?></option>
        
      <?php endforeach ?>
    </select>
  </div>

</div>            

<button class="btn btn-success">Transfer</button>

</form> 
                                    

   

                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div> <!-- end row -->
        

                    </div> <!-- container-fluid -->

                </div> <!-- content -->

<?php require_once SHARED_PATH.'/general_footer.php'; ?>