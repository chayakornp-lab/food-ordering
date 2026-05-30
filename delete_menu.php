<?php

$conn = new mysqli("127.0.0.1","root","","food_order",3307);

if($conn->connect_error){
die("Database Error");
}

if(isset($_GET['id'])){

$id = intval($_GET['id']);

$conn->query("DELETE FROM menu WHERE menu_id=$id");

}

/* ส่งค่ากลับ */

echo "ok";

?>