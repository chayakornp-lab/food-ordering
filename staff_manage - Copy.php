<?php
session_start();
$conn = new mysqli("127.0.0.1", "root", "", "food_order", 3307);
$conn->set_charset("utf8mb4");

// สมมติว่าเช็คสิทธิ์แอดมิน (ถ้าไม่ใช่แอดมินไม่ให้เข้า)
// if($_SESSION['role'] != 'admin') { die("สิทธิ์ไม่พอ"); }

// ดึงข้อมูลพนักงาน
$staffs = $conn->query("SELECT * FROM users WHERE role != 'customer' ORDER BY role ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>จัดการพนักงาน - ตู้กับข้าวบ้านยาย</title>
    <style>
        body { font-family: 'Kanit', sans-serif; background: #f4f7f6; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: auto; }
        .staff-card { background: white; border-radius: 15px; padding: 15px; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .staff-info b { font-size: 16px; color: #333; }
        .staff-info div { font-size: 13px; color: #888; }
        
        select { padding: 8px; border-radius: 8px; border: 1px solid #ddd; background: #fff; cursor: pointer; }
        .badge { font-size: 10px; padding: 3px 8px; border-radius: 5px; color: white; font-weight: bold; margin-left: 5px; }
        .bg-admin { background: #e74c3c; }
        .bg-chef { background: #f39c12; }
        .bg-waiter { background: #3498db; }
    </style>
</head>
<body>

<div class="container">
    <h2 style="text-align: center; color: #4b2e2b;">👥 จัดการหน้าที่พนักงาน</h2>
    <p style="text-align: center; color: #888; font-size: 14px;">แอดมินสามารถกำหนดตำแหน่งให้พนักงานได้ที่นี่</p>

    <?php while($row = $staffs->fetch_assoc()): 
        $role_class = "bg-" . $row['role'];
    ?>
    <div class="staff-card">
        <div class="staff-info">
            <b><?php echo htmlspecialchars($row['username']); ?></b>
            <span class="badge <?php echo $role_class; ?>"><?php echo strtoupper($row['role']); ?></span>
            <div>ไอดีพนักงาน: #<?php echo $row['user_id']; ?></div>
        </div>
        
        <div class="staff-action">
            <select onchange="updateRole(<?php echo $row['user_id']; ?>, this.value)">
                <option value="waiter" <?php if($row['role'] == 'waiter') echo 'selected'; ?>>Waiter (พนักงานเสิร์ฟ)</option>
                <option value="chef" <?php if($row['role'] == 'chef') echo 'selected'; ?>>Chef (ห้องเครื่อง)</option>
                <option value="admin" <?php if($row['role'] == 'admin') echo 'selected'; ?>>Admin (ผู้ดูแล)</option>
            </select>
        </div>
    </div>
    <?php endwhile; ?>
    
    <a href="order_manage.php" style="display: block; text-align: center; margin-top: 20px; color: #888; text-decoration: none;">← กลับหน้าจัดการออเดอร์</a>
</div>

<script>
function updateRole(userId, newRole) {
    if(confirm('ยืนยันการเปลี่ยนหน้าที่เป็น ' + newRole + ' ?')) {
        fetch('update_role_api.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'user_id=' + userId + '&role=' + newRole
        })
        .then(res => res.text())
        .then(data => {
            if(data === 'success') {
                alert('อัปเดตหน้าที่เรียบร้อย!');
                location.reload();
            } else {
                alert('เกิดข้อผิดพลาด: ' + data);
            }
        });
    }
}
</script>

</body>
</html>