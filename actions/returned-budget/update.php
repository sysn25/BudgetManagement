<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (isset($_POST['update_returned'])) {

    $return_id = trim($_POST['return_id'] ?? '');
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
        $return_id !== '' &&
        $returned_fiscal_year !== '' &&
        $project_id !== '' &&
        $remaining_amount !== '' &&
        $spent_amount_thb !== '' &&
        $balance_thb !== ''
    ) {

        try {

            // ตรวจสอบว่ามีข้อมูลส่งคืนเงินคลังนี้อยู่หรือไม่
            $check = $conn->prepare("
                SELECT return_id
                FROM returned_budgets
                WHERE return_id = :return_id
            ");

            $check->execute([
                ':return_id' => $return_id
            ]);

            if (!$check->fetch(PDO::FETCH_ASSOC)) {

                $_SESSION['alert'] = [
                    'icon' => 'error',
                    'title' => 'ไม่พบข้อมูล!',
                    'text' => 'ไม่พบข้อมูลส่งคืนเงินคลังที่ต้องการแก้ไข'
                ];

            } else {

                // อัปเดตข้อมูลส่งคืนเงินคลัง
                $stmt = $conn->prepare("
                    UPDATE returned_budgets
                    SET
                        returned_fiscal_year = :returned_fiscal_year,
                        project_id = :project_id,
                        plan_project_item = :plan_project_item,
                        work_plan = :work_plan,
                        budget_type = :budget_type,
                        remaining_amount = :remaining_amount,
                        surplus_usage_item = :surplus_usage_item,
                        spent_amount_thb = :spent_amount_thb,
                        balance_thb = :balance_thb
                    WHERE return_id = :return_id
                ");

                $stmt->execute([
                    ':return_id' => $return_id,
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
                    'text' => 'แก้ไขข้อมูลส่งคืนเงินคลังเรียบร้อยแล้ว'
                ];
            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $_SESSION['alert'] = [
                'icon' => 'error',
                'title' => 'ไม่สำเร็จ!',
                'text' => 'ไม่สามารถแก้ไขข้อมูลได้'
            ];
        }

    } else {

        $_SESSION['alert'] = [
            'icon' => 'warning',
            'title' => 'กรุณาตรวจสอบ!',
            'text' => 'กรุณากรอกข้อมูลปีงบประมาณ โครงการ และจำนวนเงินให้ครบถ้วน'
        ];
    }

    header("Location: /budgetmanagement/index.php?page=returned");
    exit;
}
