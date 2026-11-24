<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (isset($_POST['save_plan'])) {

    $plan_id = trim($_POST['plan_id'] ?? '');
    $plan_name = trim($_POST['plan_name'] ?? '');

    if ($plan_id !== '' && $plan_name !== '') {

        try {
            $stmt = $conn->prepare("
                INSERT INTO work_plans
                (plan_id, plan_name)
                VALUES (:plan_id, :plan_name)
            ");

            $stmt->execute([
                ':plan_id' => $plan_id,
                ':plan_name' => $plan_name
            ]);

            $_SESSION['alert'] = [
                'icon' => 'success',
                'title' => 'สำเร็จ!',
                'text' => 'เพิ่มแผนงานเรียบร้อยแล้ว'
            ];
        } catch (PDOException $e) {

            $_SESSION['alert'] = [
                'icon' => 'error',
                'title' => 'ไม่สำเร็จ!',
                'text' => 'ไม่สามารถเพิ่มข้อมูลได้ กรุณาตรวจสอบรหัสแผนงาน'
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
