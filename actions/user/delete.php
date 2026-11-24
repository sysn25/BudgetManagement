
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'])) {

    $user_id = trim($_POST['user_id'] ?? '');

    if ($user_id !== '' && ctype_digit($user_id)) {

        try {

            // ตรวจสอบว่ามีผู้ใช้งานนี้หรือไม่
            $check = $conn->prepare("
                SELECT id
                FROM users
                WHERE id = :user_id
            ");

            $check->execute([
                ':user_id' => $user_id
            ]);

            if ($check->fetch(PDO::FETCH_ASSOC)) {

                // ป้องกันไม่ให้ลบบัญชีตัวเอง
                $current_user_id = $_SESSION['admin_login']
                    ?? $_SESSION['user_login']
                    ?? null;

                if ($current_user_id !== null && $user_id == $current_user_id) {

                    $_SESSION['alert'] = [
                        'icon' => 'warning',
                        'title' => 'ไม่สามารถลบได้!',
                        'text' => 'คุณไม่สามารถลบบัญชีของตัวเองได้'
                    ];

                } else {

                    // ลบข้อมูลผู้ใช้งาน
                    $stmt = $conn->prepare("
                        DELETE FROM users
                        WHERE id = :user_id
                    ");

                    $stmt->execute([
                        ':user_id' => $user_id
                    ]);

                    $_SESSION['alert'] = [
                        'icon' => 'success',
                        'title' => 'สำเร็จ!',
                        'text' => 'ลบข้อมูลผู้ใช้งานเรียบร้อยแล้ว'
                    ];
                }

            } else {

                $_SESSION['alert'] = [
                    'icon' => 'error',
                    'title' => 'ไม่พบข้อมูล!',
                    'text' => 'ไม่พบผู้ใช้งานที่ต้องการลบ'
                ];
            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $_SESSION['alert'] = [
                'icon' => 'warning',
                'title' => 'ไม่สามารถลบได้!',
                'text' => 'ไม่สามารถลบข้อมูลผู้ใช้งานได้'
            ];
        }

    } else {

        $_SESSION['alert'] = [
            'icon' => 'warning',
            'title' => 'กรุณาตรวจสอบ!',
            'text' => 'รหัสผู้ใช้งานไม่ถูกต้อง'
        ];
    }

} else {

    $_SESSION['alert'] = [
        'icon' => 'warning',
        'title' => 'ไม่สามารถดำเนินการได้!',
        'text' => 'คำขอไม่ถูกต้อง'
    ];
}

header("Location: /budgetmanagement/index.php?page=user");
exit;

