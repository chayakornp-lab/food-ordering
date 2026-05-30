<?php
session_start();

if(!isset($_SESSION['user'])){
header("Location: login.php");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>เลือกหน้าทำงาน</title>

<style>

body{
font-family:sans-serif;
background:linear-gradient(135deg,#8B4513,#c46a1a);
display:flex;
justify-content:center;
align-items:center;
height:100vh;
margin:0;
}

/* กล่อง */

.popup{
background:white;
padding:40px;
border-radius:14px;
text-align:center;
width:320px;
box-shadow:0 10px 25px rgba(0,0,0,0.25);
}

/* title */

h2{
margin-bottom:25px;
}

/* ปุ่ม */

button{
width:100%;
padding:16px;
margin-top:15px;
font-size:16px;
border:none;
border-radius:10px;
cursor:pointer;
display:flex;
align-items:center;
justify-content:center;
gap:10px;
font-weight:bold;
transition:0.2s;
}

/* hover effect */

button:hover{
transform:scale(1.03);
}

/* kitchen */

.kitchen{
background:#e67e22;
color:white;
}

/* dashboard */

.dashboard{
background:#27ae60;
color:white;
}

/* menu manage */

.menu{
background:#3498db;
color:white;
}

.icon{
font-size:20px;
}

</style>

</head>

<body>

<div class="popup">

<h2>เลือกหน้าทำงาน</h2>

<button class="kitchen"
onclick="location.href='kitchen.php'">

<span class="icon">👨‍🍳</span>
หน้าครัว

</button>

<button class="dashboard"
onclick="location.href='dashboard.php'">

<span class="icon">📊</span>
หลังร้าน / Dashboard

</button>

<button class="menu"
onclick="location.href='manage_menu.php'">

<span class="icon">🍜</span>
จัดการเมนูอาหาร

</button>

</div>

</body>
</html>