
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contract_no'])) {

    $contract_no = trim($_POST['contract_no'] ?? '');

    if ($contract_no !== '') {

        try {

            // ตรวจสอบว่ามีข้อมูลสัญญานี้หรือไม่
            $check = $conn->prepare("
                SELECT contract_no
                FROM contracts
                WHERE contract_no = :contract_no
            ");

            $check->execute([
                ':contract_no' => $contract_no
            ]);

            if ($check->fetch(PDO::FETCH_ASSOC)) {

                // ลบข้อมูลสัญญา
                $stmt = $conn->prepare("
                    DELETE FROM contracts
                    WHERE contract_no = :contract_no
                ");

                $stmt->execute([
                    ':contract_no' => $contract_no
                ]);

                $_SESSION['alert'] = [
                    'icon' => 'success',
                    'title' => 'สำเร็จ!',
                    'text' => 'ลบข้อมูลสัญญาเรียบร้อยแล้ว'
                ];

            } else {

                $_SESSION['alert'] = [
                    'icon' => 'error',
                    'title' => 'ไม่พบข้อมูล!',
                    'text' => 'ไม่พบสัญญาที่ต้องการลบ'
                ];
            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $_SESSION['alert'] = [
                'icon' => 'warning',
                'title' => 'ไม่สามารถลบได้!',
                'text' => 'ไม่สามารถลบข้อมูลสัญญาได้'
            ];
        }

    } else {

        $_SESSION['alert'] = [
            'icon' => 'warning',
            'title' => 'กรุณาตรวจสอบ!',
            'text' => 'ไม่พบเลขที่สัญญา'
        ];
    }
}

header("Location: /budgetmanagement/index.php?page=contract");
exit;
