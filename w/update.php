<?php
require_once '../private/initialize.php';

Mike::require_login();

if (!Mike::is_post_request()) {
    die(json_encode(['error' => 'Invalid request method']));
}

try {
    $args = $_POST;

    // Validate required fields
    if (empty($args['track_no']) || empty($args['id']) || !isset($args['val'])) {
        throw new Exception('Missing required parameters');
    }

    // Validate quantity value
    $quantity = (int) $args['val'];
    if ($quantity <= 0) {
        throw new Exception('Invalid quantity value');
    }

    // Check table exists
    $table = CustTable::find_by_tracking_no_single([
        'tracking_no' => $args['track_no'],
        'user' => $logged_user->username
    ]);

    if (!$table) {
        throw new Exception('Table not found or unauthorized access');
    }

    // echo json_encode($args);

    // Get product info
    $product = Shop::find_by_idnumb($args['id']);
    if (!$product) {
        throw new Exception('Product not found');
    }

    // Check stock availability
    if ($quantity > $product->stock_in) {
        throw new Exception('Insufficient stock available');
    }

    $find_store = Store::find_by_idnumb($product->id_number);
    if (!$find_store) {
        throw new Exception('Store information not found');
    }

    // Calculate amounts
    $total_amount = $quantity * (float) $find_store->selling_price;
    $profit = ((float) $find_store->selling_price - (float) $find_store->cost_price) * $quantity;

    // Build and execute SQL
    $sql = "UPDATE temp_transactions SET 
            `qty_sold` = '" . Mike::e($quantity) . "', 
            `total_amount` = '" . Mike::e($total_amount) . "', 
            `profit` = '" . Mike::e($profit) . "' 
            WHERE tracking_no = '" . Mike::e($args['track_no']) . "' 
            AND `product_id` = '" . Mike::e($args['id']) . "' 
            AND sent = 0";

    $result = $db->query($sql);

    if (!$result) {
        throw new Exception('Database update failed');
    }

    // Prepare response
    $response = [
        'success' => true,
        'track_no' => $args['track_no'],
        'total_amount' => $total_amount,
        'profit' => $profit,
        'quantity' => $quantity
    ];

    // Return JSON response
    header('Content-Type: application/json');
    echo json_encode($response);

} catch (Exception $e) {
    // Handle errors
    header('HTTP/1.1 400 Bad Request');
    echo json_encode([
        'error' => $e->getMessage()
    ]);
    exit;
}