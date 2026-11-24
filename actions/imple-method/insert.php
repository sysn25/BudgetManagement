<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (isset($_POST['save_imple'])) {

    $imple_method_id = trim($_POST['imple_method_id'] ?? '');
    $imple_method_name = trim($_POST['imple_method_name'] ?? '');

    if ($imple_method_id !== '' && $imple_method_name !== '') {

        try {
            $stmt = $conn->prepare("
                INSERT INTO imple_methods
                (imple_method_id, imple_method_name)
                VALUES (:imple_method_id, :imple_method_name)
            ");

            $stmt->execute([
                ':imple_method_id' => $imple_method_id,
                ':imple_method_name' => $imple_method_name
            ]);

            $_SESSION['alert'] = [
                'icon' => 'success',
                'title' => 'สำเร็จ!',
                'text' => 'เพิ่มวิธีดำเนินการเรียบร้อยแล้ว'
            ];
        } catch (PDOException $e) {

            $_SESSION['alert'] = [
                'icon' => 'error',
                'title' => 'ไม่สำเร็จ!',
                'text' => 'ไม่สามารถเพิ่มข้อมูลได้ กรุณาตรวจสอบรหัสวิธีดำเนินการ'
            ];
        }
    } else {

        $_SESSION['alert'] = [
            'icon' => 'warning',
            'title' => 'กรุณาตรวจสอบ!',
            'text' => 'กรุณากรอกข้อมูลให้ครบถ้วน'
        ];
    }

    header("Location: /budgetmanagement/index.php?page=imple");
    exit;
}
