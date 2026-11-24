
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (isset($_POST['save_project'])) {

    $project_id = trim($_POST['project_id'] ?? '');
    $project_name = trim($_POST['project_name'] ?? '');
    $project_group_id = trim($_POST['project_group_id'] ?? '');
    $plan_id = trim($_POST['plan_id'] ?? '');
    $resp_group_id = trim($_POST['resp_group_id'] ?? '');
    $budget_request = trim($_POST['budget_request'] ?? '');
    $status_id = trim($_POST['status_id'] ?? '');
    $notes = trim($_POST['notes'] ?? '');

    // ตรวจสอบข้อมูลที่จำเป็น
    if (
        $project_id !== '' &&
        $project_name !== '' &&
        $budget_request !== ''
    ) {

        try {
            $stmt = $conn->prepare("
                INSERT INTO projects
                (
                    project_id,
                    project_name,
                    fiscal_year,
                    project_group_id,
                    plan_id,
                    resp_group_id,
                    budget_request,
                    status_id,
                    notes
                )
                VALUES
                (
                    :project_id,
                    :project_name,
                    :fiscal_year,
                    :project_group_id,
                    :plan_id,
                    :resp_group_id,
                    :budget_request,
                    :status_id,
                    :notes
                )
            ");

            $stmt->execute([
                ':project_id' => $project_id,
                ':project_name' => $project_name,
                ':fiscal_year' => date('Y') + 543,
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
                'text' => 'เพิ่มข้อมูลโครงการเรียบร้อยแล้ว'
            ];

        } catch (PDOException $e) {

            $_SESSION['alert'] = [
                'icon' => 'error',
                'title' => 'ไม่สำเร็จ!',
                'text' => 'ไม่สามารถเพิ่มข้อมูลได้ กรุณาตรวจสอบรหัสโครงการ'
            ];
        }

    } else {

        $_SESSION['alert'] = [
            'icon' => 'warning',
            'title' => 'กรุณาตรวจสอบ!',
            'text' => 'กรุณากรอกข้อมูลที่จำเป็นให้ครบถ้วน'
        ];
    }

    header("Location: /budgetmanagement/index.php?page=projects");
    exit;
}
