<?php
$conn = new mysqli("127.0.0.1","root","","food_order",3307);
if($conn->connect_error){
    die("DB ERROR");
}
$conn->set_charset("utf8mb4");

/* 1. รับข้อมูล JSON */
$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

/* 2. เช็คข้อมูล */
if(!$data || !isset($data['cart']) || !isset($data['table_number'])){
    echo "error_data";
    exit;
}

$cart = $data['cart'];
$table = $data['table_number'];

/* 🌟 3. ดึงโหมดปัจจุบันของร้านจาก Database */
$res_mode = $conn->query("SELECT setting_value FROM shop_settings WHERE setting_key = 'current_mode'");
$setting = $res_mode->fetch_assoc();
$current_mode = $setting['setting_value'] ?? 'day';

/* 🌟 4. สร้าง order (เพิ่มคอลัมน์ shop_mode ลงไปด้วย) */
// หมายเหตุ: ต้องรัน SQL: ALTER TABLE orders ADD COLUMN shop_mode VARCHAR(10); ก่อนนะครับ
$conn->query("
    INSERT INTO orders(table_number, status, shop_mode, created_at)
    VALUES('$table', 'pending', '$current_mode', NOW())
");

$order_id = $conn->insert_id;

/* 5. เพิ่มรายการอาหาร และคำนวณราคาทั้งหมด */
$total_bill = 0;

foreach($cart as $menu_id => $qty){
    $menu_res = $conn->query("SELECT price FROM menu WHERE menu_id='$menu_id'");
    
    if($menu_res->num_rows == 0){
        continue;
    }

    $row = $menu_res->fetch_assoc();
    $price = $row['price'];
    $sum_item = $price * $qty;
    $total_bill += $sum_item;

    $conn->query("
        INSERT INTO order_items(order_id, menu_id, qty, price)
        VALUES('$order_id', '$menu_id', '$qty', '$price')
    ");
}

/* 🌟 6. อัปเดตราคารวม (total_price) กลับไปที่บิลหลัก */
$conn->query("UPDATE orders SET total_price = '$total_bill' WHERE order_id = '$order_id'");

/* ส่ง order id กลับ */
echo $order_id;
?>