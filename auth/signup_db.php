<?php

session_start();
require_once __DIR__ . '/../config/condb.php';

if (isset($_POST['signup'])) {

    // รับค่าจากฟอร์ม
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role_id = $_POST['role_id'] ?? '';
    $password = $_POST['password'] ?? '';
    $c_password = $_POST['c_password'] ?? '';


    // ตรวจสอบ Username
    if (empty($username)) {

        $_SESSION['error'] = 'กรุณากรอก Username';
        header("location: signup.php");
        exit();

    }

    // ตรวจสอบ Email
    else if (empty($email)) {

        $_SESSION['error'] = 'กรุณากรอก Email';
        header("location: signup.php");
        exit();

    }

    // ตรวจสอบรูปแบบ Email
    else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $_SESSION['error'] = 'รูปแบบ Email ไม่ถูกต้อง';
        header("location: signup.php");
        exit();

    }

    // ตรวจสอบ Role
    else if (empty($role_id) || !ctype_digit((string)$role_id)) {

        $_SESSION['error'] = 'กรุณาเลือก Role';
        header("location: signup.php");
        exit();

    }

    // ตรวจสอบ Password
    else if (empty($password)) {

        $_SESSION['error'] = 'กรุณากรอก Password';
        header("location: signup.php");
        exit();

    }

    // ตรวจสอบความยาว Password
    else if (strlen($password) < 5 || strlen($password) > 20) {

        $_SESSION['error'] = 'กรุณาตั้งรหัสผ่าน 5 - 20 ตัวอักษร';
        header("location: signup.php");
        exit();

    }

    // ตรวจสอบ Confirm Password
    else if (empty($c_password)) {

        $_SESSION['error'] = 'กรุณายืนยันรหัสผ่าน';
        header("location: signup.php");
        exit();

    }

    // ตรวจสอบ Password ตรงกัน
    else if ($password !== $c_password) {

        $_SESSION['error'] = 'รหัสผ่านไม่ตรงกัน';
        header("location: signup.php");
        exit();

    }

    else {

        try {

            // ตรวจสอบ Email ซ้ำ
            $check_email = $conn->prepare("
                SELECT email
                FROM users
                WHERE email = :email
            ");

            $check_email->bindValue(':email', $email);
            $check_email->execute();

            $row = $check_email->fetch(PDO::FETCH_ASSOC);

            if ($row) {

                $_SESSION['warning'] = "อีเมลของคุณมีการใช้งานแล้ว
                <a href='../auth/login.php'>คลิกเข้าระบบ</a>";

                header("location: signup.php");
                exit();

            }


            // ตรวจสอบ Role จากฐานข้อมูล
            // ไม่อนุญาตให้สมัครเป็น admin
            $roleStmt = $conn->prepare("
                SELECT role_id
                FROM roles
                WHERE role_id = :role_id
                AND role_code != 'admin'
            ");

            $roleStmt->bindValue(':role_id', $role_id);
            $roleStmt->execute();

            $role = $roleStmt->fetch(PDO::FETCH_ASSOC);

            if (!$role) {

                $_SESSION['error'] = 'กรุณาเลือก Role ที่ถูกต้อง';
                header("location: signup.php");
                exit();

            }


            // เข้ารหัส Password
            $passwordHash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );


            // เพิ่มข้อมูลสมาชิก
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

            $stmt->bindValue(':username', $username);
            $stmt->bindValue(':email', $email);
            $stmt->bindValue(':password', $passwordHash);
            $stmt->bindValue(':role_id', $role_id);

            $stmt->execute();


            // สมัครสมาชิกสำเร็จ
            $_SESSION['success'] = "สมัครสมาชิกสำเร็จ
            <a href='../auth/login.php' class='alert-link'>คลิกเข้าระบบ</a>";

            header("location: signup.php");
            exit();


        } catch (PDOException $e) {

            $_SESSION['error'] = 'เกิดข้อผิดพลาดในการสมัครสมาชิก';

            header("location: signup.php");
            exit();

        }

    }

}

?>