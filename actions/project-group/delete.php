<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['project_group_id'])) {
    $group_id = trim($_POST['project_group_id'] ?? '');

    if ($group_id !== '') {

        try {

            // ตรวจสอบว่ามีกลุ่มโครงการนี้หรือไม่
            $check = $conn->prepare("
        SELECT project_group_id
        FROM group_project
        WHERE project_group_id = :group_id
    ");

            $check->execute([
                ':group_id' => $group_id
            ]);

            if ($check->fetch(PDO::FETCH_ASSOC)) {

                // ตรวจสอบว่ามีโครงการใช้งานกลุ่มนี้อยู่หรือไม่
                $checkProjects = $conn->prepare("
            SELECT COUNT(*)
            FROM projects
            WHERE project_group_id = :group_id
        ");

                $checkProjects->execute([
                    ':group_id' => $group_id
                ]);

                $totalProjects = (int) $checkProjects->fetchColumn();

                if ($totalProjects > 0) {

                    $_SESSION['alert'] = [
                        'icon' => 'warning',
                        'title' => 'ไม่สามารถลบได้!',
                        'text' => 'กลุ่มโครงการนี้มีโครงการใช้งานอยู่ ' . $totalProjects . ' รายการ'
                    ];
                } else {

                    // ลบข้อมูลกลุ่มโครงการ
                    $stmt = $conn->prepare("
                DELETE FROM group_project
                WHERE project_group_id = :group_id
            ");

                    $stmt->execute([
                        ':group_id' => $group_id
                    ]);

                    $_SESSION['alert'] = [
                        'icon' => 'success',
                        'title' => 'สำเร็จ!',
                        'text' => 'ลบกลุ่มโครงการเรียบร้อยแล้ว'
                    ];
                }
            } else {

                $_SESSION['alert'] = [
                    'icon' => 'error',
                    'title' => 'ไม่พบข้อมูล!',
                    'text' => 'ไม่พบกลุ่มโครงการที่ต้องการลบ'
                ];
            }
        } catch (PDOException $e) {

            // บันทึกข้อผิดพลาดไว้ตรวจสอบ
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
            'text' => 'ไม่พบรหัสกลุ่มโครงการ'
        ];
    }

    header("Location: /budgetmanagement/index.php?page=projectgroups");
    exit;
}

// หากไม่ได้ส่งข้อมูลแบบ POST ให้กลับหน้ารายการ
header("Location: /budgetmanagement/index.php?page=projectgroups");
exit;
