<?php
// Database Configuration
define('DB_HOST', value:'localhost');
define('DB_USER', value:'root');
define('DB_PASS', value:'');
define('DB_NAME', value:'ecommerce_seller');

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    if($conn->connect_error){
        throw new Exception(message: 'Conection failed: ' . $conn->connect_error);
    }

   $conn->set_charset(charset: "utf8");
} catch (\Throwable $th) {
    die("Database Error: " . $e->getMessage());
}
?>