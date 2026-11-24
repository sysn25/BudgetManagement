<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (isset($_POST['update_company'])) {

    $company_id = trim($_POST['company_id'] ?? '');
    $company_name = trim($_POST['company_name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $contact_phone = trim($_POST['contact_phone'] ?? '');

    if ($company_id !== '' && $company_name !== '') {

        try {

            // ตรวจสอบว่ามีผู้ประกอบการนี้อยู่หรือไม่
            $check = $conn->prepare("
                SELECT company_id
                FROM companies
                WHERE company_id = :company_id
            ");

            $check->execute([
                ':company_id' => $company_id
            ]);

            if (!$check->fetch()) {

                $_SESSION['alert'] = [
                    'icon' => 'error',
                    'title' => 'ไม่พบข้อมูล!',
                    'text' => 'ไม่พบผู้ประกอบการที่ต้องการแก้ไข'
                ];

            } else {

                // อัปเดตข้อมูลผู้ประกอบการ
                $stmt = $conn->prepare("
                    UPDATE companies
                    SET
                        company_name = :company_name,
                        address = :address,
                        contact_phone = :contact_phone
                    WHERE company_id = :company_id
                ");

                $stmt->execute([
                    ':company_id' => $company_id,
                    ':company_name' => $company_name,
                    ':address' => $address !== '' ? $address : null,
                    ':contact_phone' => $contact_phone !== '' ? $contact_phone : null
                ]);

                $_SESSION['alert'] = [
                    'icon' => 'success',
                    'title' => 'สำเร็จ!',
                    'text' => 'แก้ไขข้อมูลผู้ประกอบการเรียบร้อยแล้ว'
                ];
            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $_SESSION['alert'] = [
                'icon' => 'error',
                'title' => 'ไม่สำเร็จ!',
                'text' => 'ไม่สามารถแก้ไขข้อมูลได้'
            ];
        }

    } else {

        $_SESSION['alert'] = [
            'icon' => 'warning',
            'title' => 'กรุณาตรวจสอบ!',
            'text' => 'กรุณากรอกรหัสและชื่อผู้ประกอบการ'
        ];
    }

    header("Location: /budgetmanagement/index.php?page=company");
    exit;
}
