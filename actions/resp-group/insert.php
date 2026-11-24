<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (isset($_POST['save_resp_group'])) {

    $resp_group_id = trim($_POST['resp_group_id'] ?? '');
    $resp_group_name = trim($_POST['resp_group_name'] ?? '');

    if ($resp_group_id !== '' && $resp_group_name !== '') {

        try {

            $stmt = $conn->prepare("
                INSERT INTO resp_groups
                (resp_group_id, resp_group_name)
                VALUES (:resp_group_id, :resp_group_name)
            ");

            $stmt->execute([
                ':resp_group_id' => $resp_group_id,
                ':resp_group_name' => $resp_group_name
            ]);

            $_SESSION['alert'] = [
                'icon' => 'success',
                'title' => 'สำเร็จ!',
                'text' => 'เพิ่มกลุ่มผู้รับผิดชอบโครงการเรียบร้อยแล้ว'
            ];

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $_SESSION['alert'] = [
                'icon' => 'error',
                'title' => 'ไม่สำเร็จ!',
                'text' => 'ไม่สามารถเพิ่มข้อมูลได้ กรุณาตรวจสอบรหัสกลุ่มผู้รับผิดชอบ'
            ];
        }

    } else {

        $_SESSION['alert'] = [
            'icon' => 'warning',
            'title' => 'กรุณาตรวจสอบ!',
            'text' => 'กรุณากรอกข้อมูลให้ครบถ้วน'
        ];
    }

    header("Location: /budgetmanagement/index.php?page=respgroup");
    exit;
}
