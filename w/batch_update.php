<?php
require_once '../private/initialize.php';

Mike::require_login();
Mike::is_waiter();

if (!Mike::is_post_request()) {
    die(json_encode(['error' => 'Invalid request method']));
}

try {
    $args = $_POST;

    // Validate required fields
    if (empty($args['track_no']) || empty($args['changes'])) {
        throw new Exception('Missing required parameters');
    }

    // Check table exists and user permissions
    $transaction = TempTransaction::find_by_tracking_no($args['track_no']);
    if (!$transaction) {
        throw new Exception('Transaction not found');
    }

    if ($transaction->sold_by != $logged_user->id) {
        throw new Exception("You cannot modify someone else's order");
    }

    // Process each change
    foreach ($args['changes'] as $id => $changes) {
        $quantity = (float) $changes['qty'];
        $price = (float) $changes['price'];
        $id = (float) $changes['id'];

        if ($quantity <= 0) {
            continue; // Skip invalid quantities
        }

        // Get the existing transaction
        $transaction = TempTransaction::find_by_id($id);
        if (!$transaction || $transaction->tracking_no != $args['track_no']) {
            continue; // Skip invalid transactions
        }

        // Get product info
        $product = Shop::find_by_idnumb($transaction->product_id);
        if (!$product || $quantity > $product->stock_in) {
            continue; // Skip invalid products or quantities
        }

        $find_store = Store::find_by_idnumb($product->id_number);
        if (!$find_store) {
            continue;
        }

        // Calculate amounts

        $sellingPrice = $price;

        $total_amount = (float) $sellingPrice * $quantity;

        $profit = ((float) $sellingPrice - (float) $find_store->cost_price) * $quantity;
        

        // // Update the transaction
        $sql = "UPDATE temp_transactions SET 
                `qty_sold` = '" . Mike::e($quantity) . "', 
                `total_amount` = '" . Mike::e($total_amount) . "', 
                `profit` = '" . Mike::e($profit) . "'
                WHERE `id` = '" . Mike::e($id) . "' 
                AND `tracking_no` = '" . Mike::e($args['track_no']) . "' 
                AND `sent` = 0";

        $db->query($sql);
    }

    // Mark order as sent if needed
    if ($siteinfo->docket == 1 || $siteinfo->docket == 2 || $siteinfo->docket == 3) {
        $result_a = true;
    } else {
        $sql = "UPDATE temp_transactions SET sent = '1' 
                WHERE tracking_no = '" . Mike::e($args['track_no']) . "'";
        $result_a = $db->query($sql);
    }

    // Happy Hour 
    $happyHour = new HappyHourNotifier(
        $siteinfo->happy_hour,
        $siteinfo->hh_start_time,
        $siteinfo->hh_end_time
    );

    if ($result_a) {
        // Update customer table status
        $sql = "UPDATE customers_table SET in_use = '1' 
                WHERE tracking_no = '" . Mike::e($args['track_no']) . "'";
        $result_b = $db->query($sql);

        if ($result_b) {
            // Post notification
            $message = " placed an order on table " . Mike::h($transaction->table_no);
            Notification::postNotification($logged_user, $message);

            // Prepare response with redirect information
            $response = [
                'success' => true,
                'redirect' => true,
                'docket' => (int) $siteinfo->docket,
                'tracking_no' => $args['track_no']
            ];
        } else {
            throw new Exception('Failed to update customer table status');
        }
    } else {
        throw new Exception('Failed to mark order as sent');
    }
    // Return JSON response
    header('Content-Type: application/json');
    echo json_encode($response);

} catch (Exception $e) {
    header('HTTP/1.1 400 Bad Request');
    echo json_encode(['error' => $e->getMessage()]);
    exit;
}