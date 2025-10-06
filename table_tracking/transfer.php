<?php require_once '../private/initialize.php';  ?>

<?php Mike::require_login(); ?>

<?php Role::allow('table_tracking'); ?>

<?php

// Get the transaction ID from URL
$id = $_GET['id'] ?? null;

if (!$id) {
    $session->message("Transaction ID is required");
    Mike::redirect_to(Mike::url_for("/table_tracking/"));
}

$transaction = TempTransaction::find_by_id($id);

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

// Check if bill has been printed
$sql = "SELECT * FROM bill WHERE tracking_code = '" . Mike::e($transaction->tracking_no) . "' ";
$result = $db->query($sql);

// if ($result && $result->num_rows >= 1) {
//     $session->message("You cannot transfer after bill has been printed.");
//     Mike::redirect_to(Mike::url_for("/table_tracking/"));
// }

if (Mike::is_post_request()) {
    $args = $_POST;
    
    // Validate input
    if (empty($args['destination'])) {
        $session->message("Please select a destination table");
        Mike::redirect_to(Mike::url_for("/table_tracking/transfer?id=" . Mike::h($id)));
    }
    
    if (empty($args['qty_to_transfer']) || $args['qty_to_transfer'] <= 0) {
        $session->message("Please enter a valid quantity to transfer");
        Mike::redirect_to(Mike::url_for("/table_tracking/transfer?id=" . Mike::h($id)));
    }
    
    if ($args['qty_to_transfer'] > $transaction->qty_sold) {
        $session->message("Transfer quantity cannot exceed available quantity");
        Mike::redirect_to(Mike::url_for("/table_tracking/transfer?id=" . Mike::h($id)));
    }

    $find_active_single = CustTable::find_active_single($args['destination']);

    if (!$find_active_single) {
        $session->message("The destination table is not active, please choose another table.");
        Mike::redirect_to(Mike::url_for("/table_tracking/transfer?id=" . Mike::h($id)));
    }

    // Get the destination table user
    $table_user = Admin::find_by_username($find_active_single->assigned_to);
    if (!$table_user) {
        $session->message("Destination table user not found");
        Mike::redirect_to(Mike::url_for("/table_tracking/transfer?id=" . Mike::h($id)));
    }

    try {
        // Start transaction
        $db->autocommit(false);
        
        if ($args['qty_to_transfer'] == $transaction->qty_sold) {
            // Transfer entire quantity - update existing record
            $sql = "UPDATE temp_transactions SET 
                    tracking_no = '" . Mike::e($find_active_single->tracking_no) . "', 
                    table_no = '" . Mike::e($find_active_single->table_no) . "', 
                    sold_by = '" . Mike::e($table_user->id) . "' 
                    WHERE id = '" . Mike::e($transaction->id) . "'";
            
            $result = $db->query($sql);
            
            if (!$result) {
                throw new Exception("Failed to update transaction: " . $db->error);
            }
            
        } elseif ($args['qty_to_transfer'] < $transaction->qty_sold) {
            // Partial transfer - update existing record and create new one
            $remaining = (int)$transaction->qty_sold - (int)$args['qty_to_transfer'];
            $total_amount = (float)$product->selling_price * $remaining;
            
            // Update existing record with remaining quantity
            $sql = "UPDATE temp_transactions SET 
                    qty_sold = '" . Mike::e($remaining) . "', 
                    total_amount = '" . Mike::e($total_amount) . "' 
                    WHERE id = '" . Mike::e($transaction->id) . "'";
            
            $result = $db->query($sql);
            
            if (!$result) {
                throw new Exception("Failed to update existing transaction: " . $db->error);
            }
            
            // Create new record for transferred quantity
            $transfer_amount = (float)$product->selling_price * (float)$args['qty_to_transfer'];
            
            $sql = "INSERT INTO temp_transactions 
                    (product_id, qty_sold, total_amount, sold_by, tracking_no, table_no, seen, served, sent, date_only, time_only) 
                    VALUES (
                        '" . Mike::e($product->id_number) . "', 
                        '" . Mike::e($args['qty_to_transfer']) . "', 
                        '" . Mike::e($transfer_amount) . "', 
                        '" . Mike::e($table_user->id) . "', 
                        '" . Mike::e($find_active_single->tracking_no) . "', 
                        '" . Mike::e($find_active_single->table_no) . "', 
                        '1', '1', '1', 
                        '" . Mike::e($date_only) . "', 
                        '" . Mike::e($time_only) . "'
                    )";
            
            $result = $db->query($sql);
            
            if (!$result) {
                throw new Exception("Failed to create transfer transaction: " . $db->error);
            }
        }

        // Log the transfer - ALWAYS log regardless of transfer type
        $transfer_type = ($args['qty_to_transfer'] == $transaction->qty_sold) ? 'Full Transfer' : 'Partial Transfer';
        $transfer_description = ($args['qty_to_transfer'] == $transaction->qty_sold) ? 
            "Full quantity ({$args['qty_to_transfer']}) transferred from Table {$transaction->table_no} to Table {$find_active_single->table_no}" :
            "Partial quantity ({$args['qty_to_transfer']}) transferred from Table {$transaction->table_no} to Table {$find_active_single->table_no}. Remaining: " . ($transaction->qty_sold - $args['qty_to_transfer']);

        $sql = "INSERT INTO transfer_report 
                (product_id, tracking_no, receiver_table, sender_table, user_id, date_only, time_only, qty, waiter_id) 
                VALUES (
                    '" . mysqli_real_escape_string($db, $transaction->product_id) . "', 
                    '" . mysqli_real_escape_string($db, $transaction->tracking_no) . "', 
                    '" . mysqli_real_escape_string($db, $find_active_single->table_no) . "', 
                    '" . mysqli_real_escape_string($db, $transaction->table_no) . "', 
                    '" . mysqli_real_escape_string($db, $logged_user->id) . "', 
                    '" . mysqli_real_escape_string($db, $date_only) . "', 
                    '" . mysqli_real_escape_string($db, $time_only) . "', 
                    '" . mysqli_real_escape_string($db, $args['qty_to_transfer']) . "', 
                    '" . mysqli_real_escape_string($db, $transaction->sold_by) . "'
                )";
        
        $result = $db->query($sql);
        
        if (!$result) {
            throw new Exception("Failed to log transfer: " . $db->error);
        }
        
        // Commit transaction
        $db->commit();
        $db->autocommit(true);
        
        $session->message("Item transferred successfully");
        Mike::redirect_to(Mike::url_for("/table_tracking/"));
        
    } catch (Exception $e) {
        // Rollback transaction on error
        $db->rollback();
        $db->autocommit(true);
        $session->message("Transfer failed: " . $e->getMessage());
        Mike::redirect_to(Mike::url_for("/table_tracking/transfer?id=" . Mike::h($id)));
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
                        <h4 class="page-title">Transfer Item</h4>
                    </div>
                </div>
            </div>
            <!-- end row -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-20">
                        <div class="card-body">

                            <form class="needs-validation" novalidate
                                action="<?php print Mike::h(get_current_path() . "?id=" . Mike::h($id)) ?>" method="POST">
                                <div class="form-row">
                                    <div class="col-md-6 mb-4">
                                        <label for="validationCustom01">Product Name</label>
                                        <input value="<?php print Mike::h($product->name) ?>" readonly type="text" class="form-control" id="validationCustom01">
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label for="validationCustom01">Available QTY</label>
                                        <input value="<?php print Mike::h($transaction->qty_sold) ?>" readonly type="number" class="form-control" id="validationCustom01">
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="col-md-6 mb-4">
                                        <label for="validationCustom01">Current Waiter</label>
                                        <input value="<?php print Mike::f($user->username) ?>" readonly type="text" class="form-control" id="validationCustom01">
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label for="validationCustom01">Current Table</label>
                                        <input value="<?php print Mike::h($transaction->table_no) ?>" readonly type="number" class="form-control" id="validationCustom01">
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="col-md-6 mb-4">
                                        <label for="qty_to_transfer">Qty To Transfer</label>
                                        <input value="<?php print Mike::h($transaction->qty_sold) ?>" 
                                               name="qty_to_transfer" 
                                               type="number" 
                                               class="form-control" 
                                               id="qty_to_transfer" 
                                               min="1" 
                                               max="<?php print Mike::h($transaction->qty_sold) ?>" 
                                               required>
                                        <div class="invalid-feedback">
                                            Please enter a valid quantity!
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div id="select" class="form-group mb-4">
                                            <label>Transfer Destination</label>
                                            <select required name="destination" class="custom-select" id="destination">
                                                <option value="" selected disabled>Choose destination table</option>
                                                <?php
                                                $table = CustTable::find_active();
                                                foreach ($table as $key):
                                                    if ($key->tracking_no == $transaction->tracking_no) {
                                                        continue;
                                                    }
                                                ?>
                                                    <option value="<?php print Mike::h($key->table_no) ?>">
                                                        Table <?php print Mike::h($key->table_no) ?>
                                                    </option>
                                                <?php endforeach ?>
                                            </select>
                                            <div class="invalid-feedback">
                                                Please select a destination table
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <button class="btn btn-gradient-danger mb-4 mt-3" type="submit">Transfer Item</button>
                                <a href="<?php print Mike::url_for("/table_tracking/") ?>" class="btn btn-secondary mb-4 mt-3">Cancel</a>
                            </form>

                        </div>
                    </div>
                </div> <!-- end col -->
            </div> <!-- end row -->

        </div> <!-- container-fluid -->

    </div> <!-- content -->

    <?php require_once SHARED_PATH . '/general_footer.php'; ?>
    <?php require_once SHARED_PATH . '/table_footer.php'; ?>

    <script>
    // Form validation
    (function() {
        'use strict';
        window.addEventListener('load', function() {
            var forms = document.getElementsByClassName('needs-validation');
            var validation = Array.prototype.filter.call(forms, function(form) {
                form.addEventListener('submit', function(event) {
                    if (form.checkValidity() === false) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        }, false);
    })();
    </script>