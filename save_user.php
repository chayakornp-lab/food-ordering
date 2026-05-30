<?php
$conn = new mysqli("127.0.0.1", "root", "", "food_order", 3307);
if($conn->connect_error) die("Database Error");

$id = $_POST['id'] ?? null;
$username = $conn->real_escape_string($_POST['username']);
$email = $conn->real_escape_string($_POST['email']);
$phone = $conn->real_escape_string($_POST['phone']);
$role = $conn->real_escape_string($_POST['role']);
$password = $_POST['password'];

// 1. จัดการเรื่องรูปภาพ
$img_sql = "";
if (!empty($_FILES['profile_image']['name'])) {
    if(!is_dir('uploads')) mkdir('uploads'); // สร้างโฟลเดอร์ถ้าไม่มี
    $ext = pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);
    $filename = "profile_" . time() . "." . $ext;
    if(move_uploaded_file($_FILES['profile_image']['tmp_name'], "uploads/" . $filename)) {
        $img_sql = ", profile_image='$filename'";
    }
}

// 2. จัดการเรื่องรหัสผ่าน (ถ้ามีการกรอกมา)
$pass_sql = "";
if (!empty($password)) {
    // แนะนำ: password_hash($password, PASSWORD_DEFAULT); เพื่อความปลอดภัย
    $pass_sql = ", password='$password'"; 
}

if ($id) {
    // กรณีแก้ไข (Update)
    $sql = "UPDATE users SET 
            username='$username', 
            email='$email', 
            phone='$phone', 
            role='$role' 
            $img_sql 
            $pass_sql 
            WHERE id=$id";
} else {
    // กรณีเพิ่มใหม่ (Insert)
    $profile_img = str_replace(", profile_image=", "", $img_sql);
    $profile_img = str_replace("'", "", $profile_img);
    
    $sql = "INSERT INTO users (username, email, password, phone, role, profile_image) 
            VALUES ('$username', '$email', '$password', '$phone', '$role', '$profile_img')";
}

if($conn->query($sql)) {
    echo "success";
} else {
    echo $conn->error;
}
?>