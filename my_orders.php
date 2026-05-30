<?php
session_start();
$conn = new mysqli("127.0.0.1", "root", "", "food_order", 3307);
$conn->set_charset("utf8mb4");

// 1. รับเลขโต๊ะจาก URL หรือ Session
$my_table = "";
if (isset($_GET['table'])) {
    $my_table = trim($conn->real_escape_string($_GET['table']));
    $_SESSION['table_number'] = $my_table;
} elseif (isset($_SESSION['table_number'])) {
    $my_table = $_SESSION['table_number'];
}

if ($my_table == "") {
    die("<div style='text-align:center; padding:50px; font-family:sans-serif;'>
            <h2 style='color:#8B4513;'>❌ ไม่พบเลขโต๊ะ</h2>
            <p>กรุณาสแกน QR Code ใหม่อีกครั้ง</p>
         </div>");
}

// 2. ดึงเฉพาะออเดอร์ที่ยังไม่จ่ายเงิน (เพื่อไม่ให้คนใหม่เห็นบิลเก่า)
$sql = "SELECT * FROM orders 
        WHERE TRIM(table_number) = '$my_table' 
        AND status IN ('pending', 'cooking', 'served') 
        ORDER BY order_id DESC";
$orders = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ออเดอร์โต๊ะที่ <?php echo htmlspecialchars($my_table); ?></title>
    
    <script>
        // รีเฟรชหน้าจออัตโนมัติทุก 10 วินาที เพื่อดูสถานะอาหารที่เปลี่ยนไป
        setTimeout(function(){
            window.location.reload();
        }, 10000);
    </script>

    <style>
        body { font-family: 'Kanit', sans-serif; margin: 0; background: #f4f7f6; color: #333; }
        .topbar { background: #8B4513; color: white; padding: 15px; font-size: 1.1rem; font-weight: bold; position: sticky; top: 0; z-index: 1000; display: flex; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .topbar a { color: white; text-decoration: none; margin-right: 15px; font-size: 1.5rem; }
        .container { padding: 15px; max-width: 500px; margin: auto; }
        
        .card { background: white; border-radius: 15px; padding: 18px; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-left: 6px solid #8B4513; position: relative; }
        .order-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px; }
        .order-id { font-weight: bold; font-size: 1.1rem; color: #8B4513; }
        
        /* Badge สถานะ */
        .status-badge { font-size: 0.75rem; padding: 5px 12px; border-radius: 20px; font-weight: bold; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-cooking { background: #cfe2ff; color: #084298; }
        .status-served { background: #d1e7dd; color: #0f5132; }

        .item-list { border-top: 1px dashed #eee; padding-top: 10px; margin-top: 10px; }
        .food-item { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 0.95rem; }
        .total-price { margin-top: 12px; border-top: 1px solid #f0f0f0; padding-top: 10px; text-align: right; font-weight: bold; color: #16a34a; font-size: 1.2rem; }
        
        .no-data { text-align: center; padding: 80px 20px; color: #aaa; }
        .btn-order-more { display: inline-block; background: #8B4513; color: white; padding: 10px 20px; border-radius: 25px; text-decoration: none; margin-top: 20px; font-weight: bold; }
    </style>
</head>
<body>

<div class="topbar">
    <a href="menu.php?table=<?php echo urlencode($my_table); ?>">‹</a>
    โต๊ะ <?php echo htmlspecialchars($my_table); ?> : รายการที่สั่ง
</div>

<div class="container">
<?php 
if (!$orders || $orders->num_rows == 0) {
    echo "<div class='no-data'>
            <div style='font-size:5rem; margin-bottom:15px;'>🍚</div>
            <h3>ไม่มีออเดอร์ที่ค้างอยู่</h3>
            <p>ออเดอร์ก่อนหน้าถูกเช็คบิลเรียบร้อยแล้ว<br>หรือยังไม่ได้สั่งอาหาร</p>
            <a href='menu.php?table=".urlencode($my_table)."' class='btn-order-more'>เริ่มสั่งอาหารเลย</a>
          </div>";
} else {
    while($order = $orders->fetch_assoc()) { 
        $status = strtolower($order['status']);
        $status_text = "รอรับออเดอร์";
        if($status == 'cooking') $status_text = "กำลังปรุง";
        else if($status == 'served') $status_text = "เสิร์ฟแล้ว";
?>
    <div class="card">
        <div class="order-header">
            <div>
                <div class="order-id">ออเดอร์ #<?php echo $order['order_id']; ?></div>
                <div style="font-size: 0.8rem; color: #999;">🕒 <?php echo date("H:i", strtotime($order['created_at'])); ?> น.</div>
            </div>
            <span class="status-badge status-<?php echo $status; ?>">● <?php echo $status_text; ?></span>
        </div>

        <div class="item-list">
            <?php
            $oid = $order['order_id'];
            $items = $conn->query("SELECT menu.name, order_items.qty, menu.price FROM order_items JOIN menu ON order_items.menu_id = menu.menu_id WHERE order_items.order_id = $oid");
            while($row = $items->fetch_assoc()){
                echo "<div class='food-item'>
                        <div>" . htmlspecialchars($row['name']) . " <span style='color:#888;'>x{$row['qty']}</span></div>
                        <div>" . number_format($row['qty'] * $row['price']) . " ฿</div>
                      </div>";
            }
            ?>
        </div>

        <div class="total-price">
            <span style="font-size: 0.9rem; color: #666; font-weight: normal;">ยอดรวมออเดอร์นี้:</span> 
            <?php echo number_format($order['total_price']); ?> บาท
        </div>
    </div>
<?php 
    } 
    echo "<div style='text-align:center; padding-bottom: 30px;'>
            <a href='menu.php?table=".urlencode($my_table)."' class='btn-order-more'>+ สั่งรายการเพิ่ม</a>
          </div>";
}
?>
</div>

</body>
</html>