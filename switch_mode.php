<?php
session_start();
$conn = new mysqli("127.0.0.1","root","","food_order",3307);
$new_mode = $_GET['mode']; // รับค่าจากปุ่มที่กด

// อัปเดตลงฐานข้อมูล
$conn->query("UPDATE shop_settings SET setting_value = '$new_mode' WHERE setting_key = 'current_mode'");

$_SESSION['shop_mode'] = $new_mode; // เก็บไว้ใน session ด้วยก็ได้
header("Location: dashboard.php"); // กลับหน้าเดิม
?>