<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (isset($_POST['save_budgettype'])) {

    $budget_type = trim($_POST['budget_type'] ?? '');
    $budget_name = trim($_POST['budget_name'] ?? '');

    if ($budget_type !== '' && $budget_name !== '') {

        try {
            $stmt = $conn->prepare("
                INSERT INTO budget_types
                (budget_type, budget_name)
                VALUES (:budget_type, :budget_name)
            ");

            $stmt->execute([
                ':budget_type' => $budget_type,
                ':budget_name' => $budget_name
            ]);

            $_SESSION['alert'] = [
                'icon' => 'success',
                'title' => 'สำเร็จ!',
                'text' => 'เพิ่มประเภทงบประมาณเรียบร้อยแล้ว'
            ];
        } catch (PDOException $e) {

            $_SESSION['alert'] = [
                'icon' => 'error',
                'title' => 'ไม่สำเร็จ!',
                'text' => 'ไม่สามารถเพิ่มข้อมูลได้ กรุณาตรวจสอบรหัสประเภทงบประมาณ'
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
