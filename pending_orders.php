<?php

$conn = new mysqli("127.0.0.1","root","","food_order",3307);

$orders = $conn->query("
SELECT * FROM orders
WHERE status='pending'
ORDER BY order_id DESC
");

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>ออเดอร์กำลังทำ</title>

<style>

body{
font-family:sans-serif;
margin:0;
background:#f5f5f5;
}

.topbar{
background:#8B4513;
color:white;
padding:15px;
font-size:18px;
}

.container{
padding:15px;
}

.card{
background:white;
padding:15px;
margin-bottom:15px;
border-radius:10px;
}

</style>

</head>

<body>

<div class="topbar">
🍜 ออเดอร์กำลังทำ
</div>

<div class="container">

<?php while($order = $orders->fetch_assoc()){ ?>

<div class="card">

<h3>Order #<?php echo $order['order_id']; ?></h3>

โต๊ะ : <?php echo $order['table_number']; ?><br>
จำนวนคน : <?php echo $order['people_count']; ?>

<br><br>

<a href="receipt.php?order_id=<?php echo $order['order_id']; ?>">
ดูใบเสร็จ
</a>

</div>

<?php } ?>

</div>

</body>
</html>