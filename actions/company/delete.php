<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['company_id'])) {

    $company_id = trim($_POST['company_id'] ?? '');

    if ($company_id !== '') {

        try {

            // ตรวจสอบว่ามีผู้ประกอบการนี้หรือไม่
            $check = $conn->prepare("
                SELECT company_id
                FROM companies
                WHERE company_id = :company_id
            ");

            $check->execute([
                ':company_id' => $company_id
            ]);

            if ($check->fetch(PDO::FETCH_ASSOC)) {

                // ลบข้อมูลผู้ประกอบการ
                $stmt = $conn->prepare("
                    DELETE FROM companies
                    WHERE company_id = :company_id
                ");

                $stmt->execute([
                    ':company_id' => $company_id
                ]);

                $_SESSION['alert'] = [
                    'icon' => 'success',
                    'title' => 'สำเร็จ!',
                    'text' => 'ลบข้อมูลผู้ประกอบการเรียบร้อยแล้ว'
                ];

            } else {

                $_SESSION['alert'] = [
                    'icon' => 'error',
                    'title' => 'ไม่พบข้อมูล!',
                    'text' => 'ไม่พบผู้ประกอบการที่ต้องการลบ'
                ];
            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $_SESSION['alert'] = [
                'icon' => 'warning',
                'title' => 'ไม่สามารถลบได้!',
                'text' => 'ผู้ประกอบการนี้อาจมีข้อมูลโครงการหรือข้อมูลอื่นใช้งานอยู่'
            ];
        }

    } else {

        $_SESSION['alert'] = [
            'icon' => 'warning',
            'title' => 'กรุณาตรวจสอบ!',
            'text' => 'ไม่พบรหัสผู้ประกอบการ'
        ];
    }
}

header("Location: /budgetmanagement/index.php?page=company");
exit;
