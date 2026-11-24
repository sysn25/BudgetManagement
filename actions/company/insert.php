<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (isset($_POST['save_company'])) {

    $company_id = trim($_POST['company_id'] ?? '');
    $company_name = trim($_POST['company_name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $contact_phone = trim($_POST['contact_phone'] ?? '');

    if ($company_id !== '' && $company_name !== '') {

        try {

            $stmt = $conn->prepare("
                INSERT INTO companies
                (company_id, company_name, address, contact_phone)
                VALUES
                (:company_id, :company_name, :address, :contact_phone)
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
                'text' => 'เพิ่มข้อมูลผู้ประกอบการเรียบร้อยแล้ว'
            ];

        } catch (PDOException $e) {

            $_SESSION['alert'] = [
                'icon' => 'error',
                'title' => 'ไม่สำเร็จ!',
                'text' => 'ไม่สามารถเพิ่มข้อมูลได้ กรุณาตรวจสอบรหัสผู้ประกอบการ'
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
