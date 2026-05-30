<?php
$conn = new mysqli("127.0.0.1","root","","food_order",3307);
$conn->set_charset("utf8mb4");

// รับค่าจาก Filter
$filter = $_GET['filter'] ?? 'all';
$where = ($filter !== 'all') ? "WHERE shop_mode = '$filter'" : "";

$categories = $conn->query("
    SELECT * FROM categories 
    $where
    ORDER BY shop_mode ASC, category_id DESC
");
?>

<style>
    .page-title { font-size:22px; font-weight:bold; margin-bottom:20px; color: #4b2e2b; display: flex; align-items: center; gap: 10px; }
    
    /* 📱 Filter Tabs */
    .filter-tabs { display: flex; gap: 5px; margin-bottom: 15px; }
    .tab-btn { 
        padding: 8px 16px; border-radius: 20px; border: 1px solid #ddd; background: white; 
        cursor: pointer; font-family: 'Kanit'; font-size: 14px; transition: 0.2s;
    }
    .tab-btn.active { background: #4b2e2b; color: white; border-color: #4b2e2b; }

    /* ADD BOX - Responsive */
    .add-box {
        background:white; padding:20px; border-radius:12px;
        box-shadow:0 2px 8px rgba(0,0,0,0.05); margin-bottom:20px;
        display:flex; gap:10px; align-items:center; flex-wrap: wrap;
    }
    .add-input { flex: 1; min-width: 200px; padding:11px; border:1px solid #ddd; border-radius:8px; outline: none; }
    .add-select { padding:10px; border:1px solid #f59e0b; border-radius:8px; background: #fffcf0; cursor: pointer; }
    .add-btn { background:#22c55e; border:none; color:white; padding:11px 20px; border-radius:8px; cursor:pointer; font-weight:bold; }

    /* TABLE - Responsive */
    .table-container { overflow-x: auto; background:white; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05); }
    table { width:100%; border-collapse:collapse; min-width: 600px; }
    th { text-align:left; padding:15px; border-bottom:2px solid #eee; background: #fafafa; font-size: 14px; }
    td { padding:12px 15px; border-bottom:1px solid #eee; }

    .edit-form { display:flex; gap:8px; align-items:center; width: 100%; }
    .edit-input { flex: 1; padding:8px; border:1px solid #ddd; border-radius:6px; min-width: 120px; }
    .edit-select { padding:7px; border:1px solid #ddd; border-radius:6px; background: #f9f9f9; }

    .btn { border:none; padding:7px 14px; border-radius:6px; color:white; cursor:pointer; font-size:13px; font-weight: 500; }
    .edit { background:#2563eb; }
    .delete { background:#dc2626; padding: 7px 10px; }

    .badge { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 500; white-space: nowrap; }
    .badge-day { background: #fef3c7; color: #92400e; }
    .badge-night { background: #dbeafe; color: #1e40af; }

    @media (max-width: 600px) {
        .add-box { flex-direction: column; align-items: stretch; }
        .add-input, .add-select, .add-btn { width: 100%; }
        .edit-form { flex-wrap: wrap; }
        .edit-input { width: 100%; flex: none; }
    }
</style>

<div class="page-title">
    <span>📂 จัดการหมวดหมู่</span>
</div>

<div class="filter-tabs">
    <button class="tab-btn <?= $filter=='all'?'active':'' ?>" onclick="loadPage('manage_categories.php?filter=all')">ทั้งหมด</button>
    <button class="tab-btn <?= $filter=='day'?'active':'' ?>" onclick="loadPage('manage_categories.php?filter=day')">☀️ Day</button>
    <button class="tab-btn <?= $filter=='night'?'active':'' ?>" onclick="loadPage('manage_categories.php?filter=night')">🌙 Night</button>
</div>

<form onsubmit="event.preventDefault(); submitForm(this, 'add_category.php')">
    <div class="add-box">
        <input class="add-input" type="text" name="name" placeholder="ชื่อหมวดหมู่ใหม่ เช่น กับข้าว, เครื่องดื่ม..." required>
        
        <select name="shop_mode" class="add-select" required>
            <option value="day">☀️ กลางวัน (ร้านอาหาร)</option>
            <option value="night">🌙 กลางคืน (ร้านเหล้า)</option>
        </select>

        <button class="add-btn" type="submit">
            + เพิ่มหมวดหมู่
        </button>
    </div>
</form>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th width="70">ID</th>
                <th width="100">โหมด</th>
                <th>จัดการชื่อหมวดหมู่ และ โหมด</th>
                <th width="80" style="text-align:center;">ลบ</th>
            </tr>
        </thead>
        <tbody>
            <?php while($c=$categories->fetch_assoc()){ ?>
            <tr>
                <td><span style="color:#888; font-size:12px;">#<?= $c['category_id'] ?></span></td>
                
                <td>
                    <?php if($c['shop_mode'] == 'night'): ?>
                        <span class="badge badge-night">🌙 Night</span>
                    <?php else: ?>
                        <span class="badge badge-day">☀️ Day</span>
                    <?php endif; ?>
                </td>

                <td>
                    <form onsubmit="event.preventDefault(); submitForm(this, 'update_category.php')" class="edit-form">
                        <input type="hidden" name="id" value="<?= $c['category_id'] ?>">
                        <input class="edit-input" name="name" value="<?= htmlspecialchars($c['category_name']) ?>" required>
                        
                        <select name="shop_mode" class="edit-select">
                            <option value="day" <?= $c['shop_mode'] == 'day' ? 'selected' : '' ?>>Day</option>
                            <option value="night" <?= $c['shop_mode'] == 'night' ? 'selected' : '' ?>>Night</option>
                        </select>

                        <button class="btn edit">บันทึก</button>
                    </form>
                </td>

                <td style="text-align:center;">
                    <button class="btn delete" onclick="if(confirm('ยืนยันการลบ? เมนูในหมวดนี้จะกลายเป็นไม่มีหมวดหมู่')) deleteCategory(<?= $c['category_id'] ?>)">
                        🗑️
                    </button>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<script>
// ฟังก์ชันช่วยโหลดหน้า (ปรับตามที่คุณใช้จริงในโปรเจกต์)
function submitForm(form, action) {
    const formData = new FormData(form);
    fetch(action, {
        method: 'POST',
        body: formData
    }).then(() => loadPage('manage_categories.php?filter=<?= $filter ?>'));
}

function deleteCategory(id) {
    fetch('delete_category.php?id=' + id)
    .then(() => loadPage('manage_categories.php?filter=<?= $filter ?>'));
}
</script>