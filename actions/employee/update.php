<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (isset($_POST['update_employee'])) {

    $employees_id = trim($_POST['employees_id'] ?? '');
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $resp_group_id = trim($_POST['resp_group_id'] ?? '');

    if ($employees_id !== '' && $first_name !== '' && $last_name !== '') {

        try {

            // ตรวจสอบว่ามีพนักงานนี้อยู่หรือไม่
            $check = $conn->prepare("
                SELECT employees_id
                FROM employees
                WHERE employees_id = :employees_id
            ");

            $check->execute([
                ':employees_id' => $employees_id
            ]);

            if (!$check->fetch()) {

                $_SESSION['alert'] = [
                    'icon' => 'error',
                    'title' => 'ไม่พบข้อมูล!',
                    'text' => 'ไม่พบพนักงานที่ต้องการแก้ไข'
                ];

            } else {

                // อัปเดตข้อมูลพนักงาน
                $stmt = $conn->prepare("
                    UPDATE employees
                    SET
                        first_name = :first_name,
                        last_name = :last_name,
                        resp_group_id = :resp_group_id
                    WHERE employees_id = :employees_id
                ");

                $stmt->execute([
                    ':employees_id' => $employees_id,
                    ':first_name' => $first_name,
                    ':last_name' => $last_name,
                    ':resp_group_id' => $resp_group_id !== '' ? $resp_group_id : null
                ]);

                $_SESSION['alert'] = [
                    'icon' => 'success',
                    'title' => 'สำเร็จ!',
                    'text' => 'แก้ไขข้อมูลพนักงานเรียบร้อยแล้ว'
                ];
            }

        } catch (PDOException $e) {

            // แสดงรายละเอียดข้อผิดพลาดชั่วคราว
            $_SESSION['alert'] = [
                'icon' => 'error',
                'title' => 'ไม่สำเร็จ!',
                'text' => $e->getMessage()
            ];
        }

    } else {

        $_SESSION['alert'] = [
            'icon' => 'warning',
            'title' => 'กรุณาตรวจสอบ!',
            'text' => 'กรุณากรอกข้อมูลให้ครบถ้วน'
        ];
    }

} else {

    $_SESSION['alert'] = [
        'icon' => 'error',
        'title' => 'ไม่พบข้อมูล!',
        'text' => 'ไม่ได้รับข้อมูลจากแบบฟอร์ม'
    ];
}

header("Location: /budgetmanagement/index.php?page=employee");
exit;
