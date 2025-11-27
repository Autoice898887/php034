<?php
session_start();

// If not logged in, redirect to login page
if (empty($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Optionally refresh user info from database if available
$user = [
    'username' => $_SESSION['username'],
    'fullname' => $_SESSION['fullname'] ?? '',
    'phone'    => $_SESSION['phone'] ?? ''
];

if (file_exists(__DIR__ . '/connect.php')) {
    include_once __DIR__ . '/connect.php'; // should provide $con (mysqli)
    if (isset($con) && $con instanceof mysqli && !empty($_SESSION['cus_id'])) {
        $sql = "SELECT username, fullname, phone FROM `customer` WHERE customerID = ? LIMIT 1";
        $stmt = mysqli_prepare($con, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $_SESSION['cus_id']);
            if (mysqli_stmt_execute($stmt)) {
                $res = mysqli_stmt_get_result($stmt);
                if ($row = mysqli_fetch_assoc($res)) {
                    // update local user array (do not overwrite session unless desired)
                    $user['username'] = $row['username'];
                    $user['fullname'] = $row['fullname'];
                    $user['phone']    = $row['phone'];
                }
                mysqli_free_result($res);
            }
            mysqli_stmt_close($stmt);
        }
        // close connection (optional)
        // mysqli_close($con);
    }
}

// Helper to escape output
function e($v) {
    return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>หน้าแรก - ProTech</title>
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Prompt font -->
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <style>
        :root {
            --primary-700: #1e3c72;
            --primary-600: #2a5298;
        }
        body {
            font-family: 'Prompt', sans-serif;
            background: #f5f5f5;
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar {
            background: linear-gradient(135deg, var(--primary-700), var(--primary-600));
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }
        .navbar-brand { color: #fff !important; font-weight:700; }
        .main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 16px;
        }
        .card {
            max-width: 900px;
            width: 100%;
            border-radius: 14px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.08);
            overflow: hidden;
            display: flex;
        }
        .card-left {
            flex: 1;
            background: linear-gradient(135deg, var(--primary-700), var(--primary-600));
            color: white;
            padding: 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .card-left h2 { font-size: 36px; margin-bottom: 8px; }
        .card-left p { opacity: 0.9; margin-bottom: 0; }
        .card-right {
            flex: 1;
            background: #fff;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .info-row { margin-bottom: 14px; }
        .label { font-weight: 600; color: #666; font-size: 13px; text-transform: uppercase; letter-spacing: .6px; }
        .value { font-weight: 700; color: var(--primary-700); font-size: 18px; }
        .actions { margin-top: 18px; display:flex; gap:12px; flex-wrap:wrap; }
        .btn-logout { background:#e53935; border:none; color:#fff; }
        .btn-logout:hover { background:#c62828; }
        @media (max-width: 768px) {
            .card { flex-direction: column; }
            .card-left, .card-right { padding: 24px; }
            .card-left h2 { font-size: 28px; }
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="#">ProTech</a>
        <div class="ms-auto d-flex align-items-center gap-2">
            <span class="text-white me-3">สวัสดี, <?php echo e($user['fullname']); ?></span>
            <a class="btn btn-sm btn-light" href="profile.php">โปรไฟล์</a>
            <a class="btn btn-sm btn-logout" href="logout.php">ออกจากระบบ</a>
        </div>
    </div>
</nav>

<main class="main">
    <div class="card">
        <div class="card-left">
            <h2>ยินดีต้อนรับกลับ</h2>
            <p>ยินดีต้อนรับสู่แดชบอร์ดของคุณ — จัดการบัญชี ดูข้อมูล และเริ่มใช้งานได้ทันที</p>
        </div>
        <div class="card-right">
            <h3 style="margin-top:0;">แดชบอร์ดผู้ใช้</h3>

            <div class="info-row">
                <div class="label">ชื่อเต็ม</div>
                <div class="value"><?php echo e($user['fullname']); ?></div>
            </div>

            <div class="info-row">
                <div class="label">ชื่อผู้ใช้</div>
                <div class="value"><?php echo e($user['username']); ?></div>
            </div>

            <div class="info-row">
                <div class="label">เบอร์โทร</div>
                <div class="value"><?php echo e($user['phone']); ?></div>
            </div>

            <div class="actions">
                <a class="btn btn-primary" href="profile.php">ดูโปรไฟล์</a>
                <a class="btn btn-outline-secondary" href="register_form.php">สมัครสมาชิกอื่น</a>
                <a class="btn btn-logout" href="logout.php">ออกจากระบบ</a>
            </div>
        </div>
    </div>
</main>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>