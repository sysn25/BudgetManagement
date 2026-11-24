
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (isset($_POST['save_procurement'])) {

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

    if ($project_id !== '') {

        try {

            // ตรวจสอบว่ามีแผนจัดซื้อจัดจ้างของโครงการนี้แล้วหรือไม่
            $check = $conn->prepare("
                SELECT procurement_id
                FROM procurement_plans
                WHERE project_id = :project_id
            ");

            $check->execute([
                ':project_id' => $project_id
            ]);

            if ($check->fetch(PDO::FETCH_ASSOC)) {

                $_SESSION['alert'] = [
                    'icon' => 'warning',
                    'title' => 'มีข้อมูลแล้ว!',
                    'text' => 'โครงการนี้มีแผนจัดซื้อจัดจ้างอยู่แล้ว'
                ];

            } else {

                $stmt = $conn->prepare("
                    INSERT INTO procurement_plans (
                        project_id,
                        fiscal_year_committee,
                        approval_in_principle_letter,
                        draft_approval_and_committee_letter,
                        draft_approval_letter,
                        procurement_approval_letter,
                        draft_announcement_start_date,
                        draft_announcement_end_date,
                        commenter,
                        feedback_report,
                        submission_date,
                        proposed_contract_amount,
                        appellant,
                        tor_drafting_committee_ref,
                        evaluation_committee_ref,
                        inspection_committee_ref
                    ) VALUES (
                        :project_id,
                        :fiscal_year_committee,
                        :approval_in_principle_letter,
                        :draft_approval_and_committee_letter,
                        :draft_approval_letter,
                        :procurement_approval_letter,
                        :draft_announcement_start_date,
                        :draft_announcement_end_date,
                        :commenter,
                        :feedback_report,
                        :submission_date,
                        :proposed_contract_amount,
                        :appellant,
                        :tor_drafting_committee_ref,
                        :evaluation_committee_ref,
                        :inspection_committee_ref
                    )
                ");

                $stmt->execute([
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
                    'text' => 'เพิ่มข้อมูลแผนจัดซื้อจัดจ้างเรียบร้อยแล้ว'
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
            'text' => 'กรุณาเลือกโครงการ'
        ];
    }

    header("Location: /budgetmanagement/index.php?page=procurement");
    exit;
}
