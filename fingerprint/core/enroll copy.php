<?php
namespace fingerprint;
require_once '../../private/initialize.php';
require_once './Fingerprint.php';
header('Content-Type: application/json');

if (!empty($_POST["data"])) {
    $user_data = json_decode($_POST["data"], true);
    $user_id = $user_data['id'];
    $index_finger_string_array = $user_data['index_finger'];
    $middle_finger_string_array = $user_data['middle_finger'];

    $pre_reg_fmd_array = [
        "index_finger" => $index_finger_string_array,
        "middle_finger" => $middle_finger_string_array
    ];


    // Enroll fingerprints
    $enrolledData = FingerprintAuth::enroll($pre_reg_fmd_array);

    if (!empty($enrolledData)) {
        $sql_query = "UPDATE `users` SET 
                    `indexfinger` = '" . $db->real_escape_string($enrolledData['index_finger']['data']) . "', 
                    `middlefinger` = '" . $db->real_escape_string($enrolledData['middle_finger']['data']) . "',
                    `fingerprint_hash` = '" . $db->real_escape_string($enrolledData['index_finger']['hash']) . "'
                    WHERE `id` = '" . $db->real_escape_string($user_id) . "'";

        if ($db->query($sql_query)) {
            echo json_encode([
                "success" => true,
                "enrolled_index_finger" => $enrolledData['index_finger'],
                "enrolled_middle_finger" => $enrolledData['middle_finger']
            ]);
        } else {
            echo json_encode(["error" => "Database update failed"]);
        }
    } else {
        echo json_encode(["error" => "Enrollment failed"]);
    }
}
else {
    echo json_encode(["error" => "No data provided"]);
}