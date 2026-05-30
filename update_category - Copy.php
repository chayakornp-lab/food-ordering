<?php
// 1. เชื่อมต่อฐานข้อมูล
$conn = new mysqli("127.0.0.1", "root", "", "food_order", 3307);
if ($conn->connect_error) die("Database Connection Failed");
$conn->set_charset("utf8mb4");

// 2. ตรวจสอบว่ามีการส่งค่า ID มาหรือไม่
if (isset($_POST['id'])) {
    
    // รับค่าและป้องกัน SQL Injection
    $id = intval($_POST['id']);
    $name = $conn->real_escape_string($_POST['name']);
    $shop_mode = $conn->real_escape_string($_POST['shop_mode']); // 🌟 รับค่าโหมดใหม่ (day/night)

    /**
     * 3. คำสั่ง SQL สำหรับอัปเดต
     * อัปเดตทั้งชื่อหมวดหมู่ และโหมดร้านค้า (shop_mode)
     */
    $sql = "UPDATE categories SET 
            category_name = '$name',
            shop_mode = '$shop_mode' 
            WHERE category_id = $id";

    if ($conn->query($sql)) {
        // อัปเดตสำเร็จ
    } else {
        echo "เกิดข้อผิดพลาด: " . $conn->error;
        exit();
    }
}

// 4. กลับไปหน้าจัดการหมวดหมู่
// ใช้ระบบ index.php เพื่อให้สอดคล้องกับโครงสร้างหลักของคุณ
header("Location: index.php?page=manage_category");
exit();
?>