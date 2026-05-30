<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$conn = new mysqli("127.0.0.1", "root", "", "food_order", 3307);
if($conn->connect_error) die("Database Error");
$conn->set_charset("utf8mb4");

$sql = "SELECT * FROM users ORDER BY role DESC, username ASC";
$result = $conn->query($sql);
?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap');
    
    :root { 
        --primary: #6366f1; 
        --primary-dark: #4f46e5;
        --secondary: #64748b; 
        --bg: #f8fafc; 
        --danger: #ef4444;
        --success: #22c55e;
    }

    .user-container { 
        max-width: 1100px; 
        margin: auto; 
        padding: 40px 20px; 
        font-family: 'Kanit', sans-serif; 
        background-color: var(--bg);
    }

    /* Header Section */
    .header-box { 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        margin-bottom: 30px; 
    }
    
    /* 🔥 ปรับ Header ให้รองรับมือถือ */
    @media (max-width: 600px) {
        .header-box { flex-direction: column; align-items: flex-start; gap: 15px; }
        .btn-add-user { width: 100%; justify-content: center; }
    }

    .btn-add-user { 
        background: var(--primary); 
        color: white; 
        border: none; 
        padding: 12px 24px; 
        border-radius: 14px; 
        cursor: pointer; 
        font-weight: 500; 
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px -1px rgba(99, 102, 241, 0.4);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* 🔥 ส่วนที่แก้ไข: ระบบเลื่อนตาราง (Responsive Table) */
    .table-card { 
        background: white; 
        border-radius: 24px; 
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05); 
        border: 1px solid rgba(226, 232, 240, 0.8); 
        overflow: hidden; 
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto; /* เปิดให้เลื่อนซ้าย-ขวาได้ */
        -webkit-overflow-scrolling: touch;
    }

    .user-table { 
        width: 100%; 
        border-collapse: collapse; 
        text-align: left; 
        min-width: 700px; /* 🔥 บังคับความกว้างขั้นต่ำเพื่อให้เลื่อนได้ในมือถือ */
    }

    .user-table th { 
        background: #f8fafc; 
        padding: 20px; 
        color: var(--secondary); 
        font-size: 13px; 
        text-transform: uppercase; 
        border-bottom: 2px solid #f1f5f9;
        white-space: nowrap;
    }

    .user-table td { 
        padding: 18px 20px; 
        border-bottom: 1px solid #f1f5f9; 
        vertical-align: middle; 
        white-space: nowrap; /* 🔥 กันตัวหนังสือตัดบรรทัดจนเสียทรง */
    }

    /* ปรับแต่ง Scrollbar สำหรับมือถือให้ดูสวยขึ้น */
    .table-responsive::-webkit-scrollbar { height: 6px; }
    .table-responsive::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }

    /* ข้อมูลสมาชิก (Avatar) */
    .avatar-wrapper { display: flex; align-items: center; gap: 15px; }
    .user-avatar { width: 52px; height: 52px; border-radius: 16px; object-fit: cover; background: #f1f5f9; border: 2px solid white; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    .user-name { font-weight: 600; color: #1e293b; font-size: 15.5px; }
    .user-email { font-size: 13px; color: var(--secondary); }

    /* Badge & Buttons */
    .badge { padding: 6px 14px; border-radius: 12px; font-size: 12.5px; font-weight: 500; display: inline-flex; align-items: center; gap: 6px; }
    .badge-admin { background: #eef2ff; color: #4f46e5; border: 1px solid #e0e7ff; }
    .badge-staff { background: #f0fdf4; color: #16a34a; border: 1px solid #dcfce7; }

    .action-group { display: flex; justify-content: center; gap: 8px; }
    .btn-icon { width: 40px; height: 40px; border-radius: 12px; border: none; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: 0.2s; font-size: 16px; }
    .btn-edit { background: #f0f7ff; color: #3b82f6; }
    .btn-delete { background: #fff1f2; color: #ef4444; }
</style>

<div class="user-container">
    <div class="header-box">
        <h2><span style="background: white; padding: 10px; border-radius: 14px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">👥</span> จัดการพนักงาน</h2>
        <?php if ($_SESSION['role'] === 'admin'): ?>
            <button class="btn-add-user" onclick="loadPage('user_form.php')">
                <span>➕</span> เพิ่มสมาชิกใหม่
            </button>
        <?php endif; ?>
    </div>

    <div class="table-card">
        <div class="table-responsive">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>ข้อมูลสมาชิก</th>
                        <th>เบอร์โทรศัพท์</th>
                        <th>บทบาทหน้าที่</th>
                        <th style="text-align: center;">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result->num_rows > 0): ?>
                        <?php while($user = $result->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <div class="avatar-wrapper">
                                        <img src="uploads/<?php echo $user['profile_image'] ?: 'default-user.png'; ?>" 
                                             class="user-avatar" 
                                             onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($user['username']); ?>&background=random&bold=true&rounded=true'">
                                        <div>
                                            <div class="user-name"><?php echo htmlspecialchars($user['username']); ?></div>
                                            <div class="user-email"><?php echo htmlspecialchars($user['email']); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-size: 14px; color: #475569;">
                                        <?php echo $user['phone'] ? '📞 '.$user['phone'] : '<span style="color:#cbd5e1">—</span>'; ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge <?php echo ($user['role'] == 'admin') ? 'badge-admin' : 'badge-staff'; ?>">
                                        <?php echo ($user['role'] == 'admin') ? '🔑 Admin' : '🧑‍🍳 Staff'; ?>
                                    </span>
                                </td>
                                <td style="width: 120px;">
                                    <div class="action-group">
                                        <?php if ($_SESSION['role'] === 'admin'): ?>
                                            <button class="btn-icon btn-edit" title="แก้ไข" onclick="loadPage('user_form.php?id=<?php echo $user['id']; ?>')">✏️</button>
                                            <button class="btn-icon btn-delete" title="ลบ" onclick="deleteUser(<?php echo $user['id']; ?>)">🗑️</button>
                                        <?php else: ?>
                                            <span style="color: #cbd5e1; font-size: 12px; font-style: italic;">🔒 อ่านอย่างเดียว</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 50px; color: #94a3b8;">ไม่พบข้อมูลพนักงานในระบบ</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>