<?php
session_start();

// 1. เชื่อมต่อฐานข้อมูล
$conn = new mysqli("127.0.0.1", "root", "", "food_order", 3307);
if($conn->connect_error) die("Database Error");
$conn->set_charset("utf8mb4");

if(isset($_POST['email'])){
    $email = $_POST['email'];
    $password = $_POST['password']; // แนะนำ: ในระบบจริงควรใช้ password_verify()

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND password = ?");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if($user){
        $_SESSION['user_id'] = $user['id']; 
        $_SESSION['email']   = $user['email'];
        $_SESSION['role']    = $user['role'];

        header("Location: index.php");
        exit();
    } else {
        $error = "อีเมลหรือรหัสผ่านไม่ถูกต้อง";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ - ตู้กับข้าวบ้านยาย</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4b2e2b;
            --accent-color: #b85c1c;
            --success-color: #28a745;
            --bg-color: #f4f1ee;
        }

        body {
            font-family: 'Kanit', sans-serif;
            background: linear-gradient(135deg, var(--accent-color) 0%, #8e4412 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            overflow: hidden;
        }

        /* ตกแต่งพื้นหลังเล็กน้อย */
        body::before {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            top: -100px;
            left: -100px;
        }

        .card {
            background: white;
            padding: 40px;
            border-radius: 24px;
            width: 100%;
            max-width: 360px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            position: relative;
            z-index: 1;
        }

        .logo-area {
            font-size: 40px;
            margin-bottom: 10px;
        }

        h3 { 
            color: var(--primary-color); 
            margin: 0 0 30px 0; 
            font-size: 26px; 
            font-weight: 600;
        }

        .input-group {
            position: relative;
            margin-bottom: 15px;
            text-align: left;
        }

        .input-group input {
            width: 100%;
            padding: 14px 15px;
            border: 2px solid #eee;
            border-radius: 12px;
            box-sizing: border-box;
            font-size: 16px;
            font-family: 'Kanit';
            transition: 0.3s;
            outline: none;
        }

        .input-group input:focus {
            border-color: var(--accent-color);
            background: #fffaf7;
        }

        /* สไตล์ปุ่มตาดูรหัสผ่าน */
        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #ccc;
            user-select: none;
        }

        .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 5px;
            font-size: 14px;
            color: #666;
        }

        .login-btn {
            background: var(--success-color);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 12px;
            cursor: pointer;
            width: 100%;
            font-weight: 600;
            font-size: 18px;
            margin-top: 25px;
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
            transition: 0.3s;
        }

        .login-btn:hover {
            background: #218838;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(40, 167, 69, 0.4);
        }

        .home-link {
            display: block;
            margin-top: 20px;
            color: var(--primary-color);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: 0.2s;
        }

        .home-link:hover {
            color: var(--accent-color);
        }

        .error-msg {
            background: #fff2f2;
            color: #d9534f;
            padding: 12px;
            border-radius: 10px;
            font-size: 14px;
            margin-top: 20px;
            border: 1px solid #fbdada;
            animation: shake 0.5s;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
    </style>
</head>
<body>

<div class="card">
    <div class="logo-area">🥘</div>
    <h3>ตู้กับข้าวบ้านยาย</h3>

    <form method="POST">
        <div class="input-group">
            <input type="email" name="email" placeholder="อีเมลผู้ใช้งาน" required 
                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
        </div>

        <div class="input-group">
            <input type="password" name="password" id="password" placeholder="รหัสผ่าน" required>
            <span class="toggle-password" onclick="togglePass()">👁️</span>
        </div>

        <div class="options">
            <label style="display: flex; align-items: center; gap: 5px; cursor: pointer;">
                <input type="checkbox" name="remember"> จดจำฉัน
            </label>
            <a href="#" style="color: #999; text-decoration: none;">ลืมรหัสผ่าน?</a>
        </div>

        <button type="submit" class="login-btn">เข้าสู่ระบบ</button>
    </form>

    <a href="menu.php" class="home-link">← กลับไปหน้าเลือกเมนู</a>

    <?php if(isset($error)){ ?>
        <div class="error-msg">⚠️ <?php echo $error ?></div>
    <?php } ?>
</div>

<script>
    function togglePass() {
        const passInput = document.getElementById('password');
        const toggleBtn = document.querySelector('.toggle-password');
        
        if (passInput.type === 'password') {
            passInput.type = 'text';
            toggleBtn.textContent = '🔒';
        } else {
            passInput.type = 'password';
            toggleBtn.textContent = '👁️';
        }
    }
</script>

</body>
</html>