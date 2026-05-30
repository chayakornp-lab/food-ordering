<?php
session_start();
$conn = new mysqli("127.0.0.1","root","","food_order",3307);
$conn->set_charset("utf8mb4");

$current_mode = $_SESSION['shop_mode'] ?? 'day';
$cat_sql = "SELECT * FROM categories ORDER BY category_name ASC";
$categories = $conn->query($cat_sql);
?>

<div class="add-menu-container">
    <div class="form-card">
        <div class="form-header">
            <h2>✨ เพิ่มเมนูใหม่</h2>
            <p>เลือกโหมด Day/Night ให้ถูกต้อง เมนูจึงจะแสดงผล</p>
        </div>

        <form id="menuForm" onsubmit="saveMenu(event)">
            <div class="form-group">
                <label>ชื่อเมนูอาหาร</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>ราคา (บาท)</label>
                    <input type="number" name="price" class="form-control" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>หมวดหมู่</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">-- เลือกหมวดหมู่ --</option>
                        <?php while($row = $categories->fetch_assoc()): ?>
                            <option value="<?php echo $row['category_id']; ?>"><?php echo htmlspecialchars($row['category_name']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>

            <div class="form-group mode-select-box">
                <label>โหมดการขาย (Shop Mode)</label>
                <select name="shop_mode" class="form-control highlight-select">
                    <option value="day" <?php echo ($current_mode == 'day') ? 'selected' : ''; ?>>☀️ กลางวัน (โหมดร้านอาหาร)</option>
                    <option value="night" <?php echo ($current_mode == 'night') ? 'selected' : ''; ?>>🌙 กลางคืน (โหมดร้านเหล้า)</option>
                </select>
            </div>

            <div class="form-group">
                <label>รูปภาพประกอบ</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>

            <div class="form-actions">
                <button type="button" class="btn-cancel" onclick="loadPage('manage_menu.php')">ยกเลิก</button>
                <button type="submit" class="btn-submit">💾 บันทึกเมนู</button>
            </div>
        </form>
    </div>
</div>

<script>
function saveMenu(e) {
    e.preventDefault();
    const formData = new FormData(document.getElementById('menuForm'));

    // แก้ไขชื่อไฟล์เป็น save_menu.php ให้ตรงกับไฟล์ที่คุณมี
    fetch('save_menu.php', {
        method: 'POST',
        body: formData
    })
    .then(res => {
        if (!res.ok) throw new Error('ไม่พบไฟล์ save_menu.php (404)');
        return res.text();
    })
    .then(data => {
        if(data.trim() === "success") {
            alert("✅ เพิ่มเมนูเรียบร้อยแล้ว");
            loadPage('manage_menu.php'); 
        } else {
            alert("❌ ระบบแจ้งว่า: " + data);
        }
    })
    .catch(err => alert("⚠️ " + err.message));
}
</script>

<style>
    .add-menu-container { display: flex; justify-content: center; padding: 20px; font-family: 'Kanit', sans-serif; }
    .form-card { background: white; width: 100%; max-width: 500px; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
    .form-control { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 10px; box-sizing: border-box; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    .mode-select-box { background: #fff9e6; padding: 15px; border-radius: 10px; border: 1px solid #ffeeba; }
    .highlight-select { border: 2px solid #f59e0b !important; }
    .form-actions { display: flex; gap: 10px; margin-top: 20px; }
    .btn-submit { flex: 2; background: #10b981; color: white; border: none; padding: 12px; border-radius: 10px; cursor: pointer; font-weight: bold; }
    .btn-cancel { flex: 1; background: #eee; border: none; padding: 12px; border-radius: 10px; cursor: pointer; }
</style>