<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts - Prompt -->
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            height: 100vh;
            font-family: 'Prompt', sans-serif;
            background: #f5f5f5;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            display: flex;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            max-width: 1200px;
            width: 95%;
            height: 500px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }

        .login-left {
            flex: 1;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .login-left::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 500px;
            height: 500px;
            background: linear-gradient(135deg, rgba(255,255,255,0.1), rgba(255,255,255,0.05));
            border-radius: 50%;
        }

        .logo-section {
            position: relative;
            z-index: 2;
            text-align: center;
            color: white;
        }

        .logo-icon {
            font-size: 80px;
            margin-bottom: 20px;
            font-weight: 700;
            background: linear-gradient(135deg, #ffffff, #e8f0fe);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .logo-text {
            font-size: 48px;
            font-weight: 700;
            color: white;
            letter-spacing: 2px;
            margin: 0;
            text-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .logo-subtitle {
            font-size: 14px;
            color: rgba(255,255,255,0.8);
            margin-top: 8px;
            letter-spacing: 1px;
        }

        .login-right {
            flex: 1;
            padding: 50px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: white;
        }

        .login-right h2 {
            margin: 0 0 10px 0;
            font-weight: 700;
            color: #1e3c72;
            font-size: 28px;
        }

        .login-right p {
            margin: 0 0 30px 0;
            color: #999;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #1e3c72;
            font-weight: 500;
            font-size: 14px;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-family: 'Prompt', sans-serif;
            font-size: 14px;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        .form-control:focus {
            outline: none;
            border-color: #2a5298;
            box-shadow: 0 0 0 3px rgba(42, 82, 152, 0.1);
        }

        .btn-primary {
            width: 100%;
            padding: 12px;
            background: linear-gradient(90deg, #1e3c72, #2a5298);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-family: 'Prompt', sans-serif;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .btn-primary:hover {
            background: linear-gradient(90deg, #2a5298, #1e3c72);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(42, 82, 152, 0.3);
        }

        .form-footer {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: #999;
        }

        .form-footer a {
            color: #2a5298;
            text-decoration: none;
            font-weight: 500;
        }

        .form-footer a:hover {
            text-decoration: underline;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-danger {
            background: #fef5f5;
            color: #c62828;
            border: 1px solid #ef5350;
        }

        .alert-success {
            background: #f1f8f4;
            color: #00897b;
            border: 1px solid #4caf50;
        }

        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
                height: auto;
                width: 90%;
            }
            .login-left {
                min-height: 250px;
            }
            .login-right {
                padding: 40px 30px;
            }
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-left">
        <div class="logo-section">
            <div class="logo-icon">⚡</div>
            <h1 class="logo-text">ProTech</h1>
            <p class="logo-subtitle">PROFESSIONAL TECHNOLOGY</p>
        </div>
    </div>
    <div class="login-right">
        <h2>เข้าสู่ระบบ</h2>
        <p>ยินดีต้อนรับกลับ โปรดลงชื่อเข้าใช้งาน</p>
        <?php
        // แสดงข้อความจากการ redirect (error/success)
        if (isset($_GET['error']) && $_GET['error'] !== '') {
            $msg = htmlspecialchars($_GET['error']);
            echo "<div class=\"alert alert-danger\">{$msg}</div>";
        } elseif (isset($_GET['success']) && $_GET['success'] !== '') {
            $msg = htmlspecialchars($_GET['success']);
            echo "<div class=\"alert alert-success\">{$msg}</div>";
        }
        ?>
        <form method="POST" action="check_login.php">
            <div class="form-group">
                <label for="username" class="form-label">ชื่อผู้ใช้</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="กรอกชื่อผู้ใช้" required autofocus>
            </div>
            <div class="form-group">
                <label for="password" class="form-label">รหัสผ่าน</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="กรอกรหัสผ่าน" required>
            </div>
            <button type="submit" class="btn btn-primary">เข้าสู่ระบบ</button>
        </form>
        <div class="form-footer">
            ยังไม่มีบัญชี? <a href="register_form.php">สมัครสมาชิก</a> &middot; <a href="forgot_password.php">ลืมรหัสผ่าน?</a>
        </div>
    </div>
</div>

<!-- Bootstrap 5.3 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
