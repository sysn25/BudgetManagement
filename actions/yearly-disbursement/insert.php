<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (isset($_POST['save_disbursement'])) {

    $contract_no = trim($_POST['contract_no'] ?? '');
    $project_id = trim($_POST['project_id'] ?? '');
    $payout_year = trim($_POST['payout_year'] ?? '');
    $annual_expense_round = trim($_POST['annual_expense_round'] ?? '');
    $period_no = trim($_POST['period_no'] ?? '');
    $month = trim($_POST['month'] ?? '');
    $year = trim($_POST['year'] ?? '');
    $quarter_id = trim($_POST['quarter_id'] ?? '');
    $plan_amount = trim($_POST['plan_amount'] ?? '');
    $actual_amount = trim($_POST['actual_amount'] ?? '');
    $yearly_budget = trim($_POST['yearly_budget'] ?? '');
    $contract_disbursement_date = trim($_POST['contract_disbursement_date'] ?? '');
    $payment_submission_date = trim($_POST['payment_submission_date'] ?? '');
    $is_on_schedule = trim($_POST['is_on_schedule'] ?? 'PENDING');
    $inspection_status = trim($_POST['inspection_status'] ?? '');
    $notes = trim($_POST['notes'] ?? '');

    if (
        $contract_no !== '' &&
        $project_id !== '' &&
        $payout_year !== '' &&
        $period_no !== ''
    ) {

        try {

            $stmt = $conn->prepare("
                INSERT INTO yearly_disbursements (
                    contract_no,
                    project_id,
                    payout_year,
                    annual_expense_round,
                    period_no,
                    month,
                    year,
                    quarter_id,
                    plan_amount,
                    actual_amount,
                    yearly_budget,
                    contract_disbursement_date,
                    payment_submission_date,
                    is_on_schedule,
                    inspection_status,
                    notes
                ) VALUES (
                    :contract_no,
                    :project_id,
                    :payout_year,
                    :annual_expense_round,
                    :period_no,
                    :month,
                    :year,
                    :quarter_id,
                    :plan_amount,
                    :actual_amount,
                    :yearly_budget,
                    :contract_disbursement_date,
                    :payment_submission_date,
                    :is_on_schedule,
                    :inspection_status,
                    :notes
                )
            ");

            $stmt->execute([
                ':contract_no' => $contract_no,
                ':project_id' => $project_id,
                ':payout_year' => $payout_year,
                ':annual_expense_round' => $annual_expense_round !== '' ? $annual_expense_round : null,
                ':period_no' => $period_no,
                ':month' => $month !== '' ? $month : null,
                ':year' => $year !== '' ? $year : null,
                ':quarter_id' => $quarter_id !== '' ? $quarter_id : null,
                ':plan_amount' => $plan_amount !== '' ? $plan_amount : 0,
                ':actual_amount' => $actual_amount !== '' ? $actual_amount : 0,
                ':yearly_budget' => $yearly_budget !== '' ? $yearly_budget : null,
                ':contract_disbursement_date' => $contract_disbursement_date !== '' ? $contract_disbursement_date : null,
                ':payment_submission_date' => $payment_submission_date !== '' ? $payment_submission_date : null,
                ':is_on_schedule' => $is_on_schedule,
                ':inspection_status' => $inspection_status !== '' ? $inspection_status : null,
                ':notes' => $notes !== '' ? $notes : null
            ]);

            $_SESSION['alert'] = [
                'icon' => 'success',
                'title' => 'สำเร็จ!',
                'text' => 'เพิ่มข้อมูลการเบิกจ่ายเรียบร้อยแล้ว'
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
            'text' => 'กรุณาเลือกสัญญา เลือกโครงการ และกรอกปีงบประมาณกับงวดที่'
        ];
    }

    header("Location: /budgetmanagement/index.php?page=yearly");
    exit;

    
}