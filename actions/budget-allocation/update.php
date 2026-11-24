
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (isset($_POST['update_budget'])) {

    $project_id = trim($_POST['project_id'] ?? '');
    $fiscal_year = trim($_POST['fiscal_year'] ?? '');
    $budget_source = trim($_POST['budget_source'] ?? '');
    $allocated_budget = trim($_POST['allocated_budget'] ?? '');

    if (
        $project_id !== '' &&
        $fiscal_year !== '' &&
        is_numeric($fiscal_year) &&
        $budget_source !== '' &&
        $allocated_budget !== '' &&
        is_numeric($allocated_budget) &&
        $allocated_budget >= 0
    ) {

        try {

            // ตรวจสอบว่ามีโครงการนี้อยู่หรือไม่
            $check = $conn->prepare("
                SELECT project_id
                FROM projects
                WHERE project_id = :project_id
            ");

            $check->execute([
                ':project_id' => $project_id
            ]);

            if (!$check->fetch()) {

                $_SESSION['alert'] = [
                    'icon' => 'error',
                    'title' => 'ไม่พบข้อมูล!',
                    'text' => 'ไม่พบโครงการที่ต้องการจัดสรรงบประมาณ'
                ];
            } else {

                // อัปเดตข้อมูลการจัดสรรงบประมาณ
                $stmt = $conn->prepare("
                    UPDATE projects
                    SET
                        fiscal_year = :fiscal_year,
                        budget_source = :budget_source,
                        allocated_budget = :allocated_budget
                    WHERE project_id = :project_id
                ");

                $stmt->execute([
                    ':project_id' => $project_id,
                    ':fiscal_year' => $fiscal_year,
                    ':budget_source' => $budget_source,
                    ':allocated_budget' => $allocated_budget
                ]);

                $_SESSION['alert'] = [
                    'icon' => 'success',
                    'title' => 'สำเร็จ!',
                    'text' => 'บันทึกการจัดสรรงบประมาณเรียบร้อยแล้ว'
                ];
            }
        } catch (PDOException $e) {

            // แสดงรายละเอียดข้อผิดพลาดชั่วคราว
            $_SESSION['alert'] = [
                'icon' => 'error',
                'title' => 'ไม่สำเร็จ!',
                'text' => $e->getMessage()
            ];
        }
    } else {

        $_SESSION['alert'] = [
            'icon' => 'warning',
            'title' => 'กรุณาตรวจสอบ!',
            'text' => 'กรุณากรอกข้อมูลการจัดสรรงบประมาณให้ครบถ้วนและถูกต้อง'
        ];
    }
} else {

    $_SESSION['alert'] = [
        'icon' => 'error',
        'title' => 'ไม่พบข้อมูล!',
        'text' => 'ไม่ได้รับข้อมูลจากแบบฟอร์ม'
    ];
}

header("Location: /budgetmanagement/index.php?page=budgetallocation");
exit;
