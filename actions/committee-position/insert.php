<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (isset($_POST['save_committee'])) {

    $committee_id = trim($_POST['committee_id'] ?? '');
    $committee_name = trim($_POST['committee_name'] ?? '');

    if ($committee_id !== '' && $committee_name !== '') {

        try {
            $stmt = $conn->prepare("
                INSERT INTO committee_positions
                (committee_id, committee_name)
                VALUES (:committee_id, :committee_name)
            ");

            $stmt->execute([
                ':committee_id' => $committee_id,
                ':committee_name' => $committee_name
            ]);

            $_SESSION['alert'] = [
                'icon' => 'success',
                'title' => 'สำเร็จ!',
                'text' => 'เพิ่มตำแหน่งกรรมการเรียบร้อยแล้ว'
            ];

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $_SESSION['alert'] = [
                'icon' => 'error',
                'title' => 'ไม่สำเร็จ!',
                'text' => 'ไม่สามารถเพิ่มข้อมูลได้ กรุณาตรวจสอบรหัสตำแหน่งกรรมการ'
            ];
        }

    } else {

        $_SESSION['alert'] = [
            'icon' => 'warning',
            'title' => 'กรุณาตรวจสอบ!',
            'text' => 'กรุณากรอกข้อมูลให้ครบถ้วน'
        ];
    }

    header("Location: /budgetmanagement/index.php?page=position");
    exit;
}
