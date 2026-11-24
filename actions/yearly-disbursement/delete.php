
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['disbursement_id'])) {

    $disbursement_id = trim($_POST['disbursement_id'] ?? '');

    if ($disbursement_id !== '') {

        try {

            // ตรวจสอบว่ามีข้อมูลรายการเบิกจ่ายนี้หรือไม่
            $check = $conn->prepare("
                SELECT disbursement_id
                FROM yearly_disbursements
                WHERE disbursement_id = :disbursement_id
            ");

            $check->execute([
                ':disbursement_id' => $disbursement_id
            ]);

            if ($check->fetch(PDO::FETCH_ASSOC)) {

                // ลบข้อมูลรายการเบิกจ่าย
                $stmt = $conn->prepare("
                    DELETE FROM yearly_disbursements
                    WHERE disbursement_id = :disbursement_id
                ");

                $stmt->execute([
                    ':disbursement_id' => $disbursement_id
                ]);

                $_SESSION['alert'] = [
                    'icon' => 'success',
                    'title' => 'สำเร็จ!',
                    'text' => 'ลบข้อมูลการเบิกจ่ายเรียบร้อยแล้ว'
                ];

            } else {

                $_SESSION['alert'] = [
                    'icon' => 'error',
                    'title' => 'ไม่พบข้อมูล!',
                    'text' => 'ไม่พบรายการเบิกจ่ายที่ต้องการลบ'
                ];
            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $_SESSION['alert'] = [
                'icon' => 'warning',
                'title' => 'ไม่สามารถลบได้!',
                'text' => 'ไม่สามารถลบข้อมูลการเบิกจ่ายได้'
            ];
        }

    } else {

        $_SESSION['alert'] = [
            'icon' => 'warning',
            'title' => 'กรุณาตรวจสอบ!',
            'text' => 'ไม่พบรหัสรายการเบิกจ่าย'
        ];
    }
}

header("Location: /budgetmanagement/index.php?page=yearly");
exit;
