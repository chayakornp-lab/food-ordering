<?php
// food-ordering/db.php
$host = "127.0.0.1";
$user = "root";
$pass = "";
$dbname = "food_order";
$port = 3307;

$conn = new mysqli($host, $user, $pass, $dbname, $port);

if ($conn->connect_error) {
    die("เชื่อมต่อฐานข้อมูลล้มเหลว: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>