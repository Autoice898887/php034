<?php
/**
 * usermanger.php
 * Simple user management page for admins.
 *
 * Requirements:
 * - Assumes `connect.php` creates $con (mysqli) and sets charset utf8mb4.
 * - Assumes `customer` table with primary key `customerID` and columns:
 *     username, password, fullname, phone
 * - Protects with session-based admin check (either $_SESSION['is_admin'] === true
 *   or username === 'admin').
 *
 * Warning: This is a single-file manager (list / add / edit / delete).
 * For production, separate API endpoints, stronger auth, CSRF storage, and logging are recommended.
 */

session_start();
include_once __DIR__ . '/connect.php';

// --- Authorization: only admin allowed ---
$isAdmin = false;
if (!empty($_SESSION['is_admin']) && $_SESSION['is_admin'] === true) $isAdmin = true;
if (!empty($_SESSION['username']) && $_SESSION['username'] === 'admin') $isAdmin = true;

if (!$isAdmin) {
    header('HTTP/1.1 403 Forbidden');
    echo "<h2>403 - ไม่อนุญาต</h2><p>คุณไม่มีสิทธิ์เข้าหน้านี้</p>";
    exit;
}

// --- CSRF token helper ---
if (empty($_SESSION['csrf_token_usermgr'])) {
    $_SESSION['csrf_token_usermgr'] = bin2hex(random_bytes(24));
}
$CSRF = $_SESSION['csrf_token_usermgr'];

