<?php

$conn = new mysqli("127.0.0.1","root","","food_order",3307);

$order = $conn->query("SELECT MAX(order_id) as id FROM orders")->fetch_assoc();

echo $order['id'];

?>