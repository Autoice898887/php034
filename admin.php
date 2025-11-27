<?php
session_start();
require 'connect.php';

// ตรวจสอบสิทธิ์ admin เท่านั้น
if (!isset($_SESSION['cus_id']) || $_SESSION['status'] !== 'admin') {
    header("Location: profile.php");
    exit();
}

$message = '';
$error = '';

// เพิ่ม user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_user') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $fullname = trim($_POST['fullname']);
    $phone = trim($_POST['phone']);

    if (!empty($username) && !empty($password) && !empty($fullname)) {
        // ตรวจสอบว่า username มีอยู่แล้วหรือไม่
        $check_sql = "SELECT * FROM customer WHERE username = ?";
        $check_stmt = $con->prepare($check_sql);
        $check_stmt->bind_param("s", $username);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            $error = "ชื่อผู้ใช้นี้มีอยู่แล้ว";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert_sql = "INSERT INTO customer (username, password, fullname, phone) VALUES (?, ?, ?, ?)";
            $insert_stmt = $con->prepare($insert_sql);
            $insert_stmt->bind_param("ssss", $username, $hashed_password, $fullname, $phone);
            
            if ($insert_stmt->execute()) {
                $message = "เพิ่มผู้ใช้สำเร็จ";
            } else {
                $error = "เกิดข้อผิดพลาด: " . $con->error;
            }
        }
    } else {
        $error = "กรุณากรอกข้อมูลให้ครบถ้วน";
    }
}

// ลบ user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_user') {
    $user_id = intval($_POST['user_id']);
    
    // ไม่ให้ลบ admin
    if ($user_id !== $_SESSION['cus_id']) {
        $delete_sql = "DELETE FROM customer WHERE customerID = ?";
        $delete_stmt = $con->prepare($delete_sql);
        $delete_stmt->bind_param("i", $user_id);
        
        if ($delete_stmt->execute()) {
            $message = "ลบผู้ใช้สำเร็จ";
        } else {
            $error = "เกิดข้อผิดพลาด: " . $con->error;
        }
    } else {
        $error = "ไม่สามารถลบผู้ใช้นี้ได้";
    }
}

// เปลี่ยนรหัสผ่าน
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'change_password') {
    $user_id = intval($_POST['user_id']);
    $new_password = trim($_POST['new_password']);
    
    if (!empty($new_password)) {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update_sql = "UPDATE customer SET password = ? WHERE customerID = ?";
        $update_stmt = $con->prepare($update_sql);
        $update_stmt->bind_param("si", $hashed_password, $user_id);
        
        if ($update_stmt->execute()) {
            $message = "เปลี่ยนรหัสผ่านสำเร็จ";
        } else {
            $error = "เกิดข้อผิดพลาด: " . $con->error;
        }
    } else {
        $error = "กรุณากรอกรหัสผ่านใหม่";
    }
}

// เปลี่ยนยศ/สถานะ
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'change_status') {
    $user_id = intval($_POST['user_id']);
    $new_status = trim($_POST['new_status']);
    
    // ไม่ให้เปลี่ยนสถานะ admin ของตัวเอง
    if ($user_id !== $_SESSION['cus_id']) {
        if (!empty($new_status) && in_array($new_status, ['admin', 'user'])) {
            $update_sql = "UPDATE customer SET status = ? WHERE customerID = ?";
            $update_stmt = $con->prepare($update_sql);
            $update_stmt->bind_param("si", $new_status, $user_id);
            
            if ($update_stmt->execute()) {
                $message = "เปลี่ยนยศสำเร็จ";
            } else {
                $error = "เกิดข้อผิดพลาด: " . $con->error;
            }
        } else {
            $error = "ยศไม่ถูกต้อง";
        }
    } else {
        $error = "ไม่สามารถเปลี่ยนยศของตัวเองได้";
    }
}

