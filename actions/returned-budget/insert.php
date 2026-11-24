<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (isset($_POST['save_returned'])) {

    $returned_fiscal_year = trim($_POST['returned_fiscal_year'] ?? '');
    $project_id = trim($_POST['project_id'] ?? '');
    $plan_project_item = trim($_POST['plan_project_item'] ?? '');
    $work_plan = trim($_POST['work_plan'] ?? '');
    $budget_type = trim($_POST['budget_type'] ?? '');
    $remaining_amount = trim($_POST['remaining_amount'] ?? '');
    $surplus_usage_item = trim($_POST['surplus_usage_item'] ?? '');
    $spent_amount_thb = trim($_POST['spent_amount_thb'] ?? '');
    $balance_thb = trim($_POST['balance_thb'] ?? '');

    if (
        $returned_fiscal_year !== '' &&
        $project_id !== '' &&
        $remaining_amount !== '' &&
        $spent_amount_thb !== '' &&
        $balance_thb !== ''
    ) {

        try {

            $stmt = $conn->prepare("
                INSERT INTO returned_budgets (
                    returned_fiscal_year,
                    project_id,
                    plan_project_item,
                    work_plan,
                    budget_type,
                    remaining_amount,
                    surplus_usage_item,
                    spent_amount_thb,
                    balance_thb
                ) VALUES (
                    :returned_fiscal_year,
                    :project_id,
                    :plan_project_item,
                    :work_plan,
                    :budget_type,
                    :remaining_amount,
                    :surplus_usage_item,
                    :spent_amount_thb,
                    :balance_thb
                )
            ");

            $stmt->execute([
                ':returned_fiscal_year' => $returned_fiscal_year,
                ':project_id' => $project_id,
                ':plan_project_item' => $plan_project_item !== '' ? $plan_project_item : null,
                ':work_plan' => $work_plan !== '' ? $work_plan : null,
                ':budget_type' => $budget_type !== '' ? $budget_type : null,
                ':remaining_amount' => $remaining_amount,
                ':surplus_usage_item' => $surplus_usage_item !== '' ? $surplus_usage_item : null,
                ':spent_amount_thb' => $spent_amount_thb,
                ':balance_thb' => $balance_thb
            ]);

            $_SESSION['alert'] = [
                'icon' => 'success',
                'title' => 'สำเร็จ!',
                'text' => 'เพิ่มข้อมูลส่งคืนเงินคลังเรียบร้อยแล้ว'
            ];

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $_SESSION['alert'] = [
                'icon' => 'error',
                'title' => 'ไม่สำเร็จ!',
                'text' => 'ไม่สามารถเพิ่มข้อมูลได้ กรุณาตรวจสอบข้อมูลอีกครั้ง'
            ];
        }

    } else {

        $_SESSION['alert'] = [
            'icon' => 'warning',
            'title' => 'กรุณาตรวจสอบ!',
            'text' => 'กรุณากรอกปีงบประมาณ เลือกโครงการ และกรอกจำนวนเงินให้ครบถ้วน'
        ];
    }

    header("Location: /budgetmanagement/index.php?page=returned");
    exit;
}
