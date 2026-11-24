<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['budget_type'])) {

    $budget_type = trim($_POST['budget_type'] ?? '');

    if ($budget_type !== '') {

        try {

            // ตรวจสอบว่ามีประเภทค่าใช้จ่ายนี้หรือไม่
            $check = $conn->prepare("
                SELECT budget_type
                FROM budget_types
                WHERE budget_type = :budget_type
            ");

            $check->execute([
                ':budget_type' => $budget_type
            ]);

            if ($check->fetch(PDO::FETCH_ASSOC)) {

                // ตรวจสอบว่ามีโครงการใช้งานประเภทค่าใช้จ่ายนี้หรือไม่
                $checkBudget = $conn->prepare("
                    SELECT COUNT(*)
                    FROM projects
                    WHERE budget_type = :budget_type
                ");

                $checkBudget->execute([
                    ':budget_type' => $budget_type
                ]);

                $totalBudget = (int) $checkBudget->fetchColumn();

                if ($totalBudget > 0) {

                    $_SESSION['alert'] = [
                        'icon' => 'warning',
                        'title' => 'ไม่สามารถลบได้!',
                        'text' => 'ประเภทค่าใช้จ่ายนี้มีโครงการใช้งานอยู่ ' . $totalBudget . ' รายการ'
                    ];
                } else {

                    // ลบข้อมูลประเภทค่าใช้จ่าย
                    $stmt = $conn->prepare("
                        DELETE FROM budget_types
                        WHERE budget_type = :budget_type
                    ");

                    $stmt->execute([
                        ':budget_type' => $budget_type
                    ]);

                    $_SESSION['alert'] = [
                        'icon' => 'success',
                        'title' => 'สำเร็จ!',
                        'text' => 'ลบประเภทค่าใช้จ่ายเรียบร้อยแล้ว'
                    ];
                }
            } else {

                $_SESSION['alert'] = [
                    'icon' => 'error',
                    'title' => 'ไม่พบข้อมูล!',
                    'text' => 'ไม่พบประเภทค่าใช้จ่ายที่ต้องการลบ'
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
            'text' => 'ไม่พบรหัสประเภทค่าใช้จ่าย'
        ];
    }

    header("Location: /budgetmanagement/index.php?page=budgettype");
    exit;
}

header("Location: /budgetmanagement/index.php?page=budgettype");
exit;
