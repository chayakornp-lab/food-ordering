<?php
session_start();
// ตรวจสอบว่าต้องเป็น admin เท่านั้นถึงจะสั่งลบได้
if ($_SESSION['role'] !== 'admin') {
    die("Error: คุณไม่มีสิทธิ์ทำรายการนี้");
}

$conn = new mysqli("127.0.0.1", "root", "", "food_order", 3307);
$id = intval($_GET['id']); // ป้องกัน SQL Injection เบื้องต้น
$conn->query("DELETE FROM users WHERE id = $id");
?>