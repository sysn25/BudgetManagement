
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['procurement_id'])) {

    $procurement_id = trim($_POST['procurement_id'] ?? '');

    if ($procurement_id !== '') {

        try {

            // ตรวจสอบว่ามีแผนจัดซื้อจัดจ้างนี้หรือไม่
            $check = $conn->prepare("
                SELECT procurement_id
                FROM procurement_plans
                WHERE procurement_id = :procurement_id
            ");

            $check->execute([
                ':procurement_id' => $procurement_id
            ]);

            if ($check->fetch(PDO::FETCH_ASSOC)) {

                // ลบข้อมูลแผนจัดซื้อจัดจ้าง
                $stmt = $conn->prepare("
                    DELETE FROM procurement_plans
                    WHERE procurement_id = :procurement_id
                ");

                $stmt->execute([
                    ':procurement_id' => $procurement_id
                ]);

                $_SESSION['alert'] = [
                    'icon' => 'success',
                    'title' => 'สำเร็จ!',
                    'text' => 'ลบข้อมูลแผนจัดซื้อจัดจ้างเรียบร้อยแล้ว'
                ];

            } else {

                $_SESSION['alert'] = [
                    'icon' => 'error',
                    'title' => 'ไม่พบข้อมูล!',
                    'text' => 'ไม่พบแผนจัดซื้อจัดจ้างที่ต้องการลบ'
                ];
            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $_SESSION['alert'] = [
                'icon' => 'warning',
                'title' => 'ไม่สามารถลบได้!',
                'text' => 'ไม่สามารถลบข้อมูลแผนจัดซื้อจัดจ้างได้'
            ];
        }

    } else {

        $_SESSION['alert'] = [
            'icon' => 'warning',
            'title' => 'กรุณาตรวจสอบ!',
            'text' => 'ไม่พบรหัสแผนจัดซื้อจัดจ้าง'
        ];
    }
}

header("Location: /budgetmanagement/index.php?page=procurement");
exit;
