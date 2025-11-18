<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'flamboyan_perdanafinal');

function getDBConnection() {
    static $conn = null;
    
    if ($conn === null) {
        try {
            $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            
            if ($conn->connect_error) {
                die("Koneksi gagal: " . $conn->connect_error);
            }
            
            $conn->set_charset("utf8mb4");
            
        } catch (Exception $e) {
            die("Error koneksi database: " . $e->getMessage());
        }
    }
    
    return $conn;
}

function closeDBConnection() {
    $conn = getDBConnection();
    if ($conn) {
        $conn->close();
    }
}
?>