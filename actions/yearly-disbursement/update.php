
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (isset($_POST['update_disbursement'])) {

    $disbursement_id = trim($_POST['disbursement_id'] ?? '');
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
        $disbursement_id !== '' &&
        $contract_no !== '' &&
        $project_id !== '' &&
        $payout_year !== '' &&
        $period_no !== ''
    ) {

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

            if (!$check->fetch(PDO::FETCH_ASSOC)) {

                $_SESSION['alert'] = [
                    'icon' => 'error',
                    'title' => 'ไม่พบข้อมูล!',
                    'text' => 'ไม่พบข้อมูลการเบิกจ่ายที่ต้องการแก้ไข'
                ];

            } else {

                $stmt = $conn->prepare("
                    UPDATE yearly_disbursements SET
                        contract_no = :contract_no,
                        project_id = :project_id,
                        payout_year = :payout_year,
                        annual_expense_round = :annual_expense_round,
                        period_no = :period_no,
                        month = :month,
                        year = :year,
                        quarter_id = :quarter_id,
                        plan_amount = :plan_amount,
                        actual_amount = :actual_amount,
                        yearly_budget = :yearly_budget,
                        contract_disbursement_date = :contract_disbursement_date,
                        payment_submission_date = :payment_submission_date,
                        is_on_schedule = :is_on_schedule,
                        inspection_status = :inspection_status,
                        notes = :notes
                    WHERE disbursement_id = :disbursement_id
                ");

                $stmt->execute([
                    ':disbursement_id' => $disbursement_id,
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
                    'text' => 'แก้ไขข้อมูลการเบิกจ่ายเรียบร้อยแล้ว'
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
            'text' => 'กรุณากรอกข้อมูลสัญญา โครงการ ปีงบประมาณ และงวดที่ให้ครบถ้วน'
        ];
    }

    header("Location: /budgetmanagement/index.php?page=yearly");
    exit;
}
