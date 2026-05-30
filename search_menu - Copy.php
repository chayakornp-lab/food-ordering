<?php

$conn = new mysqli("127.0.0.1","root","","food_order",3307);

$keyword = $_GET['keyword'] ?? "";
$category = $_GET['category'] ?? "";

$where = "WHERE menu.name LIKE '%$keyword%'";

if($category!=""){
$where .= " AND menu.category_id='$category'";
}

$result = $conn->query("
SELECT name FROM menu
$where
LIMIT 10
");

$data=[];

while($row=$result->fetch_assoc()){
$data[]=$row;
}

echo json_encode($data);