<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$conn = new mysqli("127.0.0.1","root","","food_order",3307);
if($conn->connect_error) die("Database Connection Failed");
$conn->set_charset("utf8mb4");

$mode = $_SESSION['shop_mode'] ?? 'day';
$search = $_GET['search'] ?? "";
$category = $_GET['category'] ?? "";

$where = "WHERE (menu.shop_mode = '$mode' OR menu.shop_mode IS NULL OR menu.shop_mode = '')"; 
if($search != "") { $where .= " AND menu.name LIKE '%" . $conn->real_escape_string($search) . "%'"; }
if($category != "") { $where .= " AND menu.category_id = '" . $conn->real_escape_string($category) . "'"; }

$sql = "SELECT menu.*, categories.category_name FROM menu LEFT JOIN categories ON menu.category_id = categories.category_id $where ORDER BY menu.menu_id DESC";
$menus = $conn->query($sql);

$theme_color = ($mode == 'day') ? '#f59e0b' : '#3b82f6'; // สีส้มสำหรับ Day / สีฟ้าสำหรับ Night
?>

<style>
    /* 🌟 Root & Global Style */
    .manage-wrapper { font-family: 'Kanit', sans-serif; color: #334155; }
    
    /* 🔍 Search & Filter Bar */
    .top-bar {
        background: white; padding: 20px; border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 25px;
        display: flex; gap: 15px; align-items: center; flex-wrap: wrap;
    }

    .mode-indicator {
        font-size: 1.1rem; font-weight: 600; color: #1e293b;
        display: flex; align-items: center; gap: 8px; margin-right: 10px;
    }

    .custom-input {
        padding: 10px 15px; border-radius: 10px; border: 1px solid #e2e8f0;
        outline: none; transition: 0.3s; background: #f8fafc;
    }
    .custom-input:focus { border-color: <?php echo $theme_color; ?>; box-shadow: 0 0 0 3px <?php echo $theme_color; ?>20; }

    .btn-add {
        background: #10b981; color: white; border: none; padding: 10px 20px;
        border-radius: 10px; cursor: pointer; font-weight: 500; transition: 0.3s;
        display: flex; align-items: center; gap: 5px;
    }
    .btn-add:hover { background: #059669; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3); }

    /* 🥘 Menu Grid & Cards */
    .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 25px; }

    .menu-card {
        background: white; border-radius: 18px; padding: 12px;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid #f1f5f9; position: relative;
    }
    .menu-card:hover { transform: translateY(-8px); box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); }

    .image-container { position: relative; border-radius: 14px; overflow: hidden; height: 160px; }
    .menu-img { width: 100%; height: 100%; object-fit: cover; transition: 0.5s; }
    .menu-card:hover .menu-img { scale: 1.1; }

    .mode-badge {
        position: absolute; top: 10px; left: 10px; padding: 4px 10px;
        border-radius: 20px; font-size: 11px; font-weight: 600;
        backdrop-filter: blur(4px); background: rgba(255,255,255,0.85); color: #1e293b;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .menu-info { padding: 12px 5px 5px; }
    .menu-name { font-size: 1.05rem; font-weight: 600; color: #1e293b; margin-bottom: 4px; }
    .menu-cat { font-size: 0.85rem; color: #64748b; margin-bottom: 8px; display: block; }
    .menu-price { font-size: 1.2rem; font-weight: 700; color: #10b981; }

    /* ⚙️ Action Buttons */
    .btn-group { display: flex; gap: 8px; margin-top: 15px; }
    .action-btn {
        flex: 1; border: none; padding: 8px; border-radius: 8px;
        cursor: pointer; font-size: 13px; font-weight: 500; transition: 0.2s;
        display: flex; align-items: center; justify-content: center; gap: 4px;
    }
    .btn-toggle { background: #f1f5f9; color: #475569; }
    .btn-toggle:hover { background: #e2e8f0; }
    .btn-edit { background: #eff6ff; color: #2563eb; }
    .btn-edit:hover { background: #dbeafe; }
    .btn-delete { background: #fff1f2; color: #e11d48; }
    .btn-delete:hover { background: #ffe4e6; }

    /* 🌑 Disabled State */
    .card-disabled { opacity: 0.65; filter: grayscale(0.4); border: 1px dashed #cbd5e1; }
    .card-disabled::after { 
        content: "ปิดการขายอยู่"; position: absolute; top: 50%; left: 50%; 
        transform: translate(-50%, -50%) rotate(-15deg); background: rgba(225, 29, 72, 0.9);
        color: white; padding: 5px 15px; border-radius: 8px; font-size: 12px; font-weight: bold; pointer-events: none;
    }

    /* 📱 Responsive */
    @media (max-width: 640px) {
        .grid { grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 15px; }
        .image-container { height: 120px; }
        .menu-name { font-size: 0.95rem; }
        .top-bar { padding: 15px; flex-direction: column; align-items: stretch; }
        .mode-indicator { margin-bottom: 5px; justify-content: center; }
    }
</style>

<div class="manage-wrapper">
    <div class="top-bar">
        <div class="mode-indicator">
            <?php echo ($mode == 'day') ? '☀️ โหมดร้านอาหาร' : '🌙 โหมดร้านเหล้า'; ?>
        </div>

        <input type="text" id="mainSearch" class="custom-input" style="flex: 1; min-width: 200px;"
               placeholder="🔍 ค้นชื่อเมนู..." oninput="searchMenu(this.value)" 
               value="<?php echo htmlspecialchars($search); ?>">
        
        <select class="category custom-input" onchange="filterCategory(this.value)">
            <option value="">ทุกหมวดหมู่ (<?php echo ($mode=='day'?'กลางวัน':'กลางคืน'); ?>)</option>
            <?php 
            $cats = $conn->query("SELECT * FROM categories WHERE shop_mode = '$mode' OR shop_mode IS NULL OR shop_mode = '' ORDER BY category_name ASC");
            while($c = $cats->fetch_assoc()): ?>
                <option value="<?php echo $c['category_id']; ?>" <?php echo ($category == $c['category_id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($c['category_name']); ?>
                </option>
            <?php endwhile; ?>
        </select>
        
        <button class="btn-add" onclick="loadPage('add_menu.php')">
            <span>+</span> สร้างเมนูใหม่
        </button>
    </div>

    <div class="grid">
        <?php if($menus && $menus->num_rows > 0): ?>
            <?php while($m = $menus->fetch_assoc()): 
                $status = isset($m['status']) ? $m['status'] : 1; 
            ?>
                <div class="menu-card <?php echo ($status == 0) ? 'card-disabled' : ''; ?>">
                    <div class="image-container">
                        <img src="uploads/<?php echo $m['image'] ?: 'no-image.png'; ?>" 
                             class="menu-img"
                             onerror="this.src='https://placehold.co/300x200?text=No+Image'">
                        
                        <span class="mode-badge">
                            <?php echo ($m['shop_mode'] == 'night') ? '🌙 Night' : '☀️ Day'; ?>
                        </span>
                    </div>
                    
                    <div class="menu-info">
                        <div class="menu-name"><?php echo htmlspecialchars($m['name']); ?></div>
                        <span class="menu-cat"><?php echo htmlspecialchars($m['category_name'] ?: 'ไม่มีหมวดหมู่'); ?></span>
                        <div class="menu-price">฿<?php echo number_format($m['price'], 2); ?></div>

                        <div class="btn-group">
                            <button class="action-btn btn-toggle" onclick="toggleMenu(<?php echo $m['menu_id']; ?>)" title="เปิด/ปิดการมองเห็น">
                                <?php echo ($status == 1) ? '👁️' : '🚫'; ?>
                            </button>
                            <button class="action-btn btn-edit" onclick="loadPage('edit_menu.php?id=<?php echo $m['menu_id']; ?>')">
                                แก้ไข
                            </button>
                            <button class="action-btn btn-delete" onclick="deleteMenu(<?php echo $m['menu_id']; ?>)">
                                ลบ
                            </button>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="grid-column: 1/-1; text-align: center; padding: 80px 20px; background: white; border-radius: 20px; border: 2px dashed #e2e8f0;">
                 <div style="font-size: 50px; margin-bottom: 15px;">🔍</div>
                 <div style="font-size: 1.2rem; font-weight: 500; color: #64748b;">ไม่พบเมนูที่คุณกำลังหาอยู่</div>
                 <p style="color: #94a3b8; margin-top: 5px;">ลองเปลี่ยนคำค้นหา หรือเลือกหมวดหมู่ใหม่อีกครั้ง</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Logic สำหรับการทำงาน (ยังคงเดิมแต่ทำให้ลื่นไหลขึ้น)
function getCurrentParams() {
    const s = document.getElementById("mainSearch").value;
    const c = document.querySelector(".category").value;
    return `search=${encodeURIComponent(s)}&category=${c}`;
}

function refreshContent() {
    const params = getCurrentParams();
    if(typeof loadPage === 'function') {
        loadPage("manage_menu.php?" + params);
    }
}

function toggleMenu(id) {
    fetch("toggle_menu.php?id=" + id).then(() => refreshContent());
}

function deleteMenu(id) {
    if(confirm("❗ ยืนยันการลบเมนูนี้หรือไม่? ข้อมูลจะหายถาวร")) {
        fetch("delete_menu.php?id=" + id).then(() => refreshContent());
    }
}

let searchTimer;
function searchMenu(keyword) {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(refreshContent, 400); // ค้นหาหลังหยุดพิมพ์ 0.4 วินาที
}

function filterCategory() {
    refreshContent();
}
</script>