<?php

session_start();
require_once __DIR__ . '/../config/condb.php';

// รับข้อมูลจากฟอร์ม
$username  = trim($_POST['username'] ?? '');
$email     = trim($_POST['email'] ?? '');
$role_id   = $_POST['role_id'] ?? '';
$password  = $_POST['password'] ?? '';
$c_password = $_POST['c_password'] ?? '';

// ตรวจสอบข้อมูล
if (!isset($_POST['signup'])) {
    header("Location: signup.php");
    exit;
}

if (empty($username)) {
    $_SESSION['error'] = 'กรุณากรอก Username';
} elseif (empty($email)) {
    $_SESSION['error'] = 'กรุณากรอก Email';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = 'รูปแบบ Email ไม่ถูกต้อง';
} elseif (empty($role_id) || !ctype_digit((string)$role_id)) {
    $_SESSION['error'] = 'กรุณาเลือก Role';
} elseif (empty($password)) {
    $_SESSION['error'] = 'กรุณากรอก Password';
} elseif (strlen($password) < 5 || strlen($password) > 20) {
    $_SESSION['error'] = 'กรุณาตั้งรหัสผ่าน 5 - 20 ตัวอักษร';
} elseif (empty($c_password)) {
    $_SESSION['error'] = 'กรุณายืนยันรหัสผ่าน';
} elseif ($password !== $c_password) {
    $_SESSION['error'] = 'รหัสผ่านไม่ตรงกัน';
}

// ส่งกลับเมื่อข้อมูลไม่ผ่านการตรวจสอบ
if (isset($_SESSION['error'])) {
    header("Location: signup.php");
    exit;
}

try {

    // ตรวจสอบ Email ซ้ำ
    $stmt = $conn->prepare("
        SELECT email
        FROM users
        WHERE email = :email
    ");

    $stmt->execute([
        ':email' => $email
    ]);

    if ($stmt->fetch(PDO::FETCH_ASSOC)) {
        $_SESSION['warning'] = "อีเมลของคุณมีการใช้งานแล้ว
        <a href='../auth/login.php'>คลิกเข้าระบบ</a>";

        header("Location: signup.php");
        exit;
    }

    // ตรวจสอบ Role และป้องกันการสมัครเป็น Admin
    $stmt = $conn->prepare("
        SELECT role_id
        FROM roles
        WHERE role_id = :role_id
            AND role_code != 'admin'
    ");

    $stmt->execute([
        ':role_id' => $role_id
    ]);

    if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
        $_SESSION['error'] = 'กรุณาเลือก Role ที่ถูกต้อง';
        header("Location: signup.php");
        exit;
    }

    // เข้ารหัส Password
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // บันทึกข้อมูลสมาชิก
    $stmt = $conn->prepare("
        INSERT INTO users (
            username,
            email,
            password,
            role_id
        )
        VALUES (
            :username,
            :email,
            :password,
            :role_id
        )
    ");

    $stmt->execute([
        ':username' => $username,
        ':email' => $email,
        ':password' => $passwordHash,
        ':role_id' => $role_id
    ]);

    // แจ้งผลการสมัครสมาชิก
    $_SESSION['success'] = "สมัครสมาชิกสำเร็จ";
    header("Location: signup.php");
    exit;
} catch (PDOException $e) {

    $_SESSION['error'] = 'เกิดข้อผิดพลาดในการสมัครสมาชิก';
    header("Location: signup.php");
    exit;
}
