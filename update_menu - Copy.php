<?php
$conn = new mysqli("127.0.0.1","root","","food_order",3307);
$conn->set_charset("utf8mb4");

// 1. รับค่า (ชื่อใน $_POST ต้องตรงกับ name ในฟอร์ม)
$id = $_POST['id'];
$name = $conn->real_escape_string($_POST['name']); 
$price = $_POST['price'];
$category_id = $_POST['category_id']; // 🌟 รับค่าจาก category_id
$shop_mode = $_POST['shop_mode'];

$imageSQL = "";
if(!empty($_FILES['image']['name'])){
    $imageName = time()."_".$_FILES['image']['name'];
    if(move_uploaded_file($_FILES['image']['tmp_name'], "uploads/".$imageName)){
        $imageSQL = ", image='$imageName'";
    }
}

// 2. คำสั่ง SQL
$sql = "UPDATE menu SET 
            name = '$name',
            price = '$price',
            category_id = '$category_id', 
            shop_mode = '$shop_mode' 
            $imageSQL
        WHERE menu_id = $id";

if($conn->query($sql)){
    echo "success";
} else {
    echo "Error: " . $conn->error;
}
?>