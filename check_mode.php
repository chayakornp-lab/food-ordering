<?php
$conn = new mysqli("127.0.0.1","root","","food_order",3307);
$result = $conn->query("SELECT setting_value FROM shop_settings WHERE setting_key = 'current_mode'");
$row = $result->fetch_assoc();

echo $row['setting_value'] ?? 'day';
?>