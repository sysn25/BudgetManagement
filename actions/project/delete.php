
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['project_id'])) {

    $project_id = trim($_POST['project_id'] ?? '');

    if ($project_id !== '') {

        try {

            // ตรวจสอบว่ามีโครงการนี้หรือไม่
            $check = $conn->prepare("
                SELECT project_id
                FROM projects
                WHERE project_id = :project_id
            ");

            $check->execute([
                ':project_id' => $project_id
            ]);

            $project = $check->fetch(PDO::FETCH_ASSOC);

            if ($project) {

                // ตรวจสอบว่าโครงการมีรายชื่อกรรมการอยู่หรือไม่
                $checkCommittees = $conn->prepare("
                    SELECT COUNT(*)
                    FROM project_committees
                    WHERE project_id = :project_id
                ");

                $checkCommittees->execute([
                    ':project_id' => $project_id
                ]);

                $totalCommittees = (int) $checkCommittees->fetchColumn();

                if ($totalCommittees > 0) {

                    $_SESSION['alert'] = [
                        'icon' => 'warning',
                        'title' => 'ไม่สามารถลบได้!',
                        'text' => 'โครงการนี้มีข้อมูลกรรมการอยู่ ' . $totalCommittees . ' รายการ'
                    ];

                } else {

                    // ลบข้อมูลโครงการ
                    $stmt = $conn->prepare("
                        DELETE FROM projects
                        WHERE project_id = :project_id
                    ");

                    $stmt->execute([
                        ':project_id' => $project_id
                    ]);

                    $_SESSION['alert'] = [
                        'icon' => 'success',
                        'title' => 'สำเร็จ!',
                        'text' => 'ลบข้อมูลโครงการเรียบร้อยแล้ว'
                    ];
                }

            } else {

                $_SESSION['alert'] = [
                    'icon' => 'error',
                    'title' => 'ไม่พบข้อมูล!',
                    'text' => 'ไม่พบโครงการที่ต้องการลบ'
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
            'text' => 'ไม่พบรหัสโครงการ'
        ];
    }
}

header("Location: /budgetmanagement/index.php?page=projects");
exit;
