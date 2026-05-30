<?php

$conn = new mysqli("127.0.0.1","root","","food_order",3307);

if(isset($_POST['qty'])){

$conn->query("INSERT INTO orders(status) VALUES('pending')");
$order_id = $conn->insert_id;

foreach($_POST['qty'] as $menu_id => $qty){

if($qty > 0){

$menu = $conn->query("SELECT price FROM menu WHERE menu_id=$menu_id")->fetch_assoc();
$price = $menu['price'];

$conn->query("INSERT INTO order_items(order_id,menu_id,qty,price)
VALUES($order_id,$menu_id,$qty,$price)");

}

}

echo "สั่งอาหารเรียบร้อยแล้ว";

}

?>