<?php

$conn = new mysqli("127.0.0.1","root","","food_order",3307);

$id = intval($_GET['id']);

$conn->query("
DELETE FROM categories
WHERE category_id=$id
");

header("Location: index.php?page=manage_category");
exit();

?>