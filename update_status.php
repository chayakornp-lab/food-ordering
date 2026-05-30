<?php
$conn = new mysqli("127.0.0.1", "root", "", "food_order", 3307);
$conn->set_charset("utf8mb4");

$action = $_POST['action'] ?? '';
$order_id = isset($_POST['order_id']) ? (int)$_POST['order_id'] : 0;
$status = $_POST['status'] ?? '';
$payment_method = $_POST['payment_method'] ?? 'cash';

// กรณีที่ 1: ปุ่มลบทั้งหมด
if ($action === 'delete_all') {
    $conn->query("UPDATE orders SET status = 'cancelled' WHERE status NOT IN ('done', 'cancelled')");
    echo "success";
} 

// กรณีที่ 2: จัดการรายออเดอร์
elseif ($order_id > 0 && $status != '') {
    if ($status === 'done') {
        // 1. คำนวณราคารวมใหม่เพื่อให้ยอดเงินเป๊ะที่สุด
        $sql_sum = "SELECT SUM(order_items.qty * order_items.price) as total 
                    FROM order_items 
                    WHERE order_id = $order_id";
        $total_price = $conn->query($sql_sum)->fetch_assoc()['total'] ?? 0;

        // 2. อัปเดตข้อมูล (ตรวจสอบให้แน่ใจว่ารัน SQL เพิ่มคอลัมน์แล้ว)
        // ถ้า bind_param พัง ให้เช็คว่าชื่อคอลัมน์ใน DB ตรงกับตรงนี้ไหม
        $stmt = $conn->prepare("UPDATE orders SET status = ?, total_price = ?, payment_method = ? WHERE order_id = ?");
        if ($stmt) {
            $stmt->bind_param("sdsi", $status, $total_price, $payment_method, $order_id);
            if ($stmt->execute()) {
                echo "success";
            } else {
                echo "Error executing: " . $stmt->error;
            }
        } else {
            echo "Error preparing: " . $conn->error;
        }
    } else {
        // อัปเดตสถานะทั่วไป
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
        $stmt->bind_param("si", $status, $order_id);
        $stmt->execute();
        echo "success";
    }
}
?>