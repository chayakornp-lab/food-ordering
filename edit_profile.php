<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// 1. เชื่อมต่อ DB
$conn = new mysqli("127.0.0.1", "root", "", "food_order", 3307);
$conn->set_charset("utf8mb4");

$u_id = $_SESSION['user_id'] ?? null;
if (!$u_id) exit("กรุณาเข้าสู่ระบบ");

// --- ส่วนประมวลผลการอัปเดต ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $image_name = $_POST['current_image']; // ค่าชื่อไฟล์เดิมจากฐานข้อมูล

    // ตรวจสอบว่ามีการอัปโหลดไฟล์รูปใหม่มาไหม
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        $target_dir = "uploads/";
        
        // สร้างโฟลเดอร์ถ้ายังไม่มี
        if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }

        $extension = pathinfo($_FILES["profile_pic"]["name"], PATHINFO_EXTENSION);
        $new_filename = "profile_" . $u_id . "_" . time() . "." . $extension;
        $target_file = $target_dir . $new_filename;

        if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file)) {
            // 🌟 เพิ่มเติม: ลบรูปเก่าทิ้ง (ถ้าไม่ใช่รูปเริ่มต้น) เพื่อประหยัดพื้นที่
            if (!empty($image_name) && file_exists($target_dir . $image_name)) {
                unlink($target_dir . $image_name);
            }
            $image_name = $new_filename;
        }
    }

    $update = $conn->prepare("UPDATE users SET username=?, email=?, profile_image=? WHERE id=?");
    $update->bind_param("sssi", $username, $email, $image_name, $u_id);
    
    if ($update->execute()) {
        exit("success");
    } else {
        exit("error");
    }
}

// ดึงข้อมูลมาโชว์ในฟอร์ม
$user = $conn->query("SELECT * FROM users WHERE id=$u_id")->fetch_assoc();

// จัดการเรื่องรูปภาพพรีวิว
$display_img = 'https://cdn-icons-png.flaticon.com/512/149/149071.png'; // รูป Default
if (!empty($user['profile_image']) && file_exists("uploads/" . $user['profile_image'])) {
    $display_img = 'uploads/' . $user['profile_image'];
}
?>

<div class="edit-container" style="max-width: 500px; margin: 40px auto; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <div class="edit-card" style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); text-align: center;">
        <h3 style="color: #4b2e2b; margin-bottom: 25px;">⚙️ แก้ไขข้อมูลส่วนตัว</h3>
        
        <form id="uploadForm" enctype="multipart/form-data">
            <div style="position: relative; display: inline-block; margin-bottom: 30px;">
                <div style="width: 130px; height: 130px; border-radius: 50%; overflow: hidden; border: 4px solid #f7f3ef; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                    <img id="preview" src="<?php echo $display_img; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <label for="file-input" style="position: absolute; bottom: 5px; right: 5px; background: #4b2e2b; color: white; width: 38px; height: 38px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; border: 3px solid white; transition: 0.3s;" onmouseover="this.style.background='#6b3e3a'" onmouseout="this.style.background='#4b2e2b'">
                    📷
                </label>
                <input id="file-input" type="file" name="profile_pic" accept="image/*" style="display: none;" onchange="previewImage(this)">
            </div>

            <input type="hidden" name="current_image" value="<?php echo htmlspecialchars($user['profile_image']); ?>">

            <div style="text-align: left; margin-bottom: 15px;">
                <label style="font-size: 14px; color: #666; font-weight: 600;">ชื่อผู้ใช้งาน</label>
                <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" style="width: 100%; padding: 12px; border-radius: 12px; border: 1px solid #ddd; margin-top: 5px; box-sizing: border-box; outline: none; transition: 0.3s;" onfocus="this.style.borderColor='#4b2e2b'">
            </div>

            <div style="text-align: left; margin-bottom: 25px;">
                <label style="font-size: 14px; color: #666; font-weight: 600;">อีเมล</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" style="width: 100%; padding: 12px; border-radius: 12px; border: 1px solid #ddd; margin-top: 5px; box-sizing: border-box; outline: none; transition: 0.3s;" onfocus="this.style.borderColor='#4b2e2b'">
            </div>

            <button type="submit" style="width: 100%; padding: 15px; background: #4b2e2b; color: white; border: none; border-radius: 12px; font-weight: bold; font-size: 16px; cursor: pointer; transition: 0.3s; box-shadow: 0 4px 10px rgba(75, 46, 43, 0.2);" onmouseover="this.style.background='#6b3e3a'" onmouseout="this.style.background='#4b2e2b'">
                บันทึกการเปลี่ยนแปลง
            </button>
            
            <a href="javascript:void(0)" onclick="loadPage('profile.php')" style="display: block; margin-top: 20px; color: #888; text-decoration: none; font-size: 14px; transition: 0.3s;" onmouseover="this.style.color='#4b2e2b'">
                ← กลับไปหน้าโปรไฟล์
            </a>
        </form>
    </div>
</div>

<script>
// ฟังก์ชันพรีวิวรูปภาพทันทีที่เลือกไฟล์
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) { 
            document.getElementById('preview').src = e.target.result; 
        }
        reader.readAsDataURL(input.files[0]);
    }
}

// ส่งข้อมูลแบบ AJAX (Fetch) เพื่อความลื่นไหล
document.getElementById('uploadForm').onsubmit = function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    
    fetch('edit_profile.php', { 
        method: 'POST', 
        body: formData 
    })
    .then(res => res.text())
    .then(data => {
        if(data.trim() === "success") {
            alert('อัปเดตข้อมูลสำเร็จ!');
            loadPage('profile.php'); // กลับไปหน้าโปรไฟล์เพื่อดูผล
        } else {
            alert('เกิดข้อผิดพลาดในการบันทึกข้อมูล');
        }
    })
    .catch(err => {
        console.error(err);
        alert('ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์ได้');
    });
};
</script>