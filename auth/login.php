<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/condb.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/auth.css" rel="stylesheet">
</head>

<body>

    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-icon">
                    👤
                </div>

                <h3>บัญชีสมาชิก</h3>
                <p>กรุณากรอกข้อมูลเพื่อเข้าสู่ระบบ</p>
            </div>

            <form action="login_db.php" method="post">

                <?php if (isset($_SESSION['error'])) { ?>
                    <div class="alert alert-danger" role="alert">
                        <?php
                        echo $_SESSION['error'];
                        unset($_SESSION['error']);
                        ?>
                    </div>
                <?php } ?>

                <?php if (isset($_SESSION['success'])) { ?>
                    <div class="alert alert-success" role="alert">
                        <?php
                        echo $_SESSION['success'];
                        unset($_SESSION['success']);
                        ?>
                    </div>
                <?php } ?>

                <?php if (isset($_SESSION['warning'])) { ?>
                    <div class="alert alert-warning" role="alert">
                        <?php
                        echo $_SESSION['warning'];
                        unset($_SESSION['warning']);
                        ?>
                    </div>
                <?php } ?>

                <div class="mb-3">
                    <label for="username" class="form-label">Username / Email</label>
                    <input type="text" class="form-control"
                        id="username" name="username"
                        placeholder="กรอก Username หรือ Email"
                        required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control"
                        id="password" name="password"
                        placeholder="กรอกรหัสผ่าน">
                </div>

                <button type="submit" name="login" class="btn btn-auth">
                    เข้าสู่ระบบ
                </button>

            </form>

            <div class="login-link">

                ยังไม่มีบัญชี?

                <a href="../auth/signup.php">
                    สมัครสมาชิก
                </a>

            </div>


        </div>

    </div>

</body>

</html>