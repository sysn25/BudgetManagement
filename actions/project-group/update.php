<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (isset($_POST['update_group'])) {

    $group_id = trim($_POST['project_group_id'] ?? '');
    $group_name = trim($_POST['project_group_name'] ?? '');

    if ($group_id !== '' && $group_name !== '') {

        try {

            // ตรวจสอบว่ามีกลุ่มโครงการนี้อยู่หรือไม่
            $check = $conn->prepare("
                SELECT project_group_id
                FROM group_project
                WHERE project_group_id = :group_id
    ");

            $check->execute([
                ':group_id' => $group_id
            ]);

            if (!$check->fetch()) {

                $_SESSION['alert'] = [
                    'icon' => 'error',
                    'title' => 'ไม่พบข้อมูล!',
                    'text' => 'ไม่พบกลุ่มโครงการที่ต้องการแก้ไข'
                ];
            } else {

                // อัปเดตข้อมูล
                $stmt = $conn->prepare("
            UPDATE group_project
            SET project_group_name = :group_name
            WHERE project_group_id = :group_id
        ");

                $stmt->execute([
                    ':group_id' => $group_id,
                    ':group_name' => $group_name
                ]);

                $_SESSION['alert'] = [
                    'icon' => 'success',
                    'title' => 'สำเร็จ!',
                    'text' => 'แก้ไขกลุ่มโครงการเรียบร้อยแล้ว'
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

    header("Location: /budgetmanagement/index.php?page=projectgroups");
    exit;
}
