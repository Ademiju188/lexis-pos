<?php
require_once '../private/initialize.php';
header('Content-Type: application/json');

// Assuming $site is available with your settings
$notifier = new HappyHourNotifier(
    $siteinfo->happy_hour,
    $siteinfo->hh_start_time,
    $siteinfo->hh_end_time
);

echo json_encode([
    'active' => $notifier->isActive(),
    'discount' => $siteinfo->happy_hour,
    'end_time' => date('g:i A', strtotime($siteinfo->hh_end_time))
]);