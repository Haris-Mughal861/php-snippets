<?php
$DB_host = "localhost"; 
$DB_name = "form";
$DB_user = "root";
$DB_pass = "admin123";

try {
    $conn = new PDO("mysql:host=$DB_host;dbname=$DB_name", $DB_user, $DB_pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
   
} catch(PDOException $e) {
   
    die("Connection failed: " . $e->getMessage());
}
?>
