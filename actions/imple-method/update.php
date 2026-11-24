<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (isset($_POST['update_imple_method'])) {

    $imple_method_id = trim($_POST['imple_method_id'] ?? '');
    $imple_method_name = trim($_POST['imple_method_name'] ?? '');

    if ($imple_method_id !== '' && $imple_method_name !== '') {

        try {

            // ตรวจสอบว่ามีวิธีดำเนินการนี้อยู่หรือไม่
            $check = $conn->prepare("
                SELECT imple_method_id
                FROM imple_methods
                WHERE imple_method_id = :imple_method_id
    ");

            $check->execute([
                ':imple_method_id' => $imple_method_id
            ]);

            if (!$check->fetch()) {

                $_SESSION['alert'] = [
                    'icon' => 'error',
                    'title' => 'ไม่พบข้อมูล!',
                    'text' => 'ไม่พบวิธีดำเนินการที่ต้องการแก้ไข'
                ];
            } else {

                // อัปเดตข้อมูล
                $stmt = $conn->prepare("
            UPDATE imple_methods
            SET imple_method_name = :imple_method_name
            WHERE imple_method_id = :imple_method_id
        ");

                $stmt->execute([
                    ':imple_method_id' => $imple_method_id,
                    ':imple_method_name' => $imple_method_name
                ]);

                $_SESSION['alert'] = [
                    'icon' => 'success',
                    'title' => 'สำเร็จ!',
                    'text' => 'แก้ไขวิธีดำเนินการเรียบร้อยแล้ว'
                ];
            }
        } catch (PDOException $e) {

            $_SESSION['alert'] = [
                'icon' => 'error',
                'title' => 'ไม่สำเร็จ!',
                'text' => 'ไม่สามารถแก้ไขข้อมูลได้'
            ];
        }
    } else {

        $_SESSION['alert'] = [
            'icon' => 'warning',
            'title' => 'กรุณาตรวจสอบ!',
            'text' => 'กรุณากรอกข้อมูลให้ครบถ้วน'
        ];
    }

    header("Location: /budgetmanagement/index.php?page=imple");
    exit;
}
