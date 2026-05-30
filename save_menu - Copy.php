<?php
$conn = new mysqli("127.0.0.1", "root", "", "food_order", 3307);
$conn->set_charset("utf8mb4");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $price = $_POST['price'];
    $category = $_POST['category_id'];
    $shop_mode = $_POST['shop_mode']; // รับค่า Day/Night

    $imageName = "";
    if(!empty($_FILES['image']['name'])){
        $imageName = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $imageName);
    }

    // ใช้ status และ shop_mode
    $sql = "INSERT INTO menu (name, price, category_id, image, status, shop_mode) 
            VALUES ('$name', '$price', '$category', '$imageName', 1, '$shop_mode')";

    if($conn->query($sql)){
        echo "success"; // ต้อง echo success เท่านั้นเพื่อให้ JS ทำงานต่อได้
    } else {
        echo "Error: " . $conn->error;
    }
}
?>