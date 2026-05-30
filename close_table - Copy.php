<?php

$conn = new mysqli("127.0.0.1","root","","food_order",3307);

$table = $_GET['table'];

$conn->query("
UPDATE orders
SET status='paid'
WHERE table_number='$table'
");

header("Location: dashboard.php");