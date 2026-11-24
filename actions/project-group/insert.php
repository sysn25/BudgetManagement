<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (isset($_POST['save_group'])) {

    $group_id = trim($_POST['project_group_id'] ?? '');
    $group_name = trim($_POST['project_group_name'] ?? '');

    if ($group_id !== '' && $group_name !== '') {

        try {
            $stmt = $conn->prepare("
                INSERT INTO group_project
                (project_group_id, project_group_name)
                VALUES (:group_id, :group_name)
            ");

            $stmt->execute([
                ':group_id' => $group_id,
                ':group_name' => $group_name
            ]);

            $_SESSION['alert'] = [
                'icon' => 'success',
                'title' => 'สำเร็จ!',
                'text' => 'เพิ่มกลุ่มโครงการเรียบร้อยแล้ว'
            ];
        } catch (PDOException $e) {

            $_SESSION['alert'] = [
                'icon' => 'error',
                'title' => 'ไม่สำเร็จ!',
                'text' => 'ไม่สามารถเพิ่มข้อมูลได้ กรุณาตรวจสอบรหัสกลุ่มโครงการ'
            ];
        }
    } else {

        $_SESSION['alert'] = [
            'icon' => 'warning',
            'title' => 'กรุณาตรวจสอบ!',
            'text' => 'กรุณากรอกข้อมูลให้ครบถ้วน'
        ];
    }

    header("Location: /budgetmanagement/index.php?page=projectgroups");
    exit;
}
