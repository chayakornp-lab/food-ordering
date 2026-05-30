<?php
session_start();
$conn = new mysqli("127.0.0.1", "root", "", "food_order", 3307);
$conn->set_charset("utf8mb4");

// 1. โครงสร้างหลัก: เลขโต๊ะ
if(isset($_GET['table'])){
    $table = intval($_GET['table']);
    $_SESSION['table_number'] = $table;
}
$table = $_SESSION['table_number'] ?? 0;

// 2. โครงสร้างหลัก: ระบบดึงโหมดร้าน (Day/Night)
$get_mode = $conn->query("SELECT setting_value FROM shop_settings WHERE setting_key = 'current_mode'");
$mode_data = $get_mode->fetch_assoc();
$mode = $mode_data['setting_value'] ?? 'day';

// 3. ปรับสีตามโหมด (Day/Night)
if ($mode == 'night') {
    $shop_name = "เรินเก่าสงขลา";
    $primary = "#818cf8"; $bg = "#0f172a"; $card = "#1e293b"; $text = "#f1f5f9";
    $gradient = "linear-gradient(135deg, #1e1b4b 0%, #312e81 100%)";
    
    // --- เพิ่ม: ชุดแบนเนอร์โหมดกลางคืน ---
    $banners = [
        ['img' => 'banner-night1.png', 'text' => 'เรินเก่า: ดื่มด่ำบรรยากาศยามค่ำคืน'],
        ['img' => 'banner-night2.png', 'text' => 'เครื่องดื่มสูตรพิเศษ ลด 15% หลัง 2 ทุ่ม']
    ];
} else {
    $shop_name = "ตู้กับข้าวบ้านยาย";
    $primary = "#d97706"; $bg = "#fcfaf7"; $card = "#ffffff"; $text = "#1e293b";
    $gradient = "linear-gradient(135deg, #8B4513 0%, #b85c1c 100%)";
    
    // --- เพิ่ม: ชุดแบนเนอร์โหมดกลางวัน (ข้อมูลเดิมของคุณ) ---
    $banners = [
        ['img' => 'banner-img5.png', 'text' => 'ยายลดให้ 10% เมื่อสั่งคู่เครื่องดื่ม'],
        ['img' => 'banner-img4.png', 'text' => 'เช็คอิน/แชร์โพสต์ ลดทันที 10%'],
        ['img' => 'banner-img2.png', 'text' => 'นักเรียน-นักศึกษา ลด 10%'],
        ['img' => 'banner-img3.png', 'text' => 'สะสมแต้ม 5 กล่อง ฟรี 1 กล่อง'],
        ['img' => 'banner-img1.png', 'text' => 'คูปองเหมาจ่าย 500 ได้ 550'],
        ['img' => 'banner-img6.png', 'text' => 'สั่ง 2 กล่องคู่เครื่องดื่ม ลด 10%']
    ];
}

