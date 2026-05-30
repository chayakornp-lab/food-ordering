<?php
$conn = new mysqli("127.0.0.1","root","","food_order",3307);
$conn->set_charset("utf8mb4");

if(!isset($_GET['order_id'])){
    die("<div style='text-align:center; padding:50px;'><h2>ไม่พบออเดอร์</h2></div>");
}

$order_id = (int)$_GET['order_id'];

/* ดึงข้อมูล order */
$orderRes = $conn->query("SELECT table_number, people_count, created_at FROM orders WHERE order_id=$order_id");
$orderInfo = $orderRes->fetch_assoc();

if(!$orderInfo){
    die("<div style='text-align:center; padding:50px;'><h2>ไม่พบข้อมูลออเดอร์</h2></div>");
}

/* ดึงรายการอาหาร */
$orderItems = $conn->query("
    SELECT menu.name, order_items.qty, order_items.price
    FROM order_items
    JOIN menu ON order_items.menu_id = menu.menu_id
    WHERE order_items.order_id=$order_id
");
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ใบเสร็จ - ตู้กับข้าวบ้านยาย</title>
    <style>
        body {
            font-family: 'Kanit', sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 20px 10px;
            color: #333;
        }

        .container {
            max-width: 400px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            position: relative;
        }

        /* ตกแต่งหัวใบเสร็จ */
        .receipt-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .receipt-header h2 {
            margin: 0;
            color: #8B4513;
            font-size: 22px;
        }

        .sub-title {
            color: #888;
            font-size: 14px;
            margin-top: 5px;
        }

        .order-meta {
            background: #f9f9f9;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            line-height: 1.6;
        }

        .item-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 15px;
        }

        .item-name {
            flex: 1;
            padding-right: 10px;
        }

        .item-price {
            font-weight: bold;
        }

        .total-section {
            margin-top: 20px;
            border-top: 2px dashed #eee;
            padding-top: 15px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 20px;
            font-weight: bold;
            color: #27ae60;
        }

        /* ปุ่มกดแบบ Responsive */
        .btn-group {
            display: flex;
            flex-direction: column; /* มือถือเรียงแนวตั้ง */
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            text-align: center;
            padding: 14px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            font-size: 16px;
            transition: 0.3s;
        }

        .btn-add {
            background: #8B4513;
            color: white;
        }

        .btn-view {
            background: #fff;
            color: #8B4513;
            border: 2px solid #8B4513;
        }

        .btn:active {
            transform: scale(0.98);
        }

        /* เมื่อขยายหน้าจอคอมพิวเตอร์ ให้ปุ่มเรียงแนวนอน */
        @media (min-width: 480px) {
            .btn-group {
                flex-direction: row;
            }
        }

        @media print {
            .btn-group { display: none; }
            body { background: white; padding: 0; }
            .container { box-shadow: none; max-width: 100%; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="receipt-header">
        <h2>ตู้กับข้าวบ้านยาย</h2>
        <div class="sub-title">ใบเสร็จรับเงิน / Receipt</div>
    </div>

    <div class="order-meta">
        <b>เลขที่ออเดอร์:</b> #<?php echo $order_id; ?><br>
        <b>โต๊ะ:</b> <?php echo htmlspecialchars($orderInfo['table_number']); ?><br>
        <b>เวลา:</b> <?php echo date("d/m/Y H:i", strtotime($orderInfo['created_at'])); ?> น.
    </div>

    <div class="items-list">
        <?php
        $total = 0;
        while($row = $orderItems->fetch_assoc()){
            $sum = $row['qty'] * $row['price'];
            $total += $sum;
        ?>
        <div class="item-row">
            <div class="item-name">
                <?php echo htmlspecialchars($row['name']); ?> 
                <span style="color: #999;">x<?php echo $row['qty']; ?></span>
            </div>
            <div class="item-price"><?php echo number_format($sum); ?> ฿</div>
        </div>
        <?php } ?>
    </div>

    <div class="total-section">
        <div class="total-row">
            <span>รวมทั้งหมด</span>
            <span><?php echo number_format($total); ?> บาท</span>
        </div>
    </div>

    <div class="btn-group">
        <a href="menu.php?table=<?php echo urlencode($orderInfo['table_number']); ?>" class="btn btn-add">
            ➕ สั่งเพิ่ม
        </a>
        <a href="my_orders.php?table=<?php echo urlencode($orderInfo['table_number']); ?>" class="btn btn-view">
            📋 ออเดอร์ของฉัน
        </a>
    </div>
    
    <p style="text-align: center; color: #aaa; font-size: 12px; margin-top: 20px;">
        ขอบคุณที่ใช้บริการค่ะ / Thank you
    </p>
</div>

</body>
</html>