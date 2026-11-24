<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['return_id'])) {

    $return_id = trim($_POST['return_id'] ?? '');

    if ($return_id !== '') {

        try {

            // ตรวจสอบว่ามีข้อมูลส่งคืนเงินคลังนี้หรือไม่
            $check = $conn->prepare("
                SELECT return_id
                FROM returned_budgets
                WHERE return_id = :return_id
            ");

            $check->execute([
                ':return_id' => $return_id
            ]);

            if ($check->fetch(PDO::FETCH_ASSOC)) {

                // ลบข้อมูลส่งคืนเงินคลัง
                $stmt = $conn->prepare("
                    DELETE FROM returned_budgets
                    WHERE return_id = :return_id
                ");

                $stmt->execute([
                    ':return_id' => $return_id
                ]);

                $_SESSION['alert'] = [
                    'icon' => 'success',
                    'title' => 'สำเร็จ!',
                    'text' => 'ลบข้อมูลส่งคืนเงินคลังเรียบร้อยแล้ว'
                ];

            } else {

                $_SESSION['alert'] = [
                    'icon' => 'error',
                    'title' => 'ไม่พบข้อมูล!',
                    'text' => 'ไม่พบข้อมูลส่งคืนเงินคลังที่ต้องการลบ'
                ];
            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $_SESSION['alert'] = [
                'icon' => 'warning',
                'title' => 'ไม่สามารถลบได้!',
                'text' => 'ไม่สามารถลบข้อมูลส่งคืนเงินคลังได้ เนื่องจากอาจมีข้อมูลอื่นใช้งานอยู่'
            ];
        }

    } else {

        $_SESSION['alert'] = [
            'icon' => 'warning',
            'title' => 'กรุณาตรวจสอบ!',
            'text' => 'ไม่พบรหัสรายการส่งคืนเงินคลัง'
        ];
    }
}

header("Location: /budgetmanagement/index.php?page=returned");
exit;
