
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (isset($_POST['save_residualbudget'])) {

    $surplus_fiscal_year = trim($_POST['surplus_fiscal_year'] ?? '');
    $project_id = trim($_POST['project_id'] ?? '');
    $requested_item = trim($_POST['requested_item'] ?? '');
    $remaining_budget = trim($_POST['remaining_budget'] ?? '');
    $disbursement_from_balance = trim($_POST['disbursement_from_balance'] ?? '');
    $justification_reason = trim($_POST['justification_reason'] ?? '');
    $budget_source = trim($_POST['budget_source'] ?? '');
    $notes = trim($_POST['notes'] ?? '');

    if (
        $surplus_fiscal_year !== '' &&
        $project_id !== '' &&
        $remaining_budget !== '' &&
        $disbursement_from_balance !== ''
    ) {

        try {

            $stmt = $conn->prepare("
                INSERT INTO residual_budgets (
                    surplus_fiscal_year,
                    project_id,
                    requested_item,
                    remaining_budget,
                    disbursement_from_balance,
                    justification_reason,
                    budget_source,
                    notes
                ) VALUES (
                    :surplus_fiscal_year,
                    :project_id,
                    :requested_item,
                    :remaining_budget,
                    :disbursement_from_balance,
                    :justification_reason,
                    :budget_source,
                    :notes
                )
            ");

            $stmt->execute([
                ':surplus_fiscal_year' => $surplus_fiscal_year,
                ':project_id' => $project_id,
                ':requested_item' => $requested_item !== '' ? $requested_item : null,
                ':remaining_budget' => $remaining_budget,
                ':disbursement_from_balance' => $disbursement_from_balance,
                ':justification_reason' => $justification_reason !== '' ? $justification_reason : null,
                ':budget_source' => $budget_source !== '' ? $budget_source : null,
                ':notes' => $notes !== '' ? $notes : null
            ]);

            $_SESSION['alert'] = [
                'icon' => 'success',
                'title' => 'สำเร็จ!',
                'text' => 'เพิ่มข้อมูลเงินเหลือจ่ายเรียบร้อยแล้ว'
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

    header("Location: /budgetmanagement/index.php?page=residual");
    exit;
}
