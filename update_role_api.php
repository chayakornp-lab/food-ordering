<?php
$conn = new mysqli("127.0.0.1", "root", "", "food_order", 3307);

if(isset($_POST['user_id']) && isset($_POST['role'])) {
    $user_id = intval($_POST['user_id']);
    $role = $conn->real_escape_string($_POST['role']);

    $sql = "UPDATE users SET role = '$role' WHERE user_id = $user_id";
    
    if($conn->query($sql)) {
        echo "success";
    } else {
        echo "error";
    }
}
?>