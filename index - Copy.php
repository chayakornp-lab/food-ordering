<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$current_mode = $_SESSION['shop_mode'] ?? 'day';
// ดึงค่า role มาจาก session
$user_role = $_SESSION['role'] ?? 'staff'; 

$conn = new mysqli("127.0.0.1","root","","food_order",3307);
if($conn->connect_error) die("Database Error");
?>
<!DOCTYPE html>
<html lang="th">
    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจัดการร้านอาหาร</title>
    <style>
        body { margin:0; font-family:sans-serif; background:#f7f3ef; display:flex; overflow-x: hidden; }
        
        /* 🍔 ส่วนปุ่มเบอร์เกอร์ (Header สำหรับ Mobile) */
        .mobile-header {
            display: none;
            width: 100%;
            height: 60px;
            background: <?= ($current_mode == 'night') ? '#1a1a2e' : '#4b2e2b'; ?>;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1100;
            padding: 0 15px;
            align-items: center;
            box-sizing: border-box;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        .burger-btn { font-size: 28px; color: white; cursor: pointer; background: none; border: none; }
        .mobile-logo { color: white; font-weight: bold; margin-left: 15px; font-size: 18px; }

        /* 🎨 Sidebar */
        .sidebar { 
            width:230px; 
            background: <?= ($current_mode == 'night') ? '#1a1a2e' : '#4b2e2b'; ?>; 
            height:100vh; 
            padding:20px 15px; 
            position:fixed; 
            left: 0;
            color:white;
            display: flex;
            flex-direction: column; 
            box-sizing: border-box;
            z-index: 1050;
            transition: transform 0.3s ease;
        }

        .logo { font-size:22px; font-weight:bold; text-align:center; margin-bottom:20px; }
        .mode-container { display: flex; background: rgba(0,0,0,0.2); padding: 5px; border-radius: 12px; margin-bottom: 25px; }
        .mode-btn { flex: 1; padding: 8px; border: none; border-radius: 8px; cursor: pointer; font-size: 14px; transition: 0.3s; color: #ccc; background: transparent; }
        .mode-btn.active-day { background: #ffcc00; color: #4b2e2b; font-weight: bold; }
        .mode-btn.active-night { background: #4b6699; color: white; font-weight: bold; }
        
        .menu-top { flex-grow: 1; } 
        .menu-bottom { border-top: 1px solid rgba(255,255,255,0.1); padding-top: 15px; margin-bottom: 10px; }
        
        .menu a { display:flex; align-items:center; gap:10px; padding:12px 15px; margin-bottom:10px; text-decoration:none; color:#e7d8d6; border-radius:10px; cursor:pointer; transition: all 0.3s ease; font-size: 14px; }
        .menu a:hover { background: rgba(255,255,255,0.1); color:white; }
        .menu a.active { background: <?= ($current_mode == 'night') ? '#4b6699' : '#6b3e3a'; ?> !important; color: white !important; font-weight: bold; box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
        
        .btn-logout { color: #ff9999 !important; }
        .btn-logout:hover { background: #853a3a !important; }

        .main { margin-left:230px; padding:30px; width:calc(100% - 230px); box-sizing: border-box; }
        #content { background:white; padding:20px; border-radius:15px; min-height:80vh; box-shadow:0 4px 15px rgba(0,0,0,0.05); }

        @media (max-width: 768px) {
            .mobile-header { display: flex; }
            .sidebar { transform: translateX(-100%); }
            .sidebar.active { transform: translateX(0); }
            .main { margin-left: 0; width: 100%; padding: 80px 15px 20px 15px; }
        }
    </style>
</head>
<body>

<div class="mobile-header">
    <button class="burger-btn" onclick="toggleSidebar()">☰</button>
    <div class="mobile-logo">ตู้กับข้าวบ้านยาย</div>
</div>

<div class="sidebar" id="sidebar">
    <div class="logo">ตู้กับข้าว<br>บ้านยาย</div>

    <div class="mode-container">
        <button onclick="changeMode('day')" class="mode-btn <?= ($current_mode == 'day') ? 'active-day' : ''; ?>">☀️ Day</button>
        <button onclick="changeMode('night')" class="mode-btn <?= ($current_mode == 'night') ? 'active-night' : ''; ?>">🌙 Night</button>
    </div>
    
    <div class="menu menu-top">
        <a onclick="loadPage('order_manage.php', this)">🧾 ดูออเดอร์อาหาร</a>
        <a onclick="loadPage('orders_done.php', this)">🍳 ดูออเดอร์สำเร็จ</a>
        <a onclick="loadPage('manage_menu.php', this)">🍜 จัดการเมนู</a>
        <a onclick="loadPage('manage_category.php', this)">📋 จัดการหมวดหมู่</a>
        
        <a onclick="loadPage('create_qr.php', this)">📱 สร้าง QR Code</a>
        
        <?php if ($user_role === 'admin'): ?>
            <div style="padding: 10px 15px; font-size: 11px; color: rgba(255,255,255,0.4); text-transform: uppercase; letter-spacing: 1px; margin-top: 10px; border-top: 1px solid rgba(255,255,255,0.05);">Admin Tools</div>
            <a onclick="loadPage('manage_users.php', this)">👤 จัดการผู้ใช้งาน</a>
            <a onclick="loadPage('dashboard.php', this)">📊 แดชบอร์ด</a>
        <?php endif; ?>
    </div>

    <div class="menu menu-bottom">
        <a onclick="loadPage('profile.php', this)">👤 โปรไฟล์ส่วนตัว</a>
        <a href="logout.php" class="btn-logout">🚪 ออกจากระบบ</a>
    </div>
</div>

<div class="main">
    <div id="content"></div>
</div>

<script>
window.onload = () => {
    const role = '<?= $user_role ?>';
    // สำหรับหน้าแรก ถ้าเป็น staff ให้ไปหน้าจัดการออเดอร์เลย
    const startPage = (role === 'admin') ? 'dashboard.php' : 'order_manage.php';
    loadPage(startPage, null);
};

function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('active');
}

function changeMode(mode) {
    fetch('switch_mode.php?mode=' + mode)
    .then(res => res.text())
    .then(data => {
        location.reload();
    });
}

function loadPage(url, element) {
    if (element) {
        const allMenus = document.querySelectorAll('.menu a');
        allMenus.forEach(menu => menu.classList.remove('active'));
        element.classList.add('active');
        
        if (window.innerWidth <= 768) {
            document.getElementById('sidebar').classList.remove('active');
        }
    }

    fetch(url)
    .then(response => response.text())
    .then(html => {
        const contentDiv = document.getElementById('content');
        contentDiv.innerHTML = html;

        const scripts = contentDiv.querySelectorAll('script');
        scripts.forEach(oldScript => {
            const newScript = document.createElement('script');
            if (oldScript.src) { newScript.src = oldScript.src; } 
            else { newScript.text = oldScript.text; }
            document.body.appendChild(newScript).parentNode.removeChild(newScript);
        });
    })
    .catch(error => console.warn('Error loading page:', error));
}
</script>
</body>
</html>