
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['project_id'], $_POST['committee_type'])
) {

    $project_id = trim($_POST['project_id'] ?? '');
    $committee_type = trim($_POST['committee_type'] ?? '');

    if ($project_id !== '' && $committee_type !== '') {

        try {

            // ตรวจสอบว่ามีข้อมูลคณะกรรมการนี้หรือไม่
            $check = $conn->prepare("
                SELECT COUNT(*)
                FROM project_committees
                WHERE project_id = :project_id
                AND committee_type = :committee_type
            ");

            $check->execute([
                ':project_id' => $project_id,
                ':committee_type' => $committee_type
            ]);

            $totalCommittees = (int)$check->fetchColumn();

            if ($totalCommittees > 0) {

                // ลบข้อมูลคณะกรรมการทั้งหมดของโครงการและประเภทที่เลือก
                $stmt = $conn->prepare("
                    DELETE FROM project_committees
                    WHERE project_id = :project_id
                    AND committee_type = :committee_type
                ");

                $stmt->execute([
                    ':project_id' => $project_id,
                    ':committee_type' => $committee_type
                ]);

                $_SESSION['alert'] = [
                    'icon' => 'success',
                    'title' => 'สำเร็จ!',
                    'text' => 'ลบข้อมูลคณะกรรมการเรียบร้อยแล้ว จำนวน ' . $totalCommittees . ' รายการ'
                ];

            } else {

                $_SESSION['alert'] = [
                    'icon' => 'error',
                    'title' => 'ไม่พบข้อมูล!',
                    'text' => 'ไม่พบข้อมูลคณะกรรมการที่ต้องการลบ'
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
            'text' => 'กรุณาระบุรหัสโครงการและประเภทคณะกรรมการ'
        ];
    }
}

header("Location: /budgetmanagement/index.php?page=projectcommittee");
exit;
