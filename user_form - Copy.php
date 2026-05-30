<?php
$conn = new mysqli("127.0.0.1", "root", "", "food_order", 3307);
$id = $_GET['id'] ?? null;
// ค่าเริ่มต้นสำหรับผู้ใช้ใหม่
$user = ['username'=>'','email'=>'','phone'=>'','role'=>'staff', 'profile_image'=>''];

if ($id) {
    $id = $conn->real_escape_string($id);
    $res = $conn->query("SELECT * FROM users WHERE id = $id");
    if($res->num_rows > 0) $user = $res->fetch_assoc();
}
?>

<style>
    .form-card { background: white; padding: 30px; border-radius: 20px; max-width: 500px; margin: 40px auto; box-shadow: 0 10px 25px rgba(0,0,0,0.1); font-family: 'Kanit'; }
    .form-group { margin-bottom: 18px; text-align: left; }
    .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #475569; }
    .form-group input, .form-group select { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 10px; box-sizing: border-box; }
    .btn-save-user { width: 100%; padding: 14px; background: #10b981; color: white; border: none; border-radius: 10px; font-weight: bold; cursor: pointer; font-size: 16px; transition: 0.3s; }
    .btn-save-user:hover { background: #059669; }
    .preview-img { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; margin-bottom: 10px; border: 2px solid #10b981; }
</style>

<div class="form-card">
    <h2 style="margin-top:0; text-align:center;"><?php echo $id ? '📝 แก้ไขข้อมูล' : '➕ เพิ่มผู้ใช้ใหม่'; ?></h2>
    
    <form id="userForm">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        
        <div style="text-align: center;">
            <?php if($user['profile_image']): ?>
                <img src="uploads/<?php echo $user['profile_image']; ?>" class="preview-img">
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>ชื่อผู้ใช้ (Username)</label>
            <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
        </div>

        <div class="form-group">
            <label>อีเมล (Email)</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
        </div>

        <div class="form-group">
            <label>รหัสผ่าน <?php echo $id ? '<span style="color:red; font-weight:normal;">(เว้นว่างถ้าไม่เปลี่ยน)</span>' : ''; ?></label>
            <input type="password" name="password" <?php echo $id ? '' : 'required'; ?>>
        </div>

        <div class="form-group">
            <label>เบอร์โทรศัพท์</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">
        </div>

        <div class="form-group">
            <label>บทบาทหน้าที่</label>
            <select name="role">
                <option value="staff" <?php echo ($user['role']=='staff')?'selected':''; ?>>พนักงาน (Staff)</option>
                <option value="admin" <?php echo ($user['role']=='admin')?'selected':''; ?>>ผู้ดูแลระบบ (Admin)</option>
            </select>
        </div>

        <div class="form-group">
            <label>รูปภาพโปรไฟล์</label>
            <input type="file" name="profile_image" accept="image/*">
        </div>

        <button type="submit" class="btn-save-user">บันทึกข้อมูล</button>
        <button type="button" onclick="loadPage('manage_users.php')" style="width:100%; background:none; border:none; color:#94a3b8; margin-top:15px; cursor:pointer;">ยกเลิก</button>
    </form>
</div>

<script>
document.getElementById('userForm').onsubmit = function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    
    fetch('save_user.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.text())
    .then(data => {
        if(data.trim() === "success") {
            alert('บันทึกข้อมูลเรียบร้อยแล้ว');
            loadPage('manage_users.php');
        } else {
            alert('เกิดข้อผิดพลาด: ' + data);
        }
    });
};
</script>