<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// 1. เชื่อมต่อฐานข้อมูล
$conn = new mysqli("127.0.0.1", "root", "", "food_order", 3307);
$conn->set_charset("utf8mb4");

// 2. ดึง ID จาก Session
$u_id = $_SESSION['user_id'] ?? null;

if ($u_id) {
    // ดึงข้อมูลครบทุกอย่าง รวมถึง profile_image
    $stmt = $conn->prepare("SELECT username, email, role, profile_image FROM users WHERE id = ?");
    $stmt->bind_param("i", $u_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
}

// 3. ถ้าไม่พบข้อมูล หรือ Session หลุด
if (!$user) {
    echo "<div style='text-align:center; padding:50px; background:white; border-radius:20px; margin:20px;'>
            <h2 style='color:#4b2e2b;'>❌ ไม่พบข้อมูล (ID: " . htmlspecialchars($u_id) . ")</h2>
            <p>กรุณาลอง Logout แล้ว Login ใหม่อีกครั้งครับ</p>
            <a href='logout.php' style='color:#4b2e2b; font-weight:bold;'>ออกจากระบบ</a>
          </div>";
    exit;
}
?>

<style>
    .pf-wrapper { max-width: 500px; margin: 40px auto; animation: fadeIn 0.4s ease-out; }
    
    .pf-header-card {
        background: #fff; border-radius: 25px; padding: 50px 20px; text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin-bottom: 25px; border: 1px solid rgba(0,0,0,0.02);
    }

    /* วงกลมรูปโปรไฟล์ */
    .pf-avatar {
        width: 140px; height: 140px; background: #fdf2e9; border-radius: 50%;
        margin: 0 auto 20px; display: flex; align-items: center; justify-content: center;
        font-size: 70px; color: #4b2e2b; border: 6px solid #f7f3ef;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        overflow: hidden; /* ป้องกันรูปเบี้ยวออกนอกวงกลม */
    }
    
    .pf-avatar img { width: 100%; height: 100%; object-fit: cover; }

    .pf-role-badge {
        display: inline-block; background: #4b2e2b; color: #fff; padding: 5px 20px;
        border-radius: 50px; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 15px;
    }

    .pf-name { font-size: 32px; font-weight: bold; color: #333; margin: 0; }
    .pf-email { color: #999; margin-top: 8px; font-size: 18px; }

    /* ปุ่มเมนู */
    .pf-action-item {
        display: flex; align-items: center; background: #fff; padding: 20px 25px;
        border-radius: 18px; text-decoration: none; color: #333; border: 1px solid rgba(0,0,0,0.05);
        transition: all 0.3s ease; box-shadow: 0 4px 10px rgba(0,0,0,0.02);
    }
    .pf-action-item:hover { background: #fdf2e9; border-color: #4b2e2b; transform: translateX(8px); }

    .pf-icon-box {
        width: 45px; height: 45px; background: #fdf2e9; color: #4b2e2b; border-radius: 12px;
        display: flex; align-items: center; justify-content: center; margin-right: 20px; font-size: 22px;
    }
    .pf-label { flex: 1; font-weight: 500; font-size: 17px; }
    .pf-arrow { color: #ccc; font-size: 22px; font-weight: bold; }

    @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
</style>

<div class="pf-wrapper">
    <div class="pf-header-card">
        <div class="pf-avatar">
            <?php 
            $img_name = $user['profile_image'];
            if (!empty($img_name) && file_exists("uploads/" . $img_name)) {
                echo '<img src="uploads/' . htmlspecialchars($img_name) . '" alt="Profile">';
            } else {
                echo '👤';
            }
            ?>
        </div>

        <div class="pf-role-badge">
            <?php echo strtoupper($user['role'] ?? 'USER'); ?>
        </div>
        
        <h2 class="pf-name"><?php echo htmlspecialchars($user['username']); ?></h2>
        <p class="pf-email"><?php echo htmlspecialchars($user['email']); ?></p>
    </div>

    <div class="pf-action-list">
        <a href="javascript:void(0)" onclick="loadPage('edit_profile.php')" class="pf-action-item">
            <div class="pf-icon-box">⚙️</div>
            <div class="pf-label">แก้ไขข้อมูลส่วนตัว</div>
            <div class="pf-arrow">›</div>
        </a>
    </div>
</div>