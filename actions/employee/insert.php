<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (isset($_POST['save_employee'])) {

    $employees_id = trim($_POST['employees_id'] ?? '');
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $resp_group_id = trim($_POST['resp_group_id'] ?? '');

    // ตรวจสอบข้อมูลที่จำเป็น
    if ($employees_id !== '' && $first_name !== '' && $last_name !== '') {

        try {
            $stmt = $conn->prepare("
                INSERT INTO employees
                (employees_id, first_name, last_name, resp_group_id)
                VALUES (:employees_id, :first_name, :last_name, :resp_group_id)
            ");

            $stmt->execute([
                ':employees_id' => $employees_id,
                ':first_name' => $first_name,
                ':last_name' => $last_name,
                ':resp_group_id' => $resp_group_id !== '' ? $resp_group_id : null
            ]);

            $_SESSION['alert'] = [
                'icon' => 'success',
                'title' => 'สำเร็จ!',
                'text' => 'เพิ่มข้อมูลพนักงานเรียบร้อยแล้ว'
            ];

        } catch (PDOException $e) {

            $_SESSION['alert'] = [
                'icon' => 'error',
                'title' => 'ไม่สำเร็จ!',
                'text' => 'ไม่สามารถเพิ่มข้อมูลได้ กรุณาตรวจสอบรหัสพนักงาน'
            ];
        }

    } else {

        $_SESSION['alert'] = [
            'icon' => 'warning',
            'title' => 'กรุณาตรวจสอบ!',
            'text' => 'กรุณากรอกข้อมูลให้ครบถ้วน'
        ];
    }

    header("Location: /budgetmanagement/index.php?page=employee");
    exit;
}