<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สมัครสมาชิก</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .box {
            background: #ffffff;
            padding: 30px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
            box-sizing: border-box;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-top: 0;
        }

        .form-group {
            margin: 15px 0;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }

        input[type="text"],
        input[type="password"],
        input[type="tel"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 3px;
            box-sizing: border-box;
            font-size: 14px;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
        }

        button:hover {
            background: #0056b3;
        }

        .error {
            color: red;
            margin: 10px 0;
            padding: 10px;
            background: #ffe6e6;
            border-radius: 3px;
        }

        .text-center {
            text-align: center;
        }

        .muted {
            color: #6c757d;
            font-size: 14px;
        }

        a {
            color: #007bff;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        @media (max-width: 420px) {
            .box { padding: 20px; }
            input[type="text"], input[type="password"], input[type="tel"] { padding: 10px; }
            button { padding: 12px; }
        }
    </style>
</head>
<body>
    <div class="box">
        <h1>สมัครสมาชิก</h1>

        <?php
        // แสดงข้อความ error ถ้ามี ?e=1 หรือค่าที่ส่งมา
        if (isset($_GET['e'])) {
            $msg = $_GET['e'] == '1' ? 'เกิดข้อผิดพลาด กรุณาลองใหม่' : 'ข้อมูลไม่ถูกต้อง';
            echo '<div class="error">' . htmlspecialchars($msg) . '</div>';
        }
        ?>

        <form method="POST" action="register_save.php">
            <div class="form-group">
                <label for="username">ชื่อผู้ใช้</label>
                <input type="text" id="username" name="username" required placeholder="ตั้งชื่อผู้ใช้">
            </div>

            <div class="form-group">
                <label for="phone">เบอร์โทรศัพท์</label>
                <input type="tel" id="phone" name="phone" required placeholder="กรอกเบอร์โทรศัพท์">
            </div>

            <div class="form-group">
                <label for="fullname">ชื่อ-นามสกุล</label>
                <input type="text" id="fullname" name="fullname" required placeholder="ชื่อ-นามสกุล">
            </div>

            <div class="form-group">
                <label for="password">รหัสผ่าน</label>
                <input type="password" id="password" name="password" required placeholder="ตั้งรหัสผ่าน">
            </div>

            <div class="form-group">
                <label for="confirm_password">ยืนยันรหัสผ่าน</label>
                <input type="password" id="confirm_password" name="confirm_password" required placeholder="ยืนยันรหัสผ่าน">
            </div>

            <button type="submit">สมัครสมาชิก</button>

            <p class="text-center muted" style="margin-top:12px;">มีบัญชีแล้ว? <a href="login.php">เข้าสู่ระบบ</a></p>
        </form>
    </div>
</body>
</html>