<?php
$conn = new mysqli("127.0.0.1","root","","food_order",3307);
$conn->set_charset("utf8mb4");

$date_now = date('Y-m-d');

// 1. คำนวณยอด
$cash = $conn->query("SELECT SUM(total_price) as total FROM orders WHERE status='done' AND payment_method='cash' AND DATE(created_at) = '$date_now'")->fetch_assoc()['total'] ?? 0;
$scan = $conn->query("SELECT SUM(total_price) as total FROM orders WHERE status='done' AND payment_method='scan' AND DATE(created_at) = '$date_now'")->fetch_assoc()['total'] ?? 0;

// 2. ดึง HTML รายการบิล
$orders = $conn->query("SELECT * FROM orders WHERE status='done' AND DATE(created_at) = '$date_now' ORDER BY order_id DESC");
$html = "";
while($order = $orders->fetch_assoc()) {
    $oid = $order['order_id'];
    $method_class = ($order['payment_method'] == 'scan') ? 'm-scan' : 'm-cash';
    $method_text = ($order['payment_method'] == 'scan') ? 'QR SCAN' : 'CASH';
    $time = date("H:i", strtotime($order['created_at']));
    
    $html .= "
    <div class='bill-item' onclick='toggleDetails(this)'>
        <div class='bill-header'>
            <div>
                <span class='table-num'>โต๊ะที่ {$order['table_number']}</span>
                <span class='time'>🕒 $time น.</span>
            </div>
            <div style='text-align: right;'>
                <div class='price'>฿ ".number_format($order['total_price'])."</div>
                <span class='method-label $method_class'>$method_text</span>
            </div>
        </div>
        <div class='bill-details'>
            <div class='details-inner'>
                <table class='detail-table'>";
                
    $items = $conn->query("SELECT menu.name, order_items.qty, menu.price FROM order_items JOIN menu ON order_items.menu_id = menu.menu_id WHERE order_id = $oid");
    while($item = $items->fetch_assoc()) {
        $sum = number_format($item['qty'] * $item['price']);
        $html .= "<tr><td>{$item['name']}</td><td class='qty'>x{$item['qty']}</td><td class='sum'>$sum</td></tr>";
    }
    
    $html .= "</table></div></div></div>";
}

echo json_encode([
    'summary' => [
        'cash_total' => number_format($cash),
        'scan_total' => number_format($scan),
        'grand_total' => number_format($cash + $scan, 2)
    ],
    'html' => ($html == "") ? "<div style='text-align:center;color:#ccc;padding:20px;'>ยังไม่มีรายการขายของวันนี้</div>" : $html
]);