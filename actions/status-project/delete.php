<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status_id'])) {

    $status_id = trim($_POST['status_id'] ?? '');

    if ($status_id !== '') {

        try {

            // ตรวจสอบว่ามีสถานะโครงการนี้หรือไม่
            $check = $conn->prepare("
                SELECT status_id
                FROM status_projects
                WHERE status_id = :status_id
            ");

            $check->execute([
                ':status_id' => $status_id
            ]);

            if ($check->fetch(PDO::FETCH_ASSOC)) {

                // ตรวจสอบว่ามีโครงการใช้งานสถานะนี้หรือไม่
                $checkProjects = $conn->prepare("
                    SELECT COUNT(*)
                    FROM projects
                    WHERE status_id = :status_id
                ");

                $checkProjects->execute([
                    ':status_id' => $status_id
                ]);

                $totalProjects = (int) $checkProjects->fetchColumn();

                if ($totalProjects > 0) {

                    $_SESSION['alert'] = [
                        'icon' => 'warning',
                        'title' => 'ไม่สามารถลบได้!',
                        'text' => 'สถานะโครงการนี้มีโครงการใช้งานอยู่ ' . $totalProjects . ' รายการ'
                    ];
                } else {

                    // ลบข้อมูลสถานะโครงการ
                    $stmt = $conn->prepare("
                        DELETE FROM status_projects
                        WHERE status_id = :status_id
                    ");

                    $stmt->execute([
                        ':status_id' => $status_id
                    ]);

                    $_SESSION['alert'] = [
                        'icon' => 'success',
                        'title' => 'สำเร็จ!',
                        'text' => 'ลบสถานะโครงการเรียบร้อยแล้ว'
                    ];
                }
            } else {

                $_SESSION['alert'] = [
                    'icon' => 'error',
                    'title' => 'ไม่พบข้อมูล!',
                    'text' => 'ไม่พบสถานะโครงการที่ต้องการลบ'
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
            'text' => 'ไม่พบรหัสสถานะโครงการ'
        ];
    }

    header("Location: /budgetmanagement/index.php?page=statusproject");
    exit;
}

header("Location: /budgetmanagement/index.php?page=statusproject");
exit;
