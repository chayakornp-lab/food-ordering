<?php
$conn = new mysqli("127.0.0.1", "root", "", "food_order", 3307);
$conn->set_charset("utf8mb4");

if (!isset($_GET['order_id'])) die("ไม่พบรหัสออเดอร์");
$order_id = (int)$_GET['order_id'];

// 1. ดึงข้อมูลออเดอร์ (ดึง payment_method มาด้วย)
$orderRes = $conn->query("SELECT * FROM orders WHERE order_id = $order_id");
$order = $orderRes->fetch_assoc();

// 2. ดึงรายการอาหาร
$items = $conn->query("SELECT menu.name, order_items.qty, order_items.price 
                       FROM order_items 
                       JOIN menu ON order_items.menu_id = menu.menu_id 
                       WHERE order_items.order_id = $order_id");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { 
            width: 80mm; 
            font-family: 'Tahoma', sans-serif; 
            font-size: 14px; 
            line-height: 1.4; 
            padding: 10px; 
            margin: 0; 
            color: #000;
        }
        .text-center { text-align: center; }
        .line { border-top: 1px dashed #000; margin: 10px 0; }
        .flex { display: flex; justify-content: space-between; margin-bottom: 5px; }
        .bold { font-weight: bold; }
        .payment-status { 
            margin-top: 10px; 
            padding: 5px; 
            border: 1px solid #000; 
            display: inline-block;
        }
        @media print {
            @page { margin: 0; }
            body { margin: 0; padding: 5mm; }
        }
    </style>
</head>
<body onload="window.print(); setTimeout(window.close, 1000);">
    <div class="text-center">
        <h2 style="margin:0;">ตู้กับข้าวบ้านยาย</h2>
        <p style="margin:5px 0;">ใบเสร็จรับเงิน</p>
        <div class="line"></div>
        <p>โต๊ะที่: <strong><?php echo $order['table_number']; ?></strong> | ออเดอร์: #<?php echo $order_id; ?></p>
        <p>วันที่: <?php echo date("d/m/Y H:i", strtotime($order['created_at'])); ?></p>
    </div>

    <div class="line"></div>

    <?php 
    $grand_total = 0;
    while($row = $items->fetch_assoc()): 
        $sum = $row['qty'] * $row['price'];
        $grand_total += $sum;
    ?>
    <div class="flex">
        <span style="flex: 2;"><?php echo $row['name']; ?> x <?php echo $row['qty']; ?></span>
        <span style="flex: 1; text-align: right;"><?php echo number_format($sum); ?></span>
    </div>
    <?php endwhile; ?>

    <div class="line"></div>

    <div class="flex bold" style="font-size: 16px;">
        <span>ยอดรวมทั้งสิ้น</span>
        <span><?php echo number_format($grand_total); ?> บาท</span>
    </div>

    <div class="text-center" style="margin-top: 15px;">
        <div class="payment-status">
            ชำระโดย: <strong><?php echo ($order['payment_method'] == 'cash') ? '💵 เงินสด' : '📱 สแกนจ่าย'; ?></strong>
        </div>
        <p style="margin-top: 10px;">ขอบคุณที่ใช้บริการค่ะ</p>
    </div>
</body>
</html>