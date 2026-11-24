<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (isset($_POST['update_plan'])) {

    $plan_id = trim($_POST['plan_id'] ?? '');
    $plan_name = trim($_POST['plan_name'] ?? '');

    if ($plan_id !== '' && $plan_name !== '') {

        try {

            // ตรวจสอบว่ามีแผนงานนี้อยู่หรือไม่
            $check = $conn->prepare("
                SELECT plan_id
                FROM work_plans
                WHERE plan_id = :plan_id
    ");

            $check->execute([
                ':plan_id' => $plan_id
            ]);

            if (!$check->fetch()) {

                $_SESSION['alert'] = [
                    'icon' => 'error',
                    'title' => 'ไม่พบข้อมูล!',
                    'text' => 'ไม่พบแผนงานที่ต้องการแก้ไข'
                ];
            } else {

                // อัปเดตข้อมูล
                $stmt = $conn->prepare("
            UPDATE work_plans
            SET plan_name = :plan_name
            WHERE plan_id = :plan_id
        ");

                $stmt->execute([
                    ':plan_id' => $plan_id,
                    ':plan_name' => $plan_name
                ]);

                $_SESSION['alert'] = [
                    'icon' => 'success',
                    'title' => 'สำเร็จ!',
                    'text' => 'แก้ไขแผนงานเรียบร้อยแล้ว'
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

    header("Location: /budgetmanagement/index.php?page=workplan");
    exit;
}
