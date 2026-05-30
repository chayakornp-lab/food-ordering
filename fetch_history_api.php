<?php
// 🌟 1. ตั้งค่า Timezone ให้ตรงกับไทย
date_default_timezone_set('Asia/Bangkok');

$conn = new mysqli("127.0.0.1", "root", "", "food_order", 3307);
if ($conn->connect_error) { 
    die(json_encode(['html' => 'Database Connection Failed'])); 
}
$conn->set_charset("utf8mb4");

// 🌟 2. รับค่าวันที่ที่เลือกมาจาก JavaScript (ถ้าไม่มีให้ใช้วันนี้)
$filter_date = $_GET['date'] ?? date('Y-m-d');
$filter_mode = $_GET['mode'] ?? 'all';

// 🌟 3. สร้างเงื่อนไข SQL ตามโหมดที่เลือก (Day/Night)
$where_mode = "";
if ($filter_mode == 'day') {
    $where_mode = " AND shop_mode = 'day'";
} elseif ($filter_mode == 'night') {
    $where_mode = " AND shop_mode = 'night'";
}

// เงื่อนไขพื้นฐาน: อิงตามวันที่เลือก และสถานะต้องสำเร็จแล้ว
$base_where = "DATE(created_at) = '$filter_date' AND status='done'";

// 4. คำนวณยอดสรุปตามเงื่อนไขที่กรอง
$cash_query = "SELECT SUM(total_price) as total FROM orders WHERE $base_where AND payment_method='cash' $where_mode";
$scan_query = "SELECT SUM(total_price) as total FROM orders WHERE $base_where AND payment_method='scan' $where_mode";

$cash = $conn->query($cash_query)->fetch_assoc()['total'] ?? 0;
$scan = $scan_query ? ($conn->query($scan_query)->fetch_assoc()['total'] ?? 0) : 0;

// 5. ดึงรายการบิลทั้งหมดของวันที่เลือก
$orders = $conn->query("SELECT * FROM orders WHERE $base_where $where_mode ORDER BY order_id DESC");

$html = "";
if ($orders->num_rows > 0) {
    while($order = $orders->fetch_assoc()) {
        $oid = $order['order_id'];
        $method_class = ($order['payment_method'] == 'scan') ? 'm-scan' : 'm-cash';
        $method_text = ($order['payment_method'] == 'scan') ? 'QR SCAN' : 'CASH';
        $time = date("H:i", strtotime($order['created_at']));
        
        // กำหนดป้ายโหมด
        $mode_label = ($order['shop_mode'] == 'night') 
            ? '<span class="mode-tag tag-night">🌙 Night</span>' 
            : '<span class="mode-tag tag-day">☀️ Day</span>';
        
        $html .= "
        <div class='bill-item' onclick='toggleDetails(this)'>
            <div class='bill-header'>
                <div>
                    <span class='table-num'>โต๊ะที่ {$order['table_number']} $mode_label</span>
                    <span class='time'>🕒 $time น. (ID: $oid)</span>
                </div>
                <div style='text-align: right;'>
                    <div class='price'>฿ ".number_format($order['total_price'])."</div>
                    <span class='method-label $method_class'>$method_text</span>
                </div>
            </div>
            <div class='bill-details'>
                <div class='details-inner'>
                    <table class='detail-table'>";
                    
        $items = $conn->query("SELECT menu.name, order_items.qty, order_items.price FROM order_items JOIN menu ON order_items.menu_id = menu.menu_id WHERE order_id = $oid");
        while($item = $items->fetch_assoc()) {
            $sum = number_format($item['qty'] * $item['price']);
            $html .= "<tr><td>{$item['name']}</td><td class='qty'>x{$item['qty']}</td><td class='sum'>$sum</td></tr>";
        }
        
        $html .= "</table></div></div></div>";
    }
} else {
    // แสดงข้อความวันที่ในกรณีไม่พบบิลเพื่อให้ผู้ใช้ไม่งง
    $display_date = date('d/m/Y', strtotime($filter_date));
    $html = "<div style='text-align:center;color:#ccc;padding:40px;'>❌ ไม่พบบิลของวันที่ $display_date</div>";
}

// 6. ส่งค่ากลับเป็น JSON
header('Content-Type: application/json');
echo json_encode([
    'summary' => [
        'cash_total' => number_format($cash),
        'scan_total' => number_format($scan),
        'grand_total' => number_format($cash + $scan, 2)
    ],
    'html' => $html
]);