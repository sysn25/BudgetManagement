<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (isset($_POST['update_resp_group'])) {

    $resp_group_id = trim($_POST['resp_group_id'] ?? '');
    $resp_group_name = trim($_POST['resp_group_name'] ?? '');

    if ($resp_group_id !== '' && $resp_group_name !== '') {

        try {

            // ตรวจสอบว่ามีกลุ่มผู้รับผิดชอบนี้อยู่หรือไม่
            $check = $conn->prepare("
                SELECT resp_group_id
                FROM resp_groups
                WHERE resp_group_id = :resp_group_id
            ");

            $check->execute([
                ':resp_group_id' => $resp_group_id
            ]);

            if (!$check->fetch()) {

                $_SESSION['alert'] = [
                    'icon' => 'error',
                    'title' => 'ไม่พบข้อมูล!',
                    'text' => 'ไม่พบกลุ่มผู้รับผิดชอบที่ต้องการแก้ไข'
                ];

            } else {

                // อัปเดตข้อมูล
                $stmt = $conn->prepare("
                    UPDATE resp_groups
                    SET resp_group_name = :resp_group_name
                    WHERE resp_group_id = :resp_group_id
                ");

                $stmt->execute([
                    ':resp_group_id' => $resp_group_id,
                    ':resp_group_name' => $resp_group_name
                ]);

                $_SESSION['alert'] = [
                    'icon' => 'success',
                    'title' => 'สำเร็จ!',
                    'text' => 'แก้ไขกลุ่มผู้รับผิดชอบโครงการเรียบร้อยแล้ว'
                ];
            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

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

    header("Location: /budgetmanagement/index.php?page=respgroup");
    exit;
}
