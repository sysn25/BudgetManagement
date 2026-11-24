<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['imple_method_id'])) {

    $imple_method_id = trim($_POST['imple_method_id'] ?? '');

    if ($imple_method_id !== '') {

        try {

            // ตรวจสอบว่ามีวิธีดำเนินการนี้หรือไม่
            $check = $conn->prepare("
                SELECT imple_method_id
                FROM imple_methods
                WHERE imple_method_id = :imple_method_id
            ");

            $check->execute([
                ':imple_method_id' => $imple_method_id
            ]);

            if ($check->fetch(PDO::FETCH_ASSOC)) {

                // ตรวจสอบว่ามีโครงการใช้งานวิธีดำเนินการนี้หรือไม่
                $checkMethods = $conn->prepare("
                    SELECT COUNT(*)
                    FROM projects
                    WHERE imple_method_id = :imple_method_id
                ");

                $checkMethods->execute([
                    ':imple_method_id' => $imple_method_id
                ]);

                $totalMethods = (int) $checkMethods->fetchColumn();

                if ($totalMethods > 0) {

                    $_SESSION['alert'] = [
                        'icon' => 'warning',
                        'title' => 'ไม่สามารถลบได้!',
                        'text' => 'วิธีดำเนินการนี้มีโครงการใช้งานอยู่ ' . $totalMethods . ' รายการ'
                    ];

                } else {

                    // ลบข้อมูลวิธีดำเนินการ
                    $stmt = $conn->prepare("
                        DELETE FROM imple_methods
                        WHERE imple_method_id = :imple_method_id
                    ");

                    $stmt->execute([
                        ':imple_method_id' => $imple_method_id
                    ]);

                    $_SESSION['alert'] = [
                        'icon' => 'success',
                        'title' => 'สำเร็จ!',
                        'text' => 'ลบวิธีดำเนินการเรียบร้อยแล้ว'
                    ];
                }

            } else {

                $_SESSION['alert'] = [
                    'icon' => 'error',
                    'title' => 'ไม่พบข้อมูล!',
                    'text' => 'ไม่พบวิธีดำเนินการที่ต้องการลบ'
                ];
            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $_SESSION['alert'] = [
                'icon' => 'error',
                'title' => 'ไม่สามารถลบได้!',
                'text' => 'เกิดข้อผิดพลาดในการลบข้อมูล กรุณาตรวจสอบฐานข้อมูล'
            ];
        }

    } else {

        $_SESSION['alert'] = [
            'icon' => 'warning',
            'title' => 'กรุณาตรวจสอบ!',
            'text' => 'ไม่พบรหัสวิธีดำเนินการ'
        ];
    }

    header("Location: /budgetmanagement/index.php?page=imple");
    exit;
}

header("Location: /budgetmanagement/index.php?page=imple");
exit;
