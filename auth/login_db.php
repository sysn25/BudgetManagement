<?php
session_start();

require_once __DIR__ . '/../config/condb.php';

if (isset($_POST['login'])) {

    $username = trim($_POST['username'] ?? '');

    $password = $_POST['password'] ?? '';

    if (empty($username)) {

        $_SESSION['error'] = 'กรุณากรอก Email หรือ Username';

        header("Location: login.php");

        exit;
    }

    if (empty($password)) {

        $_SESSION['error'] = 'กรุณากรอกรหัสผ่าน';

        header("Location: login.php");

        exit;
    }

    if (strlen($password) > 20 || strlen($password) < 5) {

        $_SESSION['error'] = 'รหัสผ่านต้องมีความยาว 5 - 20 ตัวอักษร';

        header("Location: login.php");

        exit;
    }

    try {

        $stmt = $conn->prepare("
            SELECT
                u.id,
                u.username,
                u.email,
                u.password,
                u.role_id,
                r.role_code
            FROM users u
            INNER JOIN roles r
                ON u.role_id = r.role_id
            WHERE u.username = :username
                OR u.email = :email
            LIMIT 1
        ");

        $stmt->execute([
            ':username' => $username,
            ':email' => $username
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);


        // ตรวจสอบว่าพบบัญชีหรือไม่

        if (!$user) {

            $_SESSION['error'] = 'ไม่พบ Username หรือ Email นี้';

            header("Location: login.php");

            exit;
        }

        if (!password_verify($password, $user['password'])) {

            $_SESSION['error'] = 'รหัสผ่านไม่ถูกต้อง';

            header("Location: login.php");

            exit;
        }

        session_regenerate_id(true);

        unset(
            $_SESSION['admin_login'],
            $_SESSION['user_login'],
            $_SESSION['role_id'],
            $_SESSION['role_code'],
            $_SESSION['username']
        );

        $_SESSION['role_id'] = $user['role_id'];

        $_SESSION['role_code'] = $user['role_code'];

        $_SESSION['username'] = $user['username'];

        if ($user['role_code'] == 'admin') {

            $_SESSION['admin_login'] = $user['id'];
        } else {

            $_SESSION['user_login'] = $user['id'];
        }

        header("Location: ../index.php?page=dashboard");

        exit;
    } catch (PDOException $e) {

        // จัดการข้อผิดพลาดฐานข้อมูล

        $_SESSION['error'] = 'เกิดข้อผิดพลาดในการเข้าสู่ระบบ';

        header("Location: login.php");

        exit;
    }
}
