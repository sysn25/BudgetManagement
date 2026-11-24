
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (isset($_POST['update_project'])) {

    $project_id = trim($_POST['project_id'] ?? '');
    $project_name = trim($_POST['project_name'] ?? '');
    $project_group_id = trim($_POST['project_group_id'] ?? '');
    $plan_id = trim($_POST['plan_id'] ?? '');
    $resp_group_id = trim($_POST['resp_group_id'] ?? '');
    $budget_request = trim($_POST['budget_request'] ?? '');
    $status_id = trim($_POST['status_id'] ?? '');
    $notes = trim($_POST['notes'] ?? '');

    if (
        $project_id !== '' &&
        $project_name !== '' &&
        $budget_request !== '' &&
        is_numeric($budget_request) &&
        $budget_request >= 0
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
                    'text' => 'ไม่พบโครงการที่ต้องการแก้ไข'
                ];
            } else {

                // อัปเดตข้อมูลโครงการ
                $stmt = $conn->prepare("
                    UPDATE projects
                    SET
                        project_name = :project_name,
                        project_group_id = :project_group_id,
                        plan_id = :plan_id,
                        resp_group_id = :resp_group_id,
                        budget_request = :budget_request,
                        status_id = :status_id,
                        notes = :notes
                    WHERE project_id = :project_id
                ");

                $stmt->execute([
                    ':project_id' => $project_id,
                    ':project_name' => $project_name,
                    ':project_group_id' => $project_group_id !== '' ? $project_group_id : null,
                    ':plan_id' => $plan_id !== '' ? $plan_id : null,
                    ':resp_group_id' => $resp_group_id !== '' ? $resp_group_id : null,
                    ':budget_request' => $budget_request,
                    ':status_id' => $status_id !== '' ? $status_id : null,
                    ':notes' => $notes !== '' ? $notes : null
                ]);

                $_SESSION['alert'] = [
                    'icon' => 'success',
                    'title' => 'สำเร็จ!',
                    'text' => 'แก้ไขข้อมูลโครงการเรียบร้อยแล้ว'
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
            'text' => 'กรุณากรอกข้อมูลให้ครบถ้วน'
        ];
    }
} else {

    $_SESSION['alert'] = [
        'icon' => 'error',
        'title' => 'ไม่พบข้อมูล!',
        'text' => 'ไม่ได้รับข้อมูลจากแบบฟอร์ม'
    ];
}

header("Location: /budgetmanagement/index.php?page=projects");
exit;
