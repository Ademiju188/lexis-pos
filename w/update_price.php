<?php

require_once '../private/initialize.php';

Mike::require_login();

if (Mike::is_post_request()) {

    $args = $_POST;

    $tempTransfer = TempTransaction::updatePrice($args['row_id'], $args['new_price'], $args['new_qty']);

    echo json_encode($tempTransfer);
}