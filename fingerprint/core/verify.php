<?php

namespace fingerprint;

require_once __DIR__ . '/helpers/helpers.php';
require_once __DIR__ . '/querydb.php';
require_once __DIR__ . '/../../private/initialize.php';

if(!empty($_POST["data"])) {
    $user_data = json_decode($_POST["data"]);
    
    // Check if this is a login verification (no specific user ID) or enrollment verification
    if (isset($user_data->id) && $user_data->id !== "verification") {
        // Original enrollment verification logic
        $user_id = $user_data->id;
        $pre_reg_fmd_string = $user_data->index_finger[0];
        
        $hand_data = json_decode(getUserFmds($user_id));
        
        $enrolled_fingers = [
            "index_finger" => $hand_data->indexfinger,
            "middle_finger" => $hand_data->middlefinger
        ];

        $json_response = verify_fingerprint($pre_reg_fmd_string, $enrolled_fingers);
        $response = json_decode($json_response);

        if($response === "match"){
            echo json_encode("success");
        }
        else{
            echo json_encode("failed");
        }
    } else {
        // Login verification - search through all enrolled users
        $pre_reg_fmd_string = $user_data->index_finger[0];
        
        // Get all enrolled fingerprints with user IDs
        $all_fmds = json_decode(getAllFmdsWithUserIds(), true);
        
        if (empty($all_fmds)) {
            echo json_encode(["success" => false, "message" => "No enrolled fingerprints found"]);
            exit;
        }
        
        // Search through all enrolled fingerprints
        foreach ($all_fmds as $fingerprint_data) {
            $enrolled_fingers = [
                "index_finger" => $fingerprint_data['indexfinger'],
                "middle_finger" => $fingerprint_data['middlefinger']
            ];
            
            $json_response = verify_fingerprint($pre_reg_fmd_string, $enrolled_fingers);
            $response = json_decode($json_response);
            
            if($response === "match"){
                // Get user details for successful match
                $user_details = json_decode(getUserDetails($fingerprint_data['user_id']), true);
                
                // Get user role information
                $user_role = getUserRole($fingerprint_data['user_id']);
                
                // Log the user in via session
                $user = \Admin::find_by_id($fingerprint_data['user_id']);
                if ($user) {
                    $session->login($user);
                    
                    $message = " logged into the application via fingerprint";
                    \Notification::postNotification($user, $message);
                }
                
                echo json_encode([
                    "success" => true, 
                    "user" => $user_details,
                    "role" => $user_role,
                    "message" => "Fingerprint verified successfully"
                ]);
                exit;
            }
        }
        
        // No match found
        echo json_encode(["success" => false, "message" => "Fingerprint not found"]);
    }
}

else{
    echo "post request with 'data' field required";
}