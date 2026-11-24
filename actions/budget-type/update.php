<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (isset($_POST['update_budgettype'])) {

    $budget_type = trim($_POST['budget_type'] ?? '');
    $budget_name = trim($_POST['budget_name'] ?? '');

    if ($budget_type !== '' && $budget_name !== '') {

        try {

            // ตรวจสอบว่ามีประเภทงบประมาณการนี้อยู่หรือไม่
            $check = $conn->prepare("
                SELECT budget_type
                FROM budget_types
                WHERE budget_type = :budget_type
    ");

            $check->execute([
                ':budget_type' => $budget_type
            ]);

            if (!$check->fetch()) {

                $_SESSION['alert'] = [
                    'icon' => 'error',
                    'title' => 'ไม่พบข้อมูล!',
                    'text' => 'ไม่พบประเภทงบประมาณการที่ต้องการแก้ไข'
                ];
            } else {

                // อัปเดตข้อมูล
                $stmt = $conn->prepare("
            UPDATE budget_types
            SET budget_name = :budget_name
            WHERE budget_type = :budget_type
        ");

                $stmt->execute([
                    ':budget_type' => $budget_type,
                    ':budget_name' => $budget_name
                ]);

                $_SESSION['alert'] = [
                    'icon' => 'success',
                    'title' => 'สำเร็จ!',
                    'text' => 'แก้ไขประเภทงบประมาณการเรียบร้อยแล้ว'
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

    header("Location: /budgetmanagement/index.php?page=budgettype");
    exit;
}
