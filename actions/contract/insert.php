<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (isset($_POST['save_contract'])) {

    $contract_no = trim($_POST['contract_no'] ?? '');
    $project_id = trim($_POST['project_id'] ?? '');
    $contract_round = trim($_POST['contract_round'] ?? '');
    $company_id = trim($_POST['company_id'] ?? '');
    $contract_amount = trim($_POST['contract_amount'] ?? '');
    $signed_date = trim($_POST['signed_date'] ?? '');
    $start_date = trim($_POST['start_date'] ?? '');
    $end_date = trim($_POST['end_date'] ?? '');
    $contract_duration = trim($_POST['contract_duration'] ?? '');
    $warranty_period = trim($_POST['warranty_period'] ?? '');
    $payment_phases = trim($_POST['payment_phases'] ?? '');
    $remaining_budget = trim($_POST['remaining_budget'] ?? '');
    $notes = trim($_POST['notes'] ?? '');

    if (
        $contract_no !== '' &&
        $project_id !== '' &&
        $company_id !== '' &&
        $contract_amount !== ''
    ) {

        try {

            // ตรวจสอบว่าเลขที่สัญญาซ้ำหรือไม่
            $check = $conn->prepare("
                SELECT contract_no
                FROM contracts
                WHERE contract_no = :contract_no
            ");

            $check->execute([
                ':contract_no' => $contract_no
            ]);

            if ($check->fetch(PDO::FETCH_ASSOC)) {

                $_SESSION['alert'] = [
                    'icon' => 'warning',
                    'title' => 'มีข้อมูลแล้ว!',
                    'text' => 'เลขที่สัญญานี้มีอยู่ในระบบแล้ว'
                ];

            } else {

                $stmt = $conn->prepare("
                    INSERT INTO contracts (
                        contract_no,
                        project_id,
                        contract_round,
                        company_id,
                        contract_amount,
                        signed_date,
                        start_date,
                        end_date,
                        contract_duration,
                        warranty_period,
                        payment_phases,
                        remaining_budget,
                        notes
                    ) VALUES (
                        :contract_no,
                        :project_id,
                        :contract_round,
                        :company_id,
                        :contract_amount,
                        :signed_date,
                        :start_date,
                        :end_date,
                        :contract_duration,
                        :warranty_period,
                        :payment_phases,
                        :remaining_budget,
                        :notes
                    )
                ");

                $stmt->execute([
                    ':contract_no' => $contract_no,
                    ':project_id' => $project_id,
                    ':contract_round' => $contract_round !== '' ? $contract_round : 1,
                    ':company_id' => $company_id,
                    ':contract_amount' => $contract_amount,
                    ':signed_date' => $signed_date !== '' ? $signed_date : null,
                    ':start_date' => $start_date !== '' ? $start_date : null,
                    ':end_date' => $end_date !== '' ? $end_date : null,
                    ':contract_duration' => $contract_duration !== '' ? $contract_duration : null,
                    ':warranty_period' => $warranty_period !== '' ? $warranty_period : null,
                    ':payment_phases' => $payment_phases !== '' ? $payment_phases : 1,
                    ':remaining_budget' => $remaining_budget !== '' ? $remaining_budget : null,
                    ':notes' => $notes !== '' ? $notes : null
                ]);

                $_SESSION['alert'] = [
                    'icon' => 'success',
                    'title' => 'สำเร็จ!',
                    'text' => 'เพิ่มข้อมูลสัญญาเรียบร้อยแล้ว'
                ];
            }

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
            'text' => 'กรุณากรอกเลขที่สัญญา เลือกโครงการ เลือกบริษัท และกรอกวงเงินตามสัญญา'
        ];
    }

    header("Location: /budgetmanagement/index.php?page=contract");
    exit;
}

