<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (isset($_POST['update_status'])) {

    $status_id = trim($_POST['status_id'] ?? '');
    $project_status = trim($_POST['project_status'] ?? '');
    $status_outcome = trim($_POST['status_outcome'] ?? '');

    if ($status_id !== '' && $project_status !== '') {

        try {

            // ตรวจสอบว่ามีสถานะโครงการนี้อยู่หรือไม่
            $check = $conn->prepare("
                SELECT status_id
                FROM status_projects
                WHERE status_id = :status_id
            ");

            $check->execute([
                ':status_id' => $status_id
            ]);

            if (!$check->fetch()) {

                $_SESSION['alert'] = [
                    'icon' => 'error',
                    'title' => 'ไม่พบข้อมูล!',
                    'text' => 'ไม่พบสถานะโครงการที่ต้องการแก้ไข'
                ];

            } else {

                // อัปเดตข้อมูล
                $stmt = $conn->prepare("
                    UPDATE status_projects
                    SET project_status = :project_status,
                        status_outcome = :status_outcome
                    WHERE status_id = :status_id
                ");

                $stmt->execute([
                    ':status_id' => $status_id,
                    ':project_status' => $project_status,
                    ':status_outcome' => $status_outcome !== '' ? $status_outcome : null
                ]);

                $_SESSION['alert'] = [
                    'icon' => 'success',
                    'title' => 'สำเร็จ!',
                    'text' => 'แก้ไขสถานะโครงการเรียบร้อยแล้ว'
                ];
            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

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

    header("Location: /budgetmanagement/index.php?page=statusproject");
    exit;
}
