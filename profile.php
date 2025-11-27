<?php
// 🟢 วาง session_start() บรรทัดแรก
session_start();

// 🛡️ ตรวจสอบสิทธิ์ — ต้องมีการล็อกอินก่อนถึงจะเข้าหน้านี้ได้
if (!isset($_SESSION['cus_id'])) {
    echo "<h2 style='color:red;'>กรุณาล็อกอินก่อนครับ</h2>";
    echo "<a href='login.php'>ไปหน้าล็อกอิน</a>"; // เปลี่ยนชื่อไฟล์ตามจริงของฟอร์มล็อกอิน
    exit();
}

// 🟢 ถ้าผ่านเงื่อนไขนี้ แสดงว่าล็อกอินแล้ว
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>หน้าสมาชิก (Profile)</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Prompt', sans-serif;
        background: #f5f5f5;
        margin: 0;
        padding: 0;
    }

    .navbar {
        background: linear-gradient(135deg, #1e3c72, #2a5298) !important;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        padding: 0.8rem 2rem;
    }

    .navbar-brand {
        font-weight: 700;
        font-size: 24px;
        color: white !important;
        letter-spacing: 1px;
    }

    .navbar-brand span {
        color: #ffc107;
    }

    .nav-link {
        color: white !important;
        font-weight: 500;
        margin-left: 1rem;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .nav-link:hover {
        color: #ffc107 !important;
        transform: translateY(-2px);
    }

    .btn-logout {
        background: #e53935;
        border: none;
        color: white;
        font-weight: 600;
        padding: 0.5rem 1.2rem;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .btn-logout:hover {
        background: #c62828;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(229, 57, 53, 0.3);
    }

    .profile-container {
        min-height: calc(100vh - 80px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }

    .profile-card {
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        max-width: 500px;
        width: 100%;
        padding: 2.5rem;
        background: white;
        border-left: 5px solid #2a5298;
    }

    .profile-card h3 {
        color: #1e3c72;
        margin-bottom: 1.5rem;
        font-weight: 700;
    }

    .profile-card h4 {
        color: #1e3c72;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .profile-info {
        background: #f9f9f9;
        padding: 1rem;
        border-radius: 10px;
        margin-bottom: 1rem;
        border-left: 4px solid #2a5298;
    }

    .profile-info label {
        color: #666;
        font-size: 13px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .profile-info p {
        color: #1e3c72;
        font-weight: 600;
        margin-bottom: 0;
        font-size: 16px;
    }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Pro<span>Tech</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="profile.php">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        โปรไฟล์
                    </a>
                </li>
                <?php if ($_SESSION['status'] === 'admin'): ?>
                <li class="nav-item">
                    <a class="nav-link" href="admin.php">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm3-8c0 1.66-1.34 3-3 3s-3-1.34-3-3 1.34-3 3-3 3 1.34 3 3z"></path>
                        </svg>
                        จัดการ
                    </a>
                </li>
                <?php endif; ?>
                <li class="nav-item">
                    <a class="btn-logout nav-link" href="logout.php">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                        ออกจากระบบ
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Profile Content -->
<div class="profile-container">
    <div class="profile-card text-center">
        <h3>👋 ยินดีต้อนรับ!</h3>
        
        <div class="profile-info">
            <label>ชื่อเต็ม</label>
            <p><?php echo htmlspecialchars($_SESSION['fullname']); ?></p>
        </div>
        
        <div class="profile-info">
            <label>ชื่อผู้ใช้</label>
            <p><?php echo htmlspecialchars($_SESSION['username']); ?></p>
        </div>

        <div class="profile-info">
            <label>ยศ / สถานะ</label>
            <p><?php 
                $status = htmlspecialchars($_SESSION['status']);
                $icon = $status === 'admin' ? '👑' : '👤';
                $color = $status === 'admin' ? '#ffa726' : '#2a5298';
                echo '<span style="color: ' . $color . '; font-weight: 700;">' . $icon . ' ' . $status . '</span>'; 
            ?></p>
        </div>

        <div style="margin-top: 2rem;">
            <p style="color: #999; font-size: 13px;">คุณสมบูรณ์ในการใช้งาน โปรดติดต่อเราหากมีข้อสงสัย</p>
        </div>
    </div>
</div>

</body>
</html>
