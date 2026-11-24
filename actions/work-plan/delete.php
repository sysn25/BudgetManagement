<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['plan_id'])) {

    $plan_id = trim($_POST['plan_id'] ?? '');

    if ($plan_id !== '') {

        try {

            // ตรวจสอบว่ามีแผนงานนี้หรือไม่
            $check = $conn->prepare("
                SELECT plan_id
                FROM work_plans
                WHERE plan_id = :plan_id
            ");

            $check->execute([
                ':plan_id' => $plan_id
            ]);

            if ($check->fetch(PDO::FETCH_ASSOC)) {

                // ตรวจสอบว่ามีโครงการใช้งานแผนงานนี้หรือไม่
                $checkPlans = $conn->prepare("
                    SELECT COUNT(*)
                    FROM projects
                    WHERE plan_id = :plan_id
                ");

                $checkPlans->execute([
                    ':plan_id' => $plan_id
                ]);

                $totalPlans = (int) $checkPlans->fetchColumn();

                if ($totalPlans > 0) {

                    $_SESSION['alert'] = [
                        'icon' => 'warning',
                        'title' => 'ไม่สามารถลบได้!',
                        'text' => 'แผนงานนี้มีโครงการใช้งานอยู่ ' . $totalPlans . ' รายการ'
                    ];

                } else {

                    // ลบข้อมูลแผนงาน
                    $stmt = $conn->prepare("
                        DELETE FROM work_plans
                        WHERE plan_id = :plan_id
                    ");

                    $stmt->execute([
                        ':plan_id' => $plan_id
                    ]);

                    $_SESSION['alert'] = [
                        'icon' => 'success',
                        'title' => 'สำเร็จ!',
                        'text' => 'ลบแผนงานเรียบร้อยแล้ว'
                    ];
                }

            } else {

                $_SESSION['alert'] = [
                    'icon' => 'error',
                    'title' => 'ไม่พบข้อมูล!',
                    'text' => 'ไม่พบแผนงานที่ต้องการลบ'
                ];
            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $_SESSION['alert'] = [
                'icon' => 'error',
                'title' => 'ไม่สามารถลบได้!',
                'text' => 'เกิดข้อผิดพลาดในการลบข้อมูล กรุณาตรวจสอบฐานข้อมูล'
            ];
        }

    } else {

        $_SESSION['alert'] = [
            'icon' => 'warning',
            'title' => 'กรุณาตรวจสอบ!',
            'text' => 'ไม่พบรหัสแผนงาน'
        ];
    }

    header("Location: /budgetmanagement/index.php?page=workplan");
    exit;
}

header("Location: /budgetmanagement/index.php?page=workplan");
exit;
