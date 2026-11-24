<?php

session_start();
require_once __DIR__ . '/../config/condb.php';

// ดึง Role ที่ไม่ใช่ Admin
$stmt = $conn->prepare("
    SELECT role_id, role_name
    FROM roles
    WHERE role_code != 'admin'
    ORDER BY role_id ASC
");

$stmt->execute();
$roles = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ข้อความแจ้งเตือน
$alerts = [
    'error'   => 'danger',
    'success' => 'success',
    'warning' => 'warning'
];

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

            <!-- Header -->
            <div class="auth-header">
                <div class="auth-icon">👤</div>
                <h3>สร้างบัญชีสมาชิก</h3>
                <p>กรุณากรอกข้อมูลเพื่อสมัครสมาชิกเข้าสู่ระบบ</p>
            </div>

            <!-- Signup Form -->
            <form action="signup_db.php" method="post">


                <?php foreach ($alerts as $type => $class): ?>
                    <?php if (isset($_SESSION[$type])): ?>

                        <div class="alert alert-<?= $class ?>" role="alert">

                            <?= htmlspecialchars($_SESSION[$type], ENT_QUOTES, 'UTF-8') ?>

                            <?php if (in_array($type, ['success', 'warning'])): ?>
                                <a href="../auth/login.php" class="alert-link">
                                    คลิกเข้าระบบ
                                </a>
                            <?php endif; ?>

                        </div>

                        <?php unset($_SESSION[$type]); ?>

                    <?php endif; ?>
                <?php endforeach; ?>


                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input
                        type="text"
                        class="form-control"
                        id="username"
                        name="username"
                        placeholder="Username"
                        required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        placeholder="example@email.com"
                        required>
                </div>

                <div class="mb-3">
                    <label for="role_id" class="form-label">Role</label>
                    <select
                        class="form-select"
                        id="role_id"
                        name="role_id"
                        required>
                        <option value="">-- เลือก Role --</option>

                        <?php foreach ($roles as $role): ?>
                            <option value="<?= htmlspecialchars($role['role_id'], ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($role['role_name'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input
                        type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        placeholder="กรอกรหัสผ่าน"
                        required>
                </div>

                <div class="mb-3">
                    <label for="c_password" class="form-label">Confirm Password</label>
                    <input
                        type="password"
                        class="form-control"
                        id="c_password"
                        name="c_password"
                        placeholder="ยืนยันรหัสผ่าน"
                        required>
                </div>

                <button type="submit" name="signup" class="btn btn-auth">
                    สมัครสมาชิก
                </button>

            </form>

            <!-- Login Link -->
            <div class="login-link">
                มีบัญชีอยู่แล้ว?
                <a href="../auth/login.php">เข้าสู่ระบบ</a>
            </div>

        </div>
    </div>

</body>

</html>