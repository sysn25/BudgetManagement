
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (isset($_POST['update_procurement'])) {

    $procurement_id = trim($_POST['procurement_id'] ?? '');
    $project_id = trim($_POST['project_id'] ?? '');
    $fiscal_year_committee = trim($_POST['fiscal_year_committee'] ?? '');
    $approval_in_principle_letter = trim($_POST['approval_in_principle_letter'] ?? '');
    $draft_approval_and_committee_letter = trim($_POST['draft_approval_and_committee_letter'] ?? '');
    $draft_approval_letter = trim($_POST['draft_approval_letter'] ?? '');
    $procurement_approval_letter = trim($_POST['procurement_approval_letter'] ?? '');
    $draft_announcement_start_date = trim($_POST['draft_announcement_start_date'] ?? '');
    $draft_announcement_end_date = trim($_POST['draft_announcement_end_date'] ?? '');
    $commenter = trim($_POST['commenter'] ?? '');
    $feedback_report = trim($_POST['feedback_report'] ?? '');
    $submission_date = trim($_POST['submission_date'] ?? '');
    $proposed_contract_amount = trim($_POST['proposed_contract_amount'] ?? '');
    $appellant = trim($_POST['appellant'] ?? '');
    $tor_drafting_committee_ref = trim($_POST['tor_drafting_committee_ref'] ?? '');
    $evaluation_committee_ref = trim($_POST['evaluation_committee_ref'] ?? '');
    $inspection_committee_ref = trim($_POST['inspection_committee_ref'] ?? '');

    if ($procurement_id !== '' && $project_id !== '') {

        try {

            // ตรวจสอบว่ามีข้อมูลนี้อยู่หรือไม่
            $check = $conn->prepare("
                SELECT procurement_id
                FROM procurement_plans
                WHERE procurement_id = :procurement_id
            ");

            $check->execute([
                ':procurement_id' => $procurement_id
            ]);

            if (!$check->fetch(PDO::FETCH_ASSOC)) {

                $_SESSION['alert'] = [
                    'icon' => 'error',
                    'title' => 'ไม่พบข้อมูล!',
                    'text' => 'ไม่พบแผนจัดซื้อจัดจ้างที่ต้องการแก้ไข'
                ];

            } else {

                // ตรวจสอบว่า project_id ซ้ำกับรายการอื่นหรือไม่
                $duplicate = $conn->prepare("
                    SELECT procurement_id
                    FROM procurement_plans
                    WHERE project_id = :project_id
                    AND procurement_id != :procurement_id
                ");

                $duplicate->execute([
                    ':project_id' => $project_id,
                    ':procurement_id' => $procurement_id
                ]);

                if ($duplicate->fetch(PDO::FETCH_ASSOC)) {

                    $_SESSION['alert'] = [
                        'icon' => 'warning',
                        'title' => 'มีข้อมูลแล้ว!',
                        'text' => 'โครงการนี้มีแผนจัดซื้อจัดจ้างอยู่แล้ว'
                    ];

                } else {

                    $stmt = $conn->prepare("
                        UPDATE procurement_plans SET
                            project_id = :project_id,
                            fiscal_year_committee = :fiscal_year_committee,
                            approval_in_principle_letter = :approval_in_principle_letter,
                            draft_approval_and_committee_letter = :draft_approval_and_committee_letter,
                            draft_approval_letter = :draft_approval_letter,
                            procurement_approval_letter = :procurement_approval_letter,
                            draft_announcement_start_date = :draft_announcement_start_date,
                            draft_announcement_end_date = :draft_announcement_end_date,
                            commenter = :commenter,
                            feedback_report = :feedback_report,
                            submission_date = :submission_date,
                            proposed_contract_amount = :proposed_contract_amount,
                            appellant = :appellant,
                            tor_drafting_committee_ref = :tor_drafting_committee_ref,
                            evaluation_committee_ref = :evaluation_committee_ref,
                            inspection_committee_ref = :inspection_committee_ref
                        WHERE procurement_id = :procurement_id
                    ");

                    $stmt->execute([
                        ':procurement_id' => $procurement_id,
                        ':project_id' => $project_id,
                        ':fiscal_year_committee' => $fiscal_year_committee !== '' ? $fiscal_year_committee : null,
                        ':approval_in_principle_letter' => $approval_in_principle_letter !== '' ? $approval_in_principle_letter : null,
                        ':draft_approval_and_committee_letter' => $draft_approval_and_committee_letter !== '' ? $draft_approval_and_committee_letter : null,
                        ':draft_approval_letter' => $draft_approval_letter !== '' ? $draft_approval_letter : null,
                        ':procurement_approval_letter' => $procurement_approval_letter !== '' ? $procurement_approval_letter : null,
                        ':draft_announcement_start_date' => $draft_announcement_start_date !== '' ? $draft_announcement_start_date : null,
                        ':draft_announcement_end_date' => $draft_announcement_end_date !== '' ? $draft_announcement_end_date : null,
                        ':commenter' => $commenter !== '' ? $commenter : null,
                        ':feedback_report' => $feedback_report !== '' ? $feedback_report : null,
                        ':submission_date' => $submission_date !== '' ? $submission_date : null,
                        ':proposed_contract_amount' => $proposed_contract_amount !== '' ? $proposed_contract_amount : null,
                        ':appellant' => $appellant !== '' ? $appellant : null,
                        ':tor_drafting_committee_ref' => $tor_drafting_committee_ref !== '' ? $tor_drafting_committee_ref : null,
                        ':evaluation_committee_ref' => $evaluation_committee_ref !== '' ? $evaluation_committee_ref : null,
                        ':inspection_committee_ref' => $inspection_committee_ref !== '' ? $inspection_committee_ref : null
                    ]);

                    $_SESSION['alert'] = [
                        'icon' => 'success',
                        'title' => 'สำเร็จ!',
                        'text' => 'แก้ไขข้อมูลแผนจัดซื้อจัดจ้างเรียบร้อยแล้ว'
                    ];
                }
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
            'text' => 'กรุณาเลือกโครงการ'
        ];
    }

    header("Location: /budgetmanagement/index.php?page=procurement");
    exit;
}
