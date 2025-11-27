<?php
session_start();
include_once 'connect.php';

$username = trim($_POST['username']);
$password = $_POST['password'];

if (empty($username) || empty($password)) {
    echo "<script>alert('กรุณากรอกข้อมูลให้ครบ'); window.history.back();</script>";
    exit;
}

// ใช้ Prepared Statement
$sql = "SELECT * FROM customer WHERE username = ?";
$stmt = mysqli_prepare($con, $sql);
if (!$stmt) {
    die("SQL Error: " . mysqli_error($con));
}
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($row = mysqli_fetch_assoc($result)) {
    // ตรวจสอบรหัสผ่าน - รองรับทั้ง plain text และ hash
    $password_match = false;
    if (strpos($row['password'], '$2') === 0) {
        $password_match = password_verify($password, $row['password']);
    } else {
        $password_match = ($password === $row['password']);
    }
    
    if ($password_match) {
        // เข้าสู่ระบบสำเร็จ
        $_SESSION['cus_id'] = $row['customerID'];
        $_SESSION['fullname'] = $row['fullname'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['status'] = $row['status'];

        header("Location: profile.php");
        exit();
    } else {
        echo "<script>alert('รหัสผ่านไม่ถูกต้อง'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('ไม่พบบัญชีผู้ใช้นี้'); window.history.back();</script>";
}

mysqli_stmt_close($stmt);
mysqli_close($con);
