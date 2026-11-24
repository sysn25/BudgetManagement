
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['residual_id'])) {

    $residual_id = trim($_POST['residual_id'] ?? '');

    if ($residual_id !== '') {

        try {

            // ตรวจสอบว่ามีข้อมูลเงินเหลือจ่ายนี้หรือไม่
            $check = $conn->prepare("
                SELECT residual_id
                FROM residual_budgets
                WHERE residual_id = :residual_id
            ");

            $check->execute([
                ':residual_id' => $residual_id
            ]);

            if ($check->fetch(PDO::FETCH_ASSOC)) {

                // ลบข้อมูลเงินเหลือจ่าย
                $stmt = $conn->prepare("
                    DELETE FROM residual_budgets
                    WHERE residual_id = :residual_id
                ");

                $stmt->execute([
                    ':residual_id' => $residual_id
                ]);

                $_SESSION['alert'] = [
                    'icon' => 'success',
                    'title' => 'สำเร็จ!',
                    'text' => 'ลบข้อมูลเงินเหลือจ่ายเรียบร้อยแล้ว'
                ];

            } else {

                $_SESSION['alert'] = [
                    'icon' => 'error',
                    'title' => 'ไม่พบข้อมูล!',
                    'text' => 'ไม่พบข้อมูลเงินเหลือจ่ายที่ต้องการลบ'
                ];
            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $_SESSION['alert'] = [
                'icon' => 'warning',
                'title' => 'ไม่สามารถลบได้!',
                'text' => 'ไม่สามารถลบข้อมูลเงินเหลือจ่ายได้ เนื่องจากอาจมีข้อมูลอื่นใช้งานอยู่'
            ];
        }

    } else {

        $_SESSION['alert'] = [
            'icon' => 'warning',
            'title' => 'กรุณาตรวจสอบ!',
            'text' => 'ไม่พบรหัสรายการเงินเหลือจ่าย'
        ];
    }
}

header("Location: /budgetmanagement/index.php?page=residual");
exit;