function e($v) {
    return htmlspecialchars($v ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// --- Handle actions: add / edit / delete ---
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($CSRF, $token)) {
        $errors[] = 'CSRF token ไม่ถูกต้อง';
    } else {
        if ($action === 'add') {
            $username = trim($_POST['username'] ?? '');
            $fullname = trim($_POST['fullname'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($username === '' || $password === '' || $fullname === '') {
                $errors[] = 'กรุณากรอก Username, Password และ ชื่อ-นามสกุล';
            } else {
                // username format
                if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/u', $username)) {
                    $errors[] = 'ชื่อผู้ใช้ต้องเป็นตัวอักษรหรือตัวเลข (3-50 ตัวอักษร)';
                }
                // normalize phone digits
                $phone_digits = preg_replace('/\D+/', '', $phone);
                $phone = $phone_digits;

                // check duplicate
                $sql = "SELECT customerID FROM `customer` WHERE username = ? LIMIT 1";
                $stmt = mysqli_prepare($con, $sql);
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, 's', $username);
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_store_result($stmt);
                    if (mysqli_stmt_num_rows($stmt) > 0) {
                        $errors[] = 'ชื่อผู้ใช้นี้ถูกใช้งานแล้ว';
                    }
                    mysqli_stmt_close($stmt);
                } else {
                    $errors[] = 'Prepare statement failed (check duplicate)';
                }

                if (empty($errors)) {
                    $hashed = password_hash($password, PASSWORD_DEFAULT);
                    $sql = "INSERT INTO `customer` (`username`, `password`, `fullname`, `phone`) VALUES (?, ?, ?, ?)";
                    $stmt = mysqli_prepare($con, $sql);
                    if ($stmt) {
                        mysqli_stmt_bind_param($stmt, 'ssss', $username, $hashed, $fullname, $phone);
                        if (mysqli_stmt_execute($stmt)) {
                            $success = 'เพิ่มผู้ใช้เรียบร้อยแล้ว';
                        } else {
                            $errors[] = 'ไม่สามารถบันทึกข้อมูลได้ (' . e(mysqli_stmt_error($stmt)) . ')';
                        }
                        mysqli_stmt_close($stmt);
                    } else {
                        $errors[] = 'Prepare statement failed (insert)';
                    }
                }
            }
        } elseif ($action === 'edit') {
            $id = intval($_POST['id'] ?? 0);
            $fullname = trim($_POST['fullname'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($id <= 0 || $fullname === '') {
                $errors[] = 'ข้อมูลไม่ครบถ้วนสำหรับการแก้ไข';
            } else {
                $phone_digits = preg_replace('/\D+/', '', $phone);
                $phone = $phone_digits;

                if ($password !== '') {
                    $hashed = password_hash($password, PASSWORD_DEFAULT);
                    $sql = "UPDATE `customer` SET fullname = ?, phone = ?, password = ? WHERE customerID = ? LIMIT 1";
                    $stmt = mysqli_prepare($con, $sql);
                    if ($stmt) {
                        mysqli_stmt_bind_param($stmt, 'sssi', $fullname, $phone, $hashed, $id);
                        if (mysqli_stmt_execute($stmt)) {
                            $success = 'แก้ไขผู้ใช้เรียบร้อยแล้ว';
                        } else {
                            $errors[] = 'ไม่สามารถอัปเดตข้อมูลได้ (' . e(mysqli_stmt_error($stmt)) . ')';
                        }
                        mysqli_stmt_close($stmt);
                    } else {
                        $errors[] = 'Prepare statement failed (update with password)';
                    }
                } else {
                    $sql = "UPDATE `customer` SET fullname = ?, phone = ? WHERE customerID = ? LIMIT 1";
                    $stmt = mysqli_prepare($con, $sql);
                    if ($stmt) {
                        mysqli_stmt_bind_param($stmt, 'ssi', $fullname, $phone, $id);
                        if (mysqli_stmt_execute($stmt)) {
                            $success = 'แก้ไขผู้ใช้เรียบร้อยแล้ว';
                        } else {
                            $errors[] = 'ไม่สามารถอัปเดตข้อมูลได้ (' . e(mysqli_stmt_error($stmt)) . ')';
                        }
                        mysqli_stmt_close($stmt);
                    } else {
                        $errors[] = 'Prepare statement failed (update)';
                    }
                }
            }
        } elseif ($action === 'delete') {
            $id = intval($_POST['id'] ?? 0);
            if ($id <= 0) {
                $errors[] = 'ID ผู้ใช้ไม่ถูกต้องสำหรับลบ';
            } else {
                $sql = "DELETE FROM `customer` WHERE customerID = ? LIMIT 1";
                $stmt = mysqli_prepare($con, $sql);
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, 'i', $id);
                    if (mysqli_stmt_execute($stmt)) {
                        $success = 'ลบผู้ใช้เรียบร้อยแล้ว';
                    } else {
                        $errors[] = 'ไม่สามารถลบผู้ใช้ได้ (' . e(mysqli_stmt_error($stmt)) . ')';
                    }
                    mysqli_stmt_close($stmt);
                } else {
                    $errors[] = 'Prepare statement failed (delete)';
                }
            }
        } else {
            $errors[] = 'Action ไม่รองรับ';
        }
    }
}

// --- Fetch users list ---
$users = [];
$sql = "SELECT customerID, username, fullname, phone FROM `customer` ORDER BY customerID DESC";
$res = mysqli_query($con, $sql);
if ($res) {
    while ($r = mysqli_fetch_assoc($res)) {
        $users[] = $r;
    }
    mysqli_free_result($res);
} else {
    $errors[] = 'ไม่สามารถดึงรายชื่อผู้ใช้จากฐานข้อมูลได้: ' . e(mysqli_error($con));
}

