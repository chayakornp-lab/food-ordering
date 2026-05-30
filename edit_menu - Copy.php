<?php
$conn = new mysqli("127.0.0.1","root","","food_order",3307);
$conn->set_charset("utf8mb4");

if (!isset($_GET['id'])) { die("Error: ไม่พบ ID"); }
$id = $_GET['id'];

// 1. โหลดข้อมูลเมนู
$menu = $conn->query("SELECT * FROM menu WHERE menu_id=$id")->fetch_assoc();

// 2. ดึงข้อมูลหมวดหมู่ทั้งหมด
$all_categories = [];
$cat_query = $conn->query("SELECT * FROM categories");
while($row = $cat_query->fetch_assoc()){
    $all_categories[] = $row;
}
?>

<style>
    /* 🎨 ตกแต่ง UI ใหม่ */
    .form-card { 
        background: #ffffff; 
        padding: 40px; 
        border-radius: 20px; 
        max-width: 550px; 
        box-shadow: 0 10px 25px rgba(0,0,0,0.1); 
        margin: 30px auto;
        font-family: 'Kanit', sans-serif;
    }
    .form-header {
        text-align: center;
        margin-bottom: 30px;
    }
    .form-header h2 { color: #1e293b; margin: 0; font-size: 24px; }
    .form-header p { color: #64748b; font-size: 14px; margin-top: 5px; }

    .form-group { margin-bottom: 20px; }
    .form-group label { 
        display: block; 
        margin-bottom: 8px; 
        font-weight: 600; 
        color: #334155;
        font-size: 15px;
    }
    .form-group input, .form-group select { 
        width: 100%; 
        padding: 12px 15px; 
        border-radius: 10px; 
        border: 2px solid #e2e8f0; 
        box-sizing: border-box; 
        transition: all 0.3s;
        font-size: 16px;
    }
    .form-group input:focus, .form-group select:focus {
        border-color: #2563eb;
        outline: none;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
    }

    .image-upload-section {
        background: #f8fafc;
        padding: 20px;
        border-radius: 12px;
        border: 2px dashed #cbd5e1;
        text-align: center;
    }
    .preview-img { 
        width: 150px; 
        height: 150px; 
        object-fit: cover;
        border-radius: 12px; 
        margin-top: 15px; 
        border: 3px solid white;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    .button-group { display: flex; gap: 10px; margin-top: 30px; }
    .save-btn { 
        flex: 2;
        background: #2563eb; 
        color: white; 
        border: none; 
        padding: 14px; 
        border-radius: 10px; 
        cursor: pointer; 
        font-weight: bold; 
        font-size: 16px;
        transition: background 0.2s;
    }
    .save-btn:hover { background: #1d4ed8; }
    
    .cancel-btn { 
        flex: 1;
        background: #f1f5f9; 
        color: #64748b; 
        border: none; 
        padding: 14px; 
        border-radius: 10px; 
        cursor: pointer; 
        font-weight: bold;
    }
    .cancel-btn:hover { background: #e2e8f0; }

    /* ตกแต่ง Select โหมดร้าน */
    #shop_mode {
        background-color: #fffbeb;
        border-color: #fde68a;
        color: #92400e;
        font-weight: bold;
    }
</style>

<div class="form-card">
    <div class="form-header">
        <h2>📝 แก้ไขข้อมูลเมนู</h2>
        <p>ระบุรายละเอียดด้านล่างเพื่ออัปเดตรายการอาหาร</p>
    </div>

    <form id="editMenuForm" onsubmit="updateMenu(event)" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $menu['menu_id']; ?>">

        <div class="form-group">
            <label>ชื่อเมนูอาหาร</label>
            <input type="text" name="name" placeholder="เช่น ข้าวกะเพราหมูสับ" value="<?php echo htmlspecialchars($menu['name']); ?>" required>
        </div>

        <div class="form-group">
            <label>ราคา (บาท)</label>
            <input type="number" name="price" placeholder="0.00" value="<?php echo $menu['price']; ?>" required>
        </div>

        <div class="form-group">
            <label>ช่วงเวลาที่เปิดขาย</label>
            <select name="shop_mode" id="shop_mode" onchange="filterCategories()">
                <option value="day" <?php if($menu['shop_mode'] == 'day') echo "selected"; ?>>☀️ ขายกลางวัน (ร้านอาหาร)</option>
                <option value="night" <?php if($menu['shop_mode'] == 'night') echo "selected"; ?>>🌙 ขายกลางคืน (ร้านเหล้า)</option>
            </select>
        </div>

        <div class="form-group">
            <label>หมวดหมู่เมนู</label>
            <select name="category_id" id="category_select" required>
                </select>
        </div>

        <div class="form-group">
            <label>รูปภาพประกอบ</label>
            <div class="image-upload-section">
                <input type="file" name="image" id="imageInput" onchange="previewImage(event)" style="font-size: 14px;">
                <br>
                <img id="preview" class="preview-img" 
                     src="uploads/<?php echo $menu['image'] ?: 'no-image.png'; ?>"
                     onerror="this.src='https://placehold.co/300x300?text=No+Image'">
            </div>
        </div>

        <div class="button-group">
            <button type="button" class="cancel-btn" onclick="loadPage('manage_menu.php')">ยกเลิก</button>
            <button type="submit" class="save-btn">💾 บันทึกการแก้ไข</button>
        </div>
    </form>
</div>

<script>
const categories = <?php echo json_encode($all_categories); ?>;
const currentCategoryId = "<?php echo $menu['category_id']; ?>";

function filterCategories() {
    const shopModeSelect = document.getElementById('shop_mode');
    const categorySelect = document.getElementById('category_select');
    
    if (!shopModeSelect || !categorySelect) return;

    const selectedMode = shopModeSelect.value;
    categorySelect.innerHTML = ''; 

    const filtered = categories.filter(cat => cat.shop_mode === selectedMode);

    if (filtered.length === 0) {
        const opt = document.createElement('option');
        opt.value = "";
        opt.text = "-- ไม่มีหมวดหมู่ --";
        categorySelect.appendChild(opt);
        return;
    }

    filtered.forEach(cat => {
        const option = document.createElement('option');
        option.value = cat.category_id;
        option.text = cat.category_name;
        // 🌟 Auto-select ค่าเดิมจากฐานข้อมูล
        if(cat.category_id == currentCategoryId) {
            option.selected = true;
        }
        categorySelect.appendChild(option);
    });
}

// 🌟 สั่งให้ทำงานทันทีที่สคริปต์โหลดเสร็จ (แก้ปัญหาไม่ต้องคลิกสลับโหมด)
filterCategories();

function previewImage(event){
    const reader = new FileReader();
    reader.onload = function(){
        const output = document.getElementById('preview');
        output.src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
}

function updateMenu(e) {
    e.preventDefault();
    const saveBtn = e.target.querySelector('.save-btn');
    saveBtn.innerHTML = "⌛ กำลังบันทึก...";
    saveBtn.disabled = true;

    const formData = new FormData(document.getElementById('editMenuForm'));

    fetch('update_menu.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.text())
    .then(data => {
        if(data.trim() === "success") {
            alert("✅ อัปเดตข้อมูลเมนูเรียบร้อยแล้ว!");
            loadPage('manage_menu.php');
        } else {
            alert("❌ เกิดข้อผิดพลาด: " + data);
            saveBtn.innerHTML = "💾 บันทึกการแก้ไข";
            saveBtn.disabled = false;
        }
    })
    .catch(err => {
        alert("⚠️ ไม่สามารถเชื่อมต่อเซิร์ฟเวอร์ได้");
        saveBtn.disabled = false;
    });
}
</script>