// ดึงรายชื่อผู้ใช้ทั้งหมด
$sql = "SELECT customerID, username, fullname, phone, status FROM customer ORDER BY customerID DESC";
$result = $con->query($sql);
$users = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการผู้ใช้ - Admin</title>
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
        }

        .admin-container {
            min-height: calc(100vh - 80px);
            padding: 2rem;
        }

        .section {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .section h2 {
            color: #1e3c72;
            margin-bottom: 1.5rem;
            font-weight: 700;
            border-bottom: 3px solid #2a5298;
            padding-bottom: 1rem;
        }

        .section h3 {
            color: #2a5298;
            font-weight: 600;
            margin-top: 1.5rem;
        }

        .form-label {
            color: #1e3c72;
            font-weight: 600;
        }

        .form-control {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 10px 15px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #2a5298;
            box-shadow: 0 0 0 3px rgba(42, 82, 152, 0.1);
        }

        .btn-primary {
            background: linear-gradient(90deg, #1e3c72, #2a5298);
            border: none;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(90deg, #2a5298, #1e3c72);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(42, 82, 152, 0.3);
        }

        .btn-danger {
            background: #e53935;
            border: none;
            font-weight: 600;
            padding: 8px 15px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-danger:hover {
            background: #c62828;
        }

        .btn-warning {
            background: #ffa726;
            border: none;
            font-weight: 600;
            padding: 8px 15px;
            border-radius: 8px;
            transition: all 0.3s ease;
            color: white;
        }

        .btn-warning:hover {
            background: #ff7043;
        }

        .btn-info {
            background: #29b6f6;
            border: none;
            font-weight: 600;
            padding: 8px 15px;
            border-radius: 8px;
            transition: all 0.3s ease;
            color: white;
        }

        .btn-info:hover {
            background: #0288d1;
        }

        .alert {
            border-radius: 10px;
            border: none;
            margin-bottom: 1.5rem;
        }

        .alert-success {
            background: #f1f8f4;
            color: #00897b;
        }

        .alert-danger {
            background: #fef5f5;
            color: #c62828;
        }

        .user-table {
            border-collapse: collapse;
            width: 100%;
        }

        .user-table thead {
            background: #f5f5f5;
        }

        .user-table th {
            color: #1e3c72;
            font-weight: 700;
            padding: 1rem;
            border-bottom: 2px solid #2a5298;
        }

        .user-table td {
            padding: 1rem;
            border-bottom: 1px solid #e0e0e0;
        }

        .user-table tr:hover {
            background: #f9f9f9;
        }

        .user-table .admin-badge {
            background: #2a5298;
            color: white;
            padding: 4px 8px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 600;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .modal-content {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .modal-header {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: white;
            border: none;
        }

        .modal-title {
            font-weight: 700;
        }

        .btn-close {
            filter: invert(1);
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Pro<span>Tech</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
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
                <li class="nav-item">
                    <a class="nav-link" href="admin.php" style="color: #ffc107 !important;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm3-8c0 1.66-1.34 3-3 3s-3-1.34-3-3 1.34-3 3-3 3 1.34 3 3z"></path>
                        </svg>
                        จัดการ
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">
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

<div class="container admin-container">
    <!-- ข้อความแจ้ง -->
    <?php if ($message): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- ส่วนเพิ่มผู้ใช้ -->
    <div class="section">
        <h2>➕ เพิ่มผู้ใช้ใหม่</h2>
        <form method="POST" class="row g-3">
            <input type="hidden" name="action" value="add_user">
            
            <div class="col-md-6">
                <label for="username" class="form-label">ชื่อผู้ใช้</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>

            <div class="col-md-6">
                <label for="password" class="form-label">รหัสผ่าน</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>

            <div class="col-md-6">
                <label for="fullname" class="form-label">ชื่อเต็ม</label>
                <input type="text" class="form-control" id="fullname" name="fullname" required>
            </div>

            <div class="col-md-6">
                <label for="phone" class="form-label">เบอร์โทรศัพท์</label>
                <input type="tel" class="form-control" id="phone" name="phone">
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-primary">เพิ่มผู้ใช้</button>
            </div>
        </form>
    </div>

    <!-- ส่วนจัดการผู้ใช้ -->
    <div class="section">
        <h2>👥 จัดการผู้ใช้</h2>
        
        <?php if (count($users) > 0): ?>
            <div class="table-responsive">
                <table class="user-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>ชื่อผู้ใช้</th>
                            <th>ชื่อเต็ม</th>
                            <th>เบอร์โทร</th>
                            <th>สถานะ</th>
                            <th>การจัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td>
                                    <?php echo $user['customerID']; ?>
                                    <?php if ($user['status'] === 'admin'): ?>
                                        <span class="admin-badge">ADMIN</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($user['username']); ?></td>
                                <td><?php echo htmlspecialchars($user['fullname']); ?></td>
                                <td><?php echo htmlspecialchars($user['phone'] ?? '—'); ?></td>
                                <td>
                                    <span style="<?php echo $user['status'] === 'admin' ? 'color: #ffa726; font-weight: 700;' : 'color: #2a5298; font-weight: 600;'; ?>">
                                        <?php echo htmlspecialchars($user['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#passwordModal<?php echo $user['customerID']; ?>">
                                            เปลี่ยนรหัส
                                        </button>
                                        <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#statusModal<?php echo $user['customerID']; ?>">
                                            เปลี่ยนยศ
                                        </button>
                                        <?php if ($user['status'] !== 'admin'): ?>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('ยืนยันการลบผู้ใช้นี้?');">
                                                <input type="hidden" name="action" value="delete_user">
                                                <input type="hidden" name="user_id" value="<?php echo $user['customerID']; ?>">
                                                <button type="submit" class="btn btn-danger btn-sm">ลบ</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>

                            <!-- Modal เปลี่ยนรหัสผ่าน -->
                            <div class="modal fade" id="passwordModal<?php echo $user['customerID']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">เปลี่ยนรหัสผ่าน - <?php echo htmlspecialchars($user['username']); ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form method="POST">
                                            <div class="modal-body">
                                                <input type="hidden" name="action" value="change_password">
                                                <input type="hidden" name="user_id" value="<?php echo $user['customerID']; ?>">
                                                
                                                <div class="mb-3">
                                                    <label for="pwd<?php echo $user['customerID']; ?>" class="form-label">รหัสผ่านใหม่</label>
                                                    <input type="password" class="form-control" id="pwd<?php echo $user['customerID']; ?>" name="new_password" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                                                <button type="submit" class="btn btn-primary">บันทึก</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal เปลี่ยนยศ -->
                            <div class="modal fade" id="statusModal<?php echo $user['customerID']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">เปลี่ยนยศ - <?php echo htmlspecialchars($user['username']); ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form method="POST">
                                            <div class="modal-body">
                                                <input type="hidden" name="action" value="change_status">
                                                <input type="hidden" name="user_id" value="<?php echo $user['customerID']; ?>">
                                                
                                                <div class="mb-3">
                                                    <label for="status<?php echo $user['customerID']; ?>" class="form-label">เลือกยศ</label>
                                                    <select class="form-control" id="status<?php echo $user['customerID']; ?>" name="new_status" required>
                                                        <option value="">-- เลือกยศ --</option>
                                                        <option value="user" <?php echo $user['status'] === 'user' ? 'selected' : ''; ?>>User</option>
                                                        <option value="admin" <?php echo $user['status'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                                                <button type="submit" class="btn btn-primary">บันทึก</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p style="color: #999;">ไม่มีผู้ใช้ในระบบ</p>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
