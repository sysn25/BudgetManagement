<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['committee_id'])) {

    $committee_id = trim($_POST['committee_id'] ?? '');

    if ($committee_id !== '') {

        try {

            // ตรวจสอบว่ามีตำแหน่งกรรมการนี้หรือไม่
            $check = $conn->prepare("
                SELECT committee_id
                FROM committee_positions
                WHERE committee_id = :committee_id
            ");

            $check->execute([
                ':committee_id' => $committee_id
            ]);

            if ($check->fetch(PDO::FETCH_ASSOC)) {

                // ตรวจสอบว่ามีโครงการใช้งานตำแหน่งกรรมการนี้หรือไม่
                $checkCommittees = $conn->prepare("
                    SELECT COUNT(*)
                    FROM project_committees
                    WHERE committee_id = :committee_id
                ");

                $checkCommittees->execute([
                    ':committee_id' => $committee_id
                ]);

                $totalCommittees = (int) $checkCommittees->fetchColumn();

                if ($totalCommittees > 0) {

                    $_SESSION['alert'] = [
                        'icon' => 'warning',
                        'title' => 'ไม่สามารถลบได้!',
                        'text' => 'ตำแหน่งกรรมการนี้มีการใช้งานอยู่ ' . $totalCommittees . ' รายการ'
                    ];

                } else {

                    // ลบข้อมูลตำแหน่งกรรมการ
                    $stmt = $conn->prepare("
                        DELETE FROM committee_positions
                        WHERE committee_id = :committee_id
                    ");

                    $stmt->execute([
                        ':committee_id' => $committee_id
                    ]);

                    $_SESSION['alert'] = [
                        'icon' => 'success',
                        'title' => 'สำเร็จ!',
                        'text' => 'ลบตำแหน่งกรรมการเรียบร้อยแล้ว'
                    ];
                }

            } else {

                $_SESSION['alert'] = [
                    'icon' => 'error',
                    'title' => 'ไม่พบข้อมูล!',
                    'text' => 'ไม่พบตำแหน่งกรรมการที่ต้องการลบ'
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
            'text' => 'ไม่พบรหัสตำแหน่งกรรมการ'
        ];
    }

    header("Location: /budgetmanagement/index.php?page=position");
    exit;
}

header("Location: /budgetmanagement/index.php?page=position");
exit;
