<?php

session_start();
require_once __DIR__ . '/../config/condb.php';

if (isset($_POST['login'])) {

    // รับค่าจากฟอร์ม
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // ตรวจสอบข้อมูลว่าง
    if (empty($username)) {

        $_SESSION['error'] = 'กรุณากรอก Email หรือ Username';
        header("location: login.php");
        exit;
    } else if (empty($password)) {

        $_SESSION['error'] = 'กรุณากรอกรหัสผ่าน';
        header("location: login.php");
        exit;
    } else if (strlen($password) > 20 || strlen($password) < 5) {

        $_SESSION['error'] = 'รหัสผ่านต้องมีความยาว 5 - 20 ตัวอักษร';
        header("location: login.php");
        exit;
    } else {

        try {

            // ค้นหาด้วย Username หรือ Email
            $check_data = $conn->prepare("
                SELECT * FROM users
                WHERE username = :username
                OR email = :email
                LIMIT 1
            ");

            $check_data->bindParam(':username', $username);
            $check_data->bindParam(':email', $username);
            $check_data->execute();

            $row = $check_data->fetch(PDO::FETCH_ASSOC);

            // ตรวจสอบว่าพบข้อมูลหรือไม่
            if ($row) {

                // ตรวจสอบรหัสผ่าน
                if (password_verify($password, $row['password'])) {

                    // ป้องกัน Session Fixation
                    session_regenerate_id(true);

                    // ตรวจสอบ Role
                    if ($row['urole'] == 'admin') {

                        $_SESSION['admin_login'] = $row['id'];
                        header("location: ../index.php?page=dashboard");
                        exit;
                    } else {

                        $_SESSION['user_login'] = $row['id'];
                        header("location: ../index.php?page=dashboard");
                        exit;
                    }
                } else {

                    $_SESSION['error'] = 'รหัสผ่านไม่ถูกต้อง';
                    header("location: login.php");
                    exit;
                }
            } else {

                $_SESSION['error'] = 'ไม่พบ Username หรือ Email นี้';
                header("location: login.php");
                exit;
            }
        } catch (PDOException $e) {

            $_SESSION['error'] = 'เกิดข้อผิดพลาดในการเข้าสู่ระบบ';
            header("location: login.php");
            exit;
        }
    }
}
