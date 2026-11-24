
<?php

session_start();
require_once __DIR__ . '/../config/condb.php';

if (isset($_POST['login'])) {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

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

            // ตรวจสอบ Username หรือ Email
            // พร้อมดึง Role จากตาราง roles
            $check_data = $conn->prepare("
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

            $check_data->bindValue(':username', $username);
            $check_data->bindValue(':email', $username);
            $check_data->execute();

            $row = $check_data->fetch(PDO::FETCH_ASSOC);

            if ($row) {

                if (password_verify($password, $row['password'])) {

                    // ป้องกัน Session Fixation
                    session_regenerate_id(true);

                    // ล้าง Session เดิม
                    unset(
                        $_SESSION['admin_login'],
                        $_SESSION['user_login'],
                        $_SESSION['role_id'],
                        $_SESSION['role_code'],
                        $_SESSION['username']
                    );

                    // บันทึก Role ID และ Role Code
                    $_SESSION['role_id'] = $row['role_id'];
                    $_SESSION['role_code'] = $row['role_code'];

                    // บันทึก Username
                    $_SESSION['username'] = $row['username'];

                    // บันทึก ID ผู้ใช้งาน
                    if ($row['role_code'] == 'admin') {

                        $_SESSION['admin_login'] = $row['id'];

                    } else {

                        $_SESSION['user_login'] = $row['id'];

                    }

                    header("location: ../index.php?page=dashboard");
                    exit;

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

?>