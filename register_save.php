<?php
session_start();
include_once 'connect.php'; // ต้องมีตัวแปร $con เป็น mysqli connection

function alert_and_back($msg) {
    echo "<script>alert('" . addslashes($msg) . "'); window.history.back();</script>";
    exit();
}

// บังคับให้เป็น POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

// รับข้อมูลจากฟอร์ม
$username = trim($_POST['username'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$fullname = trim($_POST['fullname'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// ตรวจข้อมูลเบื้องต้น
if ($username === '' || $phone === '' || $fullname === '' || $password === '' || $confirm_password === '') {
    alert_and_back('กรุณากรอกข้อมูลให้ครบถ้วน');
}
if ($password !== $confirm_password) {
    alert_and_back('รหัสผ่านไม่ตรงกัน');
}

// ตรวจการเชื่อมต่อ DB
if (!isset($con) || !($con instanceof mysqli)) {
    error_log('Database connection $con not found or invalid in register_save.php');
    alert_and_back('เกิดข้อผิดพลาดภายใน กรุณาติดต่อผู้ดูแลระบบ');
}

// normalize เบอร์โทร (เก็บเป็นสตริง)
$phone_digits = preg_replace('/\D+/', '', $phone);
if ($phone_digits === '') {
    alert_and_back('กรุณากรอกเบอร์โทรศัพท์ให้ถูกต้อง');
}
$phone = $phone_digits;

// ตรวจ username ซ้ำ: ใช้ชื่อเทเบิลและคอลัมน์จริงของคุณ (customer, customerID)
$sql_check = "SELECT customerID FROM `customer` WHERE username = ? LIMIT 1";
$stmt_check = mysqli_prepare($con, $sql_check);
if ($stmt_check === false) {
    error_log('Prepare failed (check username): ' . mysqli_error($con) . ' SQL: ' . $sql_check);
    alert_and_back('เกิดข้อผิดพลาดกับฐานข้อมูล กรุณาลองใหม่ภายหลัง');
}
mysqli_stmt_bind_param($stmt_check, "s", $username);
if (!mysqli_stmt_execute($stmt_check)) {
    error_log('Execute failed (check username): ' . mysqli_stmt_error($stmt_check));
    mysqli_stmt_close($stmt_check);
    alert_and_back('เกิดข้อผิดพลาดกับฐานข้อมูล กรุณาลองใหม่ภายหลัง');
}
mysqli_stmt_store_result($stmt_check);
if (mysqli_stmt_num_rows($stmt_check) > 0) {
    mysqli_stmt_close($stmt_check);
    alert_and_back('ชื่อผู้ใช้นี้ถูกใช้งานแล้ว');
}
mysqli_stmt_close($stmt_check);

// hash รหัสผ่าน
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// เตรียม INSERT: ใช้คอลัมน์จริง (username, phone, fullname, password)
$sql_insert = "INSERT INTO `customer` (`username`, `phone`, `fullname`, `password`) VALUES (?, ?, ?, ?)";
$stmt = mysqli_prepare($con, $sql_insert);
if ($stmt === false) {
    error_log('Prepare failed (insert): ' . mysqli_error($con) . ' SQL: ' . $sql_insert);
    alert_and_back('เกิดข้อผิดพลาดกับฐานข้อมูล กรุณาลองใหม่ภายหลัง');
}
mysqli_stmt_bind_param($stmt, "ssss", $username, $phone, $fullname, $hashed_password);
if (!mysqli_stmt_execute($stmt)) {
    $errno = mysqli_errno($con);
    $err = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    // ถ้าเป็น duplicate key
    if ($errno === 1062) {
        alert_and_back('ชื่อผู้ใช้นี้ถูกใช้งานแล้ว');
    }
    error_log("Insert failed (errno: $errno): $err");
    alert_and_back('เกิดข้อผิดพลาดในการสมัครสมาชิก กรุณาลองใหม่ภายหลัง');
}

mysqli_stmt_close($stmt);
mysqli_close($con);

// สำเร็จ
echo "<script>alert('สมัครสมาชิกสำเร็จ!'); window.location='login.php';</script>";
exit;
?>