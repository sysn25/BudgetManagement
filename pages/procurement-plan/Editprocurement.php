<?php

/**
 * ProcurementEdit.php
 *
 * ตัวแปรจาก layout.php
 *
 * @var PDO $conn
 */

// ========================================
// 01. รับค่า ID แผนจัดซื้อจัดจ้าง
// ========================================

$procurement_id = $_GET['id'] ?? '';


// ========================================
// 02. ดึงข้อมูลแผนจัดซื้อจัดจ้าง
// ========================================

$stmt = $conn->prepare("
    SELECT *
    FROM procurement_plans
    WHERE procurement_id = :procurement_id
");

$stmt->execute([
    ':procurement_id' => $procurement_id
]);

$procurement = $stmt->fetch(PDO::FETCH_ASSOC);


// ========================================
// 03. ตรวจสอบข้อมูลแผนจัดซื้อจัดจ้าง
// ========================================

if (!$procurement) {
    echo "<div class='alert-error'>ไม่พบข้อมูลแผนจัดซื้อจัดจ้าง</div>";
    return;
}


// ========================================
// 04. ดึงข้อมูลโครงการสำหรับ Dropdown
// ========================================

$stmt = $conn->prepare("
    SELECT project_id, project_name
    FROM projects
    ORDER BY project_name ASC
");

$stmt->execute();

$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!-- ========================================
     05. Page Header
======================================== -->

<section class="group-page">

    <div class="page-header">

        <div>
            <h2>แก้ไขข้อมูลแผนจัดซื้อจัดจ้าง</h2>
            <p>แก้ไขข้อมูลแผนการจัดซื้อจัดจ้างของโครงการ</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลโครงการ / แผนจัดซื้อจัดจ้าง / แก้ไข
        </div>

    </div>


    <!-- ========================================
         06. Procurement Form Card
    ======================================== -->

    <div class="card group-form-card">

        <div class="section-heading">

            <div>
                <h3>ข้อมูลแผนจัดซื้อจัดจ้าง</h3>
                <p>แก้ไขรายละเอียดแผนจัดซื้อจัดจ้างที่ต้องการ</p>
            </div>

        </div>


        <!-- ========================================
             07. Procurement Form
        ======================================== -->

        <form action="actions/procurement-plan/update.php" method="POST">

            <!-- รหัสแผนจัดซื้อจัดจ้าง -->
            <input
                type="hidden"
                name="procurement_id"
                value="<?= htmlspecialchars($procurement['procurement_id']) ?>">

            <div class="form-grid">

                <!-- โครงการ -->
                <div class="form-group">
                    <label>โครงการ</label>

                    <select name="project_id" required>
                        <option value="">-- เลือกโครงการ --</option>

                        <?php foreach ($projects as $project): ?>

                            <option
                                value="<?= htmlspecialchars($project['project_id']) ?>"
                                <?= $procurement['project_id'] == $project['project_id'] ? 'selected' : '' ?>>

                                <?= htmlspecialchars($project['project_id'] . ' - ' . $project['project_name']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>
                </div>


                <!-- ปีงบประมาณ -->
                <div class="form-group">
                    <label>ปีงบประมาณคณะกรรมการ</label>

                    <input
                        type="number"
                        name="fiscal_year_committee"
                        value="<?= htmlspecialchars($procurement['fiscal_year_committee'] ?? '') ?>">
                </div>


                <!-- หนังสือเห็นชอบในหลักการ -->
                <div class="form-group">
                    <label>หนังสือเห็นชอบในหลักการ</label>

                    <input
                        type="text"
                        name="approval_in_principle_letter"
                        maxlength="100"
                        value="<?= htmlspecialchars($procurement['approval_in_principle_letter'] ?? '') ?>">
                </div>


                <!-- ร่างหนังสือเห็นชอบและแต่งตั้งกรรมการ -->
                <div class="form-group">
                    <label>ร่างหนังสือเห็นชอบและแต่งตั้งกรรมการ</label>

                    <input
                        type="text"
                        name="draft_approval_and_committee_letter"
                        maxlength="100"
                        value="<?= htmlspecialchars($procurement['draft_approval_and_committee_letter'] ?? '') ?>">
                </div>


                <!-- ร่างหนังสือเห็นชอบ -->
                <div class="form-group">
                    <label>ร่างหนังสือเห็นชอบ</label>

                    <input
                        type="text"
                        name="draft_approval_letter"
                        maxlength="100"
                        value="<?= htmlspecialchars($procurement['draft_approval_letter'] ?? '') ?>">
                </div>


                <!-- หนังสืออนุมัติจัดซื้อจัดจ้าง -->
                <div class="form-group">
                    <label>หนังสืออนุมัติจัดซื้อจัดจ้าง</label>

                    <input
                        type="text"
                        name="procurement_approval_letter"
                        maxlength="100"
                        value="<?= htmlspecialchars($procurement['procurement_approval_letter'] ?? '') ?>">
                </div>


                <!-- วันที่เริ่มต้นร่างประกาศ -->
                <div class="form-group">
                    <label>วันที่เริ่มต้นร่างประกาศ</label>

                    <input
                        type="date"
                        name="draft_announcement_start_date"
                        value="<?= htmlspecialchars($procurement['draft_announcement_start_date'] ?? '') ?>">
                </div>


                <!-- วันที่สิ้นสุดร่างประกาศ -->
                <div class="form-group">
                    <label>วันที่สิ้นสุดร่างประกาศ</label>

                    <input
                        type="date"
                        name="draft_announcement_end_date"
                        value="<?= htmlspecialchars($procurement['draft_announcement_end_date'] ?? '') ?>">
                </div>


                <!-- ผู้แสดงความคิดเห็น -->
                <div class="form-group">
                    <label>ผู้แสดงความคิดเห็น</label>

                    <textarea name="commenter"><?= htmlspecialchars($procurement['commenter'] ?? '') ?></textarea>
                </div>


                <!-- รายงานผลการรับฟังความคิดเห็น -->
                <div class="form-group">
                    <label>รายงานผลการรับฟังความคิดเห็น</label>

                    <textarea name="feedback_report"><?= htmlspecialchars($procurement['feedback_report'] ?? '') ?></textarea>
                </div>


                <!-- วันที่เสนอ -->
                <div class="form-group">
                    <label>วันที่เสนอ</label>

                    <input
                        type="date"
                        name="submission_date"
                        value="<?= htmlspecialchars($procurement['submission_date'] ?? '') ?>">
                </div>


                <!-- วงเงินที่เสนอทำสัญญา -->
                <div class="form-group">
                    <label>วงเงินที่เสนอทำสัญญา</label>

                    <input
                        type="number"
                        name="proposed_contract_amount"
                        step="0.01"
                        min="0"
                        value="<?= htmlspecialchars($procurement['proposed_contract_amount'] ?? '') ?>">
                </div>


                <!-- ผู้ยื่นอุทธรณ์ -->
                <div class="form-group">
                    <label>ผู้ยื่นอุทธรณ์</label>

                    <textarea name="appellant"><?= htmlspecialchars($procurement['appellant'] ?? '') ?></textarea>
                </div>


                <!-- อ้างอิงคณะกรรมการร่าง TOR -->
                <div class="form-group">
                    <label>อ้างอิงคณะกรรมการร่าง TOR</label>

                    <input
                        type="text"
                        name="tor_drafting_committee_ref"
                        maxlength="255"
                        value="<?= htmlspecialchars($procurement['tor_drafting_committee_ref'] ?? '') ?>">
                </div>


                <!-- อ้างอิงคณะกรรมการพิจารณาผล -->
                <div class="form-group">
                    <label>อ้างอิงคณะกรรมการพิจารณาผล</label>

                    <input
                        type="text"
                        name="evaluation_committee_ref"
                        maxlength="255"
                        value="<?= htmlspecialchars($procurement['evaluation_committee_ref'] ?? '') ?>">
                </div>


                <!-- อ้างอิงคณะกรรมการตรวจรับ -->
                <div class="form-group">
                    <label>อ้างอิงคณะกรรมการตรวจรับ</label>

                    <input
                        type="text"
                        name="inspection_committee_ref"
                        maxlength="255"
                        value="<?= htmlspecialchars($procurement['inspection_committee_ref'] ?? '') ?>">
                </div>

            </div>


            <!-- ========================================
                 08. Form Actions
            ======================================== -->

            <div class="form-actions">

                <a href="index.php?page=procurement" class="btn btn-reset">
                    ยกเลิก
                </a>

                <button
                    type="submit"
                    name="update_procurement"
                    class="btn-save">
                    บันทึกการแก้ไข
                </button>

            </div>

        </form>

    </div>

</section>