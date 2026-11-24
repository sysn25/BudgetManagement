<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (isset($_POST['update_committee'])) {

    $committee_id = trim($_POST['committee_id'] ?? '');
    $committee_name = trim($_POST['committee_name'] ?? '');

    if ($committee_id !== '' && $committee_name !== '') {

        try {

            // ตรวจสอบว่ามีตำแหน่งกรรมการนี้อยู่หรือไม่
            $check = $conn->prepare("
                SELECT committee_id
                FROM committee_positions
                WHERE committee_id = :committee_id
            ");

            $check->execute([
                ':committee_id' => $committee_id
            ]);

            if (!$check->fetch()) {

                $_SESSION['alert'] = [
                    'icon' => 'error',
                    'title' => 'ไม่พบข้อมูล!',
                    'text' => 'ไม่พบตำแหน่งกรรมการที่ต้องการแก้ไข'
                ];

            } else {

                // อัปเดตข้อมูล
                $stmt = $conn->prepare("
                    UPDATE committee_positions
                    SET committee_name = :committee_name
                    WHERE committee_id = :committee_id
                ");

                $stmt->execute([
                    ':committee_id' => $committee_id,
                    ':committee_name' => $committee_name
                ]);

                $_SESSION['alert'] = [
                    'icon' => 'success',
                    'title' => 'สำเร็จ!',
                    'text' => 'แก้ไขตำแหน่งกรรมการเรียบร้อยแล้ว'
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

    header("Location: /budgetmanagement/index.php?page=position");
    exit;
}
