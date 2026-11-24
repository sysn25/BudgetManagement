<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['resp_group_id'])) {

    $resp_group_id = trim($_POST['resp_group_id'] ?? '');

    if ($resp_group_id !== '') {

        try {

            // ตรวจสอบว่ามีกลุ่มผู้รับผิดชอบนี้หรือไม่
            $check = $conn->prepare("
                SELECT resp_group_id
                FROM resp_groups
                WHERE resp_group_id = :resp_group_id
            ");

            $check->execute([
                ':resp_group_id' => $resp_group_id
            ]);

            if ($check->fetch(PDO::FETCH_ASSOC)) {

                // ตรวจสอบว่ามีโครงการใช้งานกลุ่มผู้รับผิดชอบนี้หรือไม่
                $checkProjects = $conn->prepare("
    SELECT COUNT(*)
    FROM projects
    WHERE resp_group_id = :resp_group_id
");

                $checkProjects->execute([
                    ':resp_group_id' => $resp_group_id
                ]);

                $totalProjects = (int) $checkProjects->fetchColumn();


                // ตรวจสอบว่ามีบุคลากรใช้งานกลุ่มผู้รับผิดชอบนี้หรือไม่
                $checkEmployees = $conn->prepare("
    SELECT COUNT(*)
    FROM employees
    WHERE resp_group_id = :resp_group_id
");

                $checkEmployees->execute([
                    ':resp_group_id' => $resp_group_id
                ]);

                $totalEmployees = (int) $checkEmployees->fetchColumn();


                // ตรวจสอบผลรวมก่อนลบ
                if ($totalProjects > 0 || $totalEmployees > 0) {

                    $_SESSION['alert'] = [
                        'icon' => 'warning',
                        'title' => 'ไม่สามารถลบได้!',
                        'text' => 'กลุ่มผู้รับผิดชอบนี้มีโครงการใช้งาน ' . $totalProjects .
                            ' รายการ และมีบุคลากรใช้งาน ' . $totalEmployees . ' คน'
                    ];
                } else {

                    // ลบข้อมูลกลุ่มผู้รับผิดชอบ
                    $stmt = $conn->prepare("
        DELETE FROM resp_groups
        WHERE resp_group_id = :resp_group_id
    ");

                    $stmt->execute([
                        ':resp_group_id' => $resp_group_id
                    ]);

                    $_SESSION['alert'] = [
                        'icon' => 'success',
                        'title' => 'สำเร็จ!',
                        'text' => 'ลบกลุ่มผู้รับผิดชอบเรียบร้อยแล้ว'
                    ];
                }
            } else {

                $_SESSION['alert'] = [
                    'icon' => 'error',
                    'title' => 'ไม่พบข้อมูล!',
                    'text' => 'ไม่พบกลุ่มผู้รับผิดชอบที่ต้องการลบ'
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
            'text' => 'ไม่พบรหัสกลุ่มผู้รับผิดชอบ'
        ];
    }

    header("Location: /budgetmanagement/index.php?page=respgroup");
    exit;
}

header("Location: /budgetmanagement/index.php?page=respgroup");
exit;
