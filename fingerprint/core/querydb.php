<?php
namespace fingerprint;
require_once '../../private/initialize.php';
function setUserFmds($user_id, $index_finger_fmd_string, $middle_finger_fmd_string){
    global $db;
    $user_id = (int) $user_id;
    // $index_finger_fmd_string = $db->real_escape_string($index_finger_fmd_string);
    // $middle_finger_fmd_string = $db->real_escape_string($middle_finger_fmd_string);

    $sql_query = "UPDATE `users` SET `indexfinger` = '{$index_finger_fmd_string}', `middlefinger` = '{$middle_finger_fmd_string}' WHERE `id` = {$user_id}";
    $result = $db->query($sql_query);
    if($result){
        return "success";
    } else {
        return "failed in querydb";
    }
}

function getUserFmds($user_id){
    global $db;
    $user_id = (int)$user_id;
    $sql_query = "SELECT indexfinger, middlefinger FROM users WHERE id = {$user_id}";
    $result = $db->query($sql_query);
    $fmds = $result->fetch_assoc();
    return json_encode($fmds);
}

function getUserDetails($user_id){
    global $db;
    $user_id = (int)$user_id;
    $sql_query = "SELECT * FROM users WHERE id = {$user_id}";
    $result = $db->query($sql_query);
    $user_info = $result->fetch_assoc();
    return json_encode($user_info);
}

function getAllFmds(){
    global $db;
    $sql_query = "SELECT indexfinger, middlefinger FROM users WHERE indexfinger != ''";
    $result = $db->query($sql_query);
    $allFmds = [];
    while ($row = $result->fetch_assoc()) {
        $allFmds[] = $row;
    }
    return json_encode($allFmds);
}

function getAllFmdsWithUserIds(){
    global $db;
    $sql_query = "SELECT id as user_id, indexfinger, middlefinger FROM users WHERE indexfinger != ''";
    $result = $db->query($sql_query);
    $allFmds = [];
    while ($row = $result->fetch_assoc()) {
        $allFmds[] = $row;
    }
    return json_encode($allFmds);
}

function getUserRole($user_id){
    global $db;
    $user_id = (int)$user_id;
    $sql_query = "SELECT rank FROM users WHERE id = {$user_id}";
    $result = $db->query($sql_query);
    $user_role = $result->fetch_assoc();
    return $user_role['rank'] ?? 'default';
}