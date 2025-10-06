<?php
function get_project_path()
{
    // Get the protocol (http/https)
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        ? 'https://'
        : 'http://';

    // Get the host (domain or IP) with port if needed
    $host = $_SERVER['HTTP_HOST'];

    return rtrim($protocol . $host, '/');
}

function get_current_path() {
    // Get just the path part from REQUEST_URI (without query string)
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    
    // Combine with project path
    return get_project_path() . $path;
}

function generate_id_number() {
    global $db;
    $sql = "SELECT `id` FROM `store` ORDER BY `id` DESC LIMIT 1";
    $result = $db->query($sql);
    $new_id_number = 1;
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $id_number = $row['id'];
        $new_id_number = $id_number + 1;
    }

    return str_pad($new_id_number, 5, '0', STR_PAD_LEFT);
}