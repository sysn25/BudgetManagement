<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (isset($_POST['save_status'])) {

    $status_id = trim($_POST['status_id'] ?? '');
    $project_status = trim($_POST['project_status'] ?? '');
    $status_outcome = trim($_POST['status_outcome'] ?? '');

    if ($status_id !== '' && $project_status !== '') {

        try {

            $stmt = $conn->prepare("
                INSERT INTO status_projects
                (status_id, project_status, status_outcome)
                VALUES (:status_id, :project_status, :status_outcome)
            ");

            $stmt->execute([
                ':status_id' => $status_id,
                ':project_status' => $project_status,
                ':status_outcome' => $status_outcome !== '' ? $status_outcome : null
            ]);

            $_SESSION['alert'] = [
                'icon' => 'success',
                'title' => 'สำเร็จ!',
                'text' => 'เพิ่มสถานะโครงการเรียบร้อยแล้ว'
            ];

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $_SESSION['alert'] = [
                'icon' => 'error',
                'title' => 'ไม่สำเร็จ!',
                'text' => 'ไม่สามารถเพิ่มข้อมูลได้ กรุณาตรวจสอบรหัสสถานะโครงการ'
            ];
        }

    } else {

        $_SESSION['alert'] = [
            'icon' => 'warning',
            'title' => 'กรุณาตรวจสอบ!',
            'text' => 'กรุณากรอกรหัสและชื่อสถานะโครงการ'
        ];
    }

    header("Location: /budgetmanagement/index.php?page=statusproject");
    exit;
}
