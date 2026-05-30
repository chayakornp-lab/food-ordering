<?php
// 1. เชื่อมต่อฐานข้อมูล
$conn = new mysqli("127.0.0.1", "root", "", "food_order", 3307);
if ($conn->connect_error) die("Database Connection Failed");
$conn->set_charset("utf8mb4");

// 2. ตรวจสอบว่ามีการส่งชื่อหมวดหมู่มาหรือไม่
if (isset($_POST['name']) && !empty($_POST['name'])) {
    
    // รับค่าจากฟอร์มและป้องกัน SQL Injection
    $name = $conn->real_escape_string($_POST['name']);
    
    // 🌟 รับค่า shop_mode (ถ้าไม่มีส่งมาให้ default เป็น day)
    $shop_mode = isset($_POST['shop_mode']) ? $conn->real_escape_string($_POST['shop_mode']) : 'day';

    /**
     * 3. คำสั่ง SQL สำหรับเพิ่มข้อมูล
     * เพิ่มคอลัมน์ shop_mode เข้าไปเพื่อให้หมวดหมู่แยกฝั่งกันได้
     */
    $sql = "INSERT INTO categories (category_name, shop_mode) 
            VALUES ('$name', '$shop_mode')";

    if ($conn->query($sql)) {
        // เพิ่มสำเร็จ
    } else {
        echo "เกิดข้อผิดพลาด: " . $conn->error;
        exit();
    }
}

// 4. กลับไปหน้าหลัก
// ส่งกลับไปที่ index.php เพื่อให้ระบบ SPA ของคุณทำงานต่อได้เลย
header("Location: index.php");
exit();
?>