<?php
// toggle_menu.php
$conn = new mysqli("127.0.0.1", "root", "", "food_order", 3307);
if($conn->connect_error) die("error");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($id > 0) {
    // สลับค่า status จาก 0 เป็น 1 หรือ 1 เป็น 0
    $sql = "UPDATE menu SET status = 1 - IFNULL(status, 1) WHERE menu_id = $id";
    if($conn->query($sql)) {
        echo "success";
    } else {
        echo "error";
    }
}
?>