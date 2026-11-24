
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (isset($_POST['update_residualbudget'])) {

    $residual_id = trim($_POST['residual_id'] ?? '');
    $surplus_fiscal_year = trim($_POST['surplus_fiscal_year'] ?? '');
    $project_id = trim($_POST['project_id'] ?? '');
    $requested_item = trim($_POST['requested_item'] ?? '');
    $remaining_budget = trim($_POST['remaining_budget'] ?? '');
    $disbursement_from_balance = trim($_POST['disbursement_from_balance'] ?? '');
    $justification_reason = trim($_POST['justification_reason'] ?? '');
    $budget_source = trim($_POST['budget_source'] ?? '');
    $notes = trim($_POST['notes'] ?? '');

    if (
        $residual_id !== '' &&
        $surplus_fiscal_year !== '' &&
        $project_id !== '' &&
        $remaining_budget !== '' &&
        $disbursement_from_balance !== ''
    ) {

        try {

            // ตรวจสอบว่ามีข้อมูลเงินเหลือจ่ายนี้อยู่หรือไม่
            $check = $conn->prepare("
                SELECT residual_id
                FROM residual_budgets
                WHERE residual_id = :residual_id
            ");

            $check->execute([
                ':residual_id' => $residual_id
            ]);

            if (!$check->fetch(PDO::FETCH_ASSOC)) {

                $_SESSION['alert'] = [
                    'icon' => 'error',
                    'title' => 'ไม่พบข้อมูล!',
                    'text' => 'ไม่พบข้อมูลเงินเหลือจ่ายที่ต้องการแก้ไข'
                ];

            } else {

                // อัปเดตข้อมูลเงินเหลือจ่าย
                $stmt = $conn->prepare("
                    UPDATE residual_budgets
                    SET
                        surplus_fiscal_year = :surplus_fiscal_year,
                        project_id = :project_id,
                        requested_item = :requested_item,
                        remaining_budget = :remaining_budget,
                        disbursement_from_balance = :disbursement_from_balance,
                        justification_reason = :justification_reason,
                        budget_source = :budget_source,
                        notes = :notes
                    WHERE residual_id = :residual_id
                ");

                $stmt->execute([
                    ':residual_id' => $residual_id,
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
                    'text' => 'แก้ไขข้อมูลเงินเหลือจ่ายเรียบร้อยแล้ว'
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

    header("Location: /budgetmanagement/index.php?page=residual");
    exit;
}