$categories = $conn->query("SELECT * FROM categories WHERE shop_mode = '$mode' ORDER BY category_id ASC");
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <title><?php echo $shop_name; ?></title>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>
    
    <style>
        :root { --primary: <?php echo $primary; ?>; --bg: <?php echo $bg; ?>; --card: <?php echo $card; ?>; --text: <?php echo $text; ?>; }
        body { margin:0; font-family: 'Kanit', sans-serif; background: var(--bg); color: var(--text); padding-bottom: 90px; transition: 0.3s; }

        .header { background: <?php echo $gradient; ?>; color: white; padding: 15px 20px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 1000; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .staff-btn { background: white; color: var(--primary); padding: 6px 15px; border-radius: 20px; text-decoration: none; font-size: 13px; font-weight: bold; }

        /* Banner Section */
        .banner-slider { margin-bottom: 5px; }
        .banner-slide { height: 300px; position: relative; overflow: hidden; }
        .banner-img { width: 100%; height: 100%; object-fit: cover; }
        .banner-overlay { position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(transparent, rgba(0,0,0,0.8)); color: white; padding: 20px; }

        /* Category Tabs */
        .tabs { display: flex; overflow-x: auto; gap: 10px; background: var(--bg); padding: 15px; position: sticky; top: 58px; z-index: 999; scrollbar-width: none; }
        .tab { padding: 8px 20px; background: var(--card); border-radius: 50px; cursor: pointer; white-space: nowrap; color: var(--text); font-weight: 500; border: 1px solid rgba(0,0,0,0.05); }
        .tab.active { background: var(--primary); color: white; }

        /* Premium Grid Menu Box */
        .container { padding: 0 15px; }
        .menu-list { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; }
        .menu-box { background: var(--card); border-radius: 15px; overflow: hidden; position: relative; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid rgba(0,0,0,0.02); display: flex; flex-direction: column; }
        
        .box-img-wrap { width: 100%; padding-top: 100%; position: relative; overflow: hidden; }
        .box-img { position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; }
        
        .badge { position: absolute; top: 8px; right: 8px; background: #ff4757; color: white; width: 22px; height: 22px; border-radius: 50%; display: none; align-items: center; justify-content: center; font-size: 11px; font-weight: bold; border: 2px solid white; z-index: 2; }

        .box-info { padding: 10px; flex: 1; }
        .box-name { font-size: 14px; font-weight: 600; margin-bottom: 5px; height: 40px; overflow: hidden; }
        .box-price-row { display: flex; justify-content: space-between; align-items: center; }
        .box-price { color: var(--primary); font-weight: 700; font-size: 15px; }
        .add-btn { background: var(--primary); border: none; color: white; width: 30px; height: 30px; border-radius: 10px; cursor: pointer; font-weight: bold; }

        #cart-button { position: fixed; bottom: 85px; right: 20px; background: var(--primary); width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; color: white; box-shadow: 0 5px 15px rgba(0,0,0,0.2); z-index: 950; }
        #cart-count { position: absolute; top: -5px; right: -5px; background: #ff4757; color: white; font-size: 12px; padding: 2px 7px; border-radius: 50%; border: 2px solid white; }
        #cart { position: fixed; left: 0; right: 0; bottom: -100%; background: var(--card); border-radius: 20px 20px 0 0; padding: 20px; transition: 0.4s ease; max-height: 70vh; overflow-y: auto; z-index: 1001; }
        #cart.show { bottom: 0; }
        #cart-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: none; z-index: 1000; }

        .bottom-menu { position: fixed; bottom: 0; left: 0; right: 0; height: 65px; background: var(--card); border-top: 1px solid rgba(0,0,0,0.1); display: flex; justify-content: space-around; align-items: center; z-index: 900; }
        .bottom-menu a { text-decoration: none; color: var(--text); font-size: 11px; text-align: center; opacity: 0.6; }
    </style>
</head>
<body>

<div id="cart-overlay" onclick="toggleCart()"></div>

<div class="header">
    <div style="font-size: 13px;">โต๊ะ: <?php echo $table ?></div>
    <div style="font-weight: 800;"><?php echo $shop_name ?></div>
    <a href="login.php" class="staff-btn">👨‍🍳 Staff</a>
</div>

<div class="banner-slider">
    <?php foreach($banners as $b): ?>
    <div class="banner-slide">
        <img src="uploads/<?php echo $b['img']; ?>" onerror="this.src='https://placehold.co/600x300?text=Promotion'" class="banner-img">
        <div class="banner-overlay"><h3><?php echo $b['text']; ?></h3></div>
    </div>
    <?php endforeach; ?>
</div>

<div class="tabs">
    <?php if($categories): $categories->data_seek(0); while($cat = $categories->fetch_assoc()): ?>
    <div class="tab" onclick="showCategory(<?php echo $cat['category_id']; ?>,this)">
        <?php echo $cat['category_name']; ?>
    </div>
    <?php endwhile; endif; ?>
</div>

<div class="container">
    <?php if($categories): $categories->data_seek(0); while($cat = $categories->fetch_assoc()): $cid = $cat['category_id']; ?>
    <div class="menu-list" id="cat_<?php echo $cid; ?>" style="display:none">
        <?php
        $menus = $conn->query("SELECT * FROM menu WHERE category_id=$cid AND shop_mode='$mode' AND status=1 ORDER BY menu_id DESC");
        while($m = $menus->fetch_assoc()):
        ?>
        <div class="menu-box">
            <span class="badge" id="badge<?php echo $m['menu_id']; ?>">0</span>
            <div class="box-img-wrap">
                <img class="box-img" src="uploads/<?php echo $m['image'] ?: 'no-image.png'; ?>" onerror="this.src='https://placehold.co/300x300?text=Food'">
            </div>
            <div class="box-info">
                <div class="box-name"><?php echo $m['name']; ?></div>
                <div class="box-price-row">
                    <div class="box-price"><?php echo number_format($m['price']); ?>.-</div>
                    <button class="add-btn" onclick="plus(<?php echo $m['menu_id']; ?>, '<?php echo addslashes($m['name']); ?>', <?php echo $m['price']; ?>)">+</button>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php endwhile; endif; ?>
</div>

<div id="cart-button" onclick="toggleCart()">🛒 <span id="cart-count">0</span></div>

<div id="cart">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px; border-bottom:1px solid #eee; padding-bottom:10px;">
        <h3 style="margin:0;">🛒 สรุปรายการ</h3>
        <button onclick="toggleCart()" style="background:none; border:none; font-size:25px;">&times;</button>
    </div>
    <div id="cart-items"></div>
    <div id="total" style="font-size:20px; font-weight:bold; margin:15px 0; text-align:right; color:var(--primary);">0 ฿</div>
    <button onclick="submitOrder()" style="width:100%; background:#27ae60; color:white; border:none; padding:15px; border-radius:12px; font-size:16px; font-weight:bold;">✅ ยืนยันสั่งอาหาร</button>
</div>

<div class="bottom-menu">
    <a href="menu.php" style="opacity:1; color:var(--primary);">🏠<div>เมนู</div></a>
    <a href="#" onclick="toggleCart()">🛒<div>ตะกร้า</div></a>
    <a href="my_orders.php">📋<div>ออเดอร์</div></a>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

<script>
$(document).ready(function(){
    $('.banner-slider').slick({ dots:true, infinite:true, autoplay:true, autoplaySpeed:3000, arrows:false });
});

let cart={}; let prices={}; let names={};
let currentMode = "<?php echo $mode; ?>";

function checkMode() {
    fetch('check_mode.php').then(r => r.text()).then(m => {
        if(m.trim() !== currentMode && m.trim() !== "") location.reload();
    });
}
setInterval(checkMode, 3000);

function plus(id,name,price){
    cart[id] = (cart[id] || 0) + 1;
    prices[id]=price; names[id]=name;
    updateUI(id);
}
function minus(id){
    if(cart[id]) { cart[id]--; if(cart[id]<=0) delete cart[id]; }
    updateUI(id);
}
function updateUI(id){
    let b = document.getElementById("badge"+id);
    if(b) { b.innerText = cart[id] || 0; b.style.display = cart[id] > 0 ? 'flex' : 'none'; }
    updateCart();
}
function updateCart(){
    let div=document.getElementById("cart-items");
    let total=0; let count=0;
    div.innerHTML="";
    for(let id in cart){
        let sum = cart[id] * prices[id];
        total += sum; count += cart[id];
        div.innerHTML += `
            <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                <div style="flex:1;"><b>${names[id]}</b><br>${prices[id]} ฿</div>
                <div style="display:flex; align-items:center; gap:10px;">
                    <button onclick="minus(${id})" style="width:25px; height:25px; border-radius:5px; border:1px solid #ccc;">-</button>
                    <span>${cart[id]}</span>
                    <button onclick="plus(${id},'${names[id]}',${prices[id]})" style="width:25px; height:25px; border-radius:5px; background:var(--primary); color:white; border:none;">+</button>
                </div>
            </div>`;
    }
    document.getElementById("total").innerText = total.toLocaleString() + " ฿";
    document.getElementById("cart-count").innerText = count;
}
function toggleCart(){ 
    document.getElementById("cart").classList.toggle("show");
    document.getElementById("cart-overlay").style.display = document.getElementById("cart").classList.contains("show") ? "block" : "none"; 
}
function showCategory(id,el){
    document.querySelectorAll(".menu-list").forEach(x=>x.style.display="none");
    document.querySelectorAll(".tab").forEach(x=>x.classList.remove("active"));
    document.getElementById("cat_"+id).style.display="grid";
    el.classList.add("active");
}
function submitOrder(){
    if(Object.keys(cart).length===0) return alert("เลือกอาหารก่อนนะค๊าบ");
    fetch("create_order.php",{
        method:"POST", headers:{"Content-Type":"application/json"},
        body:JSON.stringify({ cart:cart, table_number:<?php echo $table ?> })
    }).then(r=>r.text()).then(id=>{
        if(!isNaN(id)) window.location.href="receipt.php?order_id="+id; else alert(id);
    });
}
window.onload=()=>{ let t=document.querySelector(".tab"); if(t) t.click(); }
</script>
</body>
</html>