// --- If edit view requested (GET) load single user ---
$editUser = null;
if (!empty($_GET['action']) && $_GET['action'] === 'edit' && !empty($_GET['id'])) {
    $id = intval($_GET['id']);
    if ($id > 0) {
        $sql = "SELECT customerID, username, fullname, phone FROM `customer` WHERE customerID = ? LIMIT 1";
        $stmt = mysqli_prepare($con, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'i', $id);
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);
            $editUser = mysqli_fetch_assoc($res);
            mysqli_stmt_close($stmt);
        }
    }
}
?>
<!doctype html>
<html lang="th">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>User Manager</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { background:#f8f9fa; font-family: Arial, Helvetica, sans-serif; padding:20px; }
    .card { border-radius:12px; }
    .small-muted { font-size:0.85rem; color:#6c757d; }
    .actions button{ margin-right:6px; }
</style>
</head>
<body>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>User Manager</h3>
        <div>
            <span class="small-muted me-3">ผู้ดูแล: <?php echo e($_SESSION['username']); ?></span>
            <a class="btn btn-sm btn-outline-secondary" href="index.php">กลับหน้าแรก</a>
            <a class="btn btn-sm btn-danger" href="logout.php">ออกจากระบบ</a>
        </div>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $err): ?>
                <div><?php echo e($err); ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo e($success); ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-7 mb-3">
            <div class="card p-3">
                <h5 class="mb-3">รายชื่อผู้ใช้</h5>
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Username</th>
                                <th>ชื่อ-นามสกุล</th>
                                <th>Phone</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($users)): ?>
                                <tr><td colspan="5" class="text-center">ไม่มีผู้ใช้</td></tr>
                            <?php else: ?>
                                <?php foreach ($users as $u): ?>
                                    <tr>
                                        <td><?php echo e($u['customerID']); ?></td>
                                        <td><?php echo e($u['username']); ?></td>
                                        <td><?php echo e($u['fullname']); ?></td>
                                        <td><?php echo e($u['phone']); ?></td>
                                        <td class="actions">
                                            <a class="btn btn-sm btn-primary" href="?action=edit&id=<?php echo e($u['customerID']); ?>">แก้ไข</a>
                                            <form method="POST" style="display:inline-block" onsubmit="return confirm('ยืนยันการลบผู้ใช้นี้?');">
                                                <input type="hidden" name="csrf_token" value="<?php echo e($CSRF); ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo e($u['customerID']); ?>">
                                                <button type="submit" class="btn btn-sm btn-danger">ลบ</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5 mb-3">
            <div class="card p-3">
                <?php if ($editUser): ?>
                    <h5 class="mb-3">แก้ไขผู้ใช้: <?php echo e($editUser['username']); ?></h5>
                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo e($CSRF); ?>">
                        <input type="hidden" name="action" value="edit">
                        <input type="hidden" name="id" value="<?php echo e($editUser['customerID']); ?>">

                        <div class="mb-2">
                            <label class="form-label">ชื่อ-นามสกุล</label>
                            <input class="form-control" name="fullname" value="<?php echo e($editUser['fullname']); ?>" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">เบอร์โทร</label>
                            <input class="form-control" name="phone" value="<?php echo e($editUser['phone']); ?>">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">รหัสผ่านใหม่ (เว้นว่างถ้าไม่เปลี่ยน)</label>
                            <input type="password" class="form-control" name="password" placeholder="ใส่เพื่อเปลี่ยนรหัสผ่าน">
                        </div>

                        <div class="d-flex gap-2">
                            <button class="btn btn-success" type="submit">บันทึกการเปลี่ยนแปลง</button>
                            <a class="btn btn-outline-secondary" href="usermanger.php">ยกเลิก</a>
                        </div>
                    </form>
                <?php else: ?>
                    <h5 class="mb-3">เพิ่มผู้ใช้ใหม่</h5>
                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo e($CSRF); ?>">
                        <input type="hidden" name="action" value="add">

                        <div class="mb-2">
                            <label class="form-label">Username</label>
                            <input class="form-control" name="username" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">รหัสผ่าน</label>
                            <input type="password" class="form-control" name="password" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">ชื่อ-นามสกุล</label>
                            <input class="form-control" name="fullname" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">เบอร์โทร</label>
                            <input class="form-control" name="phone">
                        </div>

                        <div class="d-grid">
                            <button class="btn btn-primary" type="submit">เพิ่มผู้ใช้</button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <p class="small-muted mt-3">หมายเหตุ: หน้านี้เป็นเครื่องมือสำหรับผู้ดูแลระบบ โปรดใช้อย่างระมัดระวัง</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>