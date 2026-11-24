<?php

session_start();
require_once __DIR__ . '/../config/condb.php';

if (isset($_POST['signup'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $c_password = $_POST['c_password'];
    $urole = 'user';

    if (empty($username)) {
        $_SESSION['error'] = 'กรุณากรอก Username';
        header("location: signup.php");
    } else if (empty($email)) {
        $_SESSION['error'] = 'กรุณากรอก Email';
        header("location: signup.php");
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = 'กรุณากรอก Email';
        header("location: signup.php");
    } else if (empty($password)) {
        $_SESSION['error'] = 'กรุณากรอก Passwordอ';
        header("location: signup.php");
    } else if (strlen($_POST['password']) > 20 || strlen($_POST['password']) < 5) {
        $_SESSION['error'] = 'กรุณาตั้งรหัสผ่านมากกว่า 5 - 20';
        header("location: signup.php");
    } else if (empty($c_password)) {
        $_SESSION['error'] = 'กรุณาตั้งรหัสผ่านมากกว่า 5 - 20';
        header("location: signup.php");
    } else if ($password != $c_password) {
        $_SESSION['error'] = 'รหัสผ่านไม่ตรงกัน';
        header("location: signup.php");
    } else {
        try {
            $check_email = $conn->prepare("SELECT * FROM users WHERE email = :email");
            $check_email->bindParam("email", $email);
            $check_email->execute();
            $row = $check_email->fetch(PDO::FETCH_ASSOC);

            if ($row['email'] == $email) {
                $_SESSION['warning'] = "อีเมลของคุณมีการใช้งานแล้ว <a href='signin.php'>คลิกเข้าระบบ</a>";
                header("location: signup.php");
            } else if (!isset($_SESSION['error'])) {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO users(username,email,password,urole) 
                                        VALUE(:username,:email,:password,:urole)");
                $stmt->bindParam(":username", $username);
                $stmt->bindParam(":email", $email);
                $stmt->bindParam(":password", $passwordHash);
                $stmt->bindParam(":urole", $urole);
                $stmt->execute();
                $_SESSION['success'] = "สมัครแล้ว <a href='signin.php' class = 'alert-link'>คลิกเข้าระบบ</a>";
                header("location: signup.php");
            } else {
                $_SESSION['error'] = "มีบางอย่างผิดพลาด";
            }
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }
}
