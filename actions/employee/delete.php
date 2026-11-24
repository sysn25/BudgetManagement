<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['employees_id'])) {

    $employees_id = trim($_POST['employees_id'] ?? '');

    if ($employees_id !== '') {

        try {

            // ตรวจสอบว่ามีพนักงานนี้หรือไม่
            $check = $conn->prepare("
                SELECT employees_id, resp_group_id
                FROM employees
                WHERE employees_id = :employees_id
            ");

            $check->execute([
                ':employees_id' => $employees_id
            ]);

            $employee = $check->fetch(PDO::FETCH_ASSOC);

            if ($employee) {

                // ตรวจสอบว่าพนักงานมีรายชื่ออยู่ในคณะกรรมการโครงการหรือไม่
                $checkProjects = $conn->prepare("
                    SELECT COUNT(*)
                    FROM project_committees
                    WHERE employee_id = :employees_id
                ");

                $checkProjects->execute([
                    ':employees_id' => $employees_id
                ]);

                $totalProjects = (int) $checkProjects->fetchColumn();

                if ($totalProjects > 0) {

                    $_SESSION['alert'] = [
                        'icon' => 'warning',
                        'title' => 'ไม่สามารถลบได้!',
                        'text' => 'พนักงานคนนี้มีรายชื่อเป็นกรรมการในโครงการ ' . $totalProjects . ' รายการ'
                    ];
                } else {

                    // ลบข้อมูลพนักงาน
                    $stmt = $conn->prepare("
        DELETE FROM employees
        WHERE employees_id = :employees_id
    ");

                    $stmt->execute([
                        ':employees_id' => $employees_id
                    ]);

                    $_SESSION['alert'] = [
                        'icon' => 'success',
                        'title' => 'สำเร็จ!',
                        'text' => 'ลบข้อมูลพนักงานเรียบร้อยแล้ว'
                    ];
                }
            } else {

                $_SESSION['alert'] = [
                    'icon' => 'error',
                    'title' => 'ไม่พบข้อมูล!',
                    'text' => 'ไม่พบพนักงานที่ต้องการลบ'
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
            'text' => 'ไม่พบรหัสพนักงาน'
        ];
    }
}

header("Location: /budgetmanagement/index.php?page=employee");
exit;
