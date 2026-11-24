
<?php

session_start();
require_once __DIR__ . '/../config/condb.php';

// ดึงข้อมูล Role จากฐานข้อมูล
$stmt = $conn->prepare("
    SELECT role_id, role_name
    FROM roles
    WHERE role_code != 'admin'
    ORDER BY role_id ASC
");

$stmt->execute();
$roles = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>สมัครสมาชิก</title>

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

                <h3>สร้างบัญชีสมาชิก</h3>
                <p>กรุณากรอกข้อมูลเพื่อสมัครสมาชิกเข้าสู่ระบบ</p>

            </div>

            <form action="signup_db.php" method="post">

                <!-- Error -->
                <?php if (isset($_SESSION['error'])) { ?>

                    <div class="alert alert-danger" role="alert">
                        <?php
                        echo $_SESSION['error'];
                        unset($_SESSION['error']);
                        ?>
                    </div>

                <?php } ?>

                <!-- Success -->
                <?php if (isset($_SESSION['success'])) { ?>

                    <div class="alert alert-success" role="alert">
                        <?php
                        echo $_SESSION['success'];
                        unset($_SESSION['success']);
                        ?>
                    </div>

                <?php } ?>

                <!-- Warning -->
                <?php if (isset($_SESSION['warning'])) { ?>

                    <div class="alert alert-warning" role="alert">
                        <?php
                        echo $_SESSION['warning'];
                        unset($_SESSION['warning']);
                        ?>
                    </div>

                <?php } ?>


                <!-- Username -->
                <div class="mb-3">

                    <label for="username" class="form-label">
                        Username
                    </label>

                    <input type="text"
                        class="form-control"
                        id="username"
                        name="username"
                        placeholder="Username"
                        required>

                </div>


                <!-- Email -->
                <div class="mb-3">

                    <label for="email" class="form-label">
                        Email
                    </label>

                    <input type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        placeholder="example@email.com"
                        required>

                </div>


                <!-- Role -->
                <div class="mb-3">

                    <label for="role_id" class="form-label">
                        Role
                    </label>

                    <select class="form-select"
                        id="role_id"
                        name="role_id"
                        required>

                        <option value="">
                            -- เลือก Role --
                        </option>

                        <?php foreach ($roles as $role) { ?>

                            <option value="<?php echo htmlspecialchars($role['role_id']); ?>">
                                <?php echo htmlspecialchars($role['role_name']); ?>
                            </option>

                        <?php } ?>

                    </select>

                </div>


                <!-- Password -->
                <div class="mb-3">

                    <label for="password" class="form-label">
                        Password
                    </label>

                    <input type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        placeholder="กรอกรหัสผ่าน"
                        required>

                </div>


                <!-- Confirm Password -->
                <div class="mb-3">

                    <label for="c_password" class="form-label">
                        Confirm Password
                    </label>

                    <input type="password"
                        class="form-control"
                        id="c_password"
                        name="c_password"
                        placeholder="ยืนยันรหัสผ่าน"
                        required>

                </div>


                <!-- Submit -->
                <button type="submit"
                    name="signup"
                    class="btn btn-auth">

                    สมัครสมาชิก

                </button>

            </form>


            <div class="login-link">

                มีบัญชีอยู่แล้ว?

                <a href="../auth/login.php">
                    เข้าสู่ระบบ
                </a>

            </div>

        </div>

    </div>

</body>

</html>
