<?php
require_once '../private/initialize.php';
header('Content-Type: application/json');

// Assuming $site is available with your settings
$notifier = new PremiumHourNotifier(
    $siteinfo->premium_hour,
    $siteinfo->ph_start_time,
    $siteinfo->ph_end_time
);

echo json_encode([
    'active' => $notifier->isActive(),
    'discount' => $siteinfo->premium_hour,
    'end_time' => date('g:i A', strtotime($siteinfo->ph_end_time))
]);