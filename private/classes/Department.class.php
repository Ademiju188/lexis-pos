<?php

class Department extends DatabaseObject
{
    protected static $table_name = "departments";

    public static function get()
    {
        global $db;
        
        $stmt =  "SELECT * FROM `" . static::$table_name . "` ORDER BY id DESC";

        $result = $db->query($stmt);

        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        return $data;
    }

    public static function find($id)
    {
        global $db;
    
        $sql = "SELECT * FROM `" . static::$table_name . "` ";
        $sql .= "WHERE id = ? LIMIT 1";
    
        $stmt = $db->prepare($sql);
        
        if (!$stmt) {
            throw new Exception("Database error: " . $db->error);
        }
    
        $stmt->bind_param("i", $id);
        $stmt->execute();
        
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        
        $stmt->close();
        return null;
    }

    public static function store($userId, $name, $link, $host, $username, $database, $password, $store_update = false) : bool
    {
        global $db;

        try {

            $stmt = "INSERT INTO `" . static::$table_name . "` (`user_id`, `name`, `link`, `host`, `username`, `database`, `password`, `store_update`) VALUES ('$userId', '$name', '$link', '$host', '$username', '$database', '$password', '$store_update')";
            $result = $db->query($stmt);
            return $result ? true : false;

        } catch (Exception $e) {
            return false;
        }
    }

    public static function destroy($id)
    {
        global $db;

        try {
            $stmt = "DELETE FROM `" . static::$table_name . "` WHERE `id` = '$id'";
            $result = $db->query($stmt);
            return $result ? true : false;
        } catch (Exception $e) {
            return false;
        }
    }

    public static function getConnection($host, $username, $database, $password) 
    {
        try {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

            $conn = new mysqli(
                $host,
                $username,
                $password ?? '',
                $database
            );

            // $conn->set_charset("utf8mb4");
            return $conn;
            
        } catch (Exception $e) {
            error_log("Department connection error [{$host}]: " . $e->getMessage());
            return null;
        }
    }

    public static function updateStoreItem($host, $username, $database, $password, $id, $args) {

        $conn = self::getConnection($host, $username, $database, $password);

        if (!$conn) return false;

        try {
            $stmt = $conn->prepare("
                UPDATE store 
                SET name = ?, 
                    re_order = ?,
                    id_number = ?
                    barcode_image = ?
                WHERE id = ?
            ");

            if (!$stmt) {
                throw new Exception("Prepare failed: " . $conn->error);
            }

            $stmt->bind_param(
                "sisi", 
                $args['name'],
                $args['re_order'],
                $args['id_number'],
                $args['barcode_image'],
                $id
            );

            $success = $stmt->execute();
            
            // Verify update actually occurred
            // if ($success && $stmt->affected_rows === 0) {
            //     throw new RuntimeException("No rows updated - item may not exist");
            // }

            return $success;
            
        } catch (mysqli_sql_exception $e) {
            error_log("Database error updating item {$id}: " . $e->getMessage());
            return $e->getMessage();
        } finally {
            if (isset($stmt)) $stmt->close();
            $conn->close();
        }
    }
}