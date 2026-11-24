
<?php

// ดึงข้อมูลโครงการ
$stmt = $conn->prepare("
    SELECT project_id, project_name
    FROM projects
    ORDER BY project_id ASC
");

$stmt->execute();
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<section class="group-page">

    <div class="page-header">
        <div>
            <h2>เพิ่มข้อมูลแผนจัดซื้อจัดจ้าง</h2>
            <p>เพิ่มข้อมูลแผนการจัดซื้อจัดจ้างของโครงการ</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลโครงการ / แผนจัดซื้อจัดจ้าง / เพิ่ม
        </div>
    </div>

    <div class="card group-form-card">

        <div class="section-heading">
            <div>
                <h3>ข้อมูลแผนจัดซื้อจัดจ้าง</h3>
                <p>กรอกข้อมูลแผนจัดซื้อจัดจ้างที่ต้องการเพิ่ม</p>
            </div>
        </div>

        <form action="actions/procurement-plan/insert.php" method="POST">

            <div class="form-grid">

                <div class="form-group">
                    <label>โครงการ</label>
                    <select name="project_id" required>

                        <option value="">-- เลือกโครงการ --</option>

                        <?php foreach ($projects as $project): ?>
                            <option value="<?= htmlspecialchars($project['project_id']) ?>">
                                <?= htmlspecialchars($project['project_id'] . ' - ' . $project['project_name']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label>ปีงบประมาณที่แต่งตั้งกรรมการ</label>
                    <input
                        type="number"
                        name="fiscal_year_committee"
                        placeholder="กรอกปีงบประมาณ">
                </div>

                <div class="form-group">
                    <label>หนังสืออนุมัติหลักการ</label>
                    <input
                        type="text"
                        name="approval_in_principle_letter"
                        maxlength="100"
                        placeholder="กรอกเลขที่หนังสือ">
                </div>

                <div class="form-group">
                    <label>ร่างหนังสืออนุมัติและแต่งตั้งกรรมการ</label>
                    <input
                        type="text"
                        name="draft_approval_and_committee_letter"
                        maxlength="100"
                        placeholder="กรอกเลขที่หนังสือ">
                </div>

                <div class="form-group">
                    <label>ร่างหนังสืออนุมัติ</label>
                    <input
                        type="text"
                        name="draft_approval_letter"
                        maxlength="100"
                        placeholder="กรอกเลขที่หนังสือ">
                </div>

                <div class="form-group">
                    <label>หนังสืออนุมัติจัดซื้อจัดจ้าง</label>
                    <input
                        type="text"
                        name="procurement_approval_letter"
                        maxlength="100"
                        placeholder="กรอกเลขที่หนังสือ">
                </div>

                <div class="form-group">
                    <label>วันที่เริ่มประกาศร่าง</label>
                    <input
                        type="date"
                        name="draft_announcement_start_date">
                </div>

                <div class="form-group">
                    <label>วันที่สิ้นสุดประกาศร่าง</label>
                    <input
                        type="date"
                        name="draft_announcement_end_date">
                </div>

                <div class="form-group">
                    <label>วันที่ส่งเรื่อง</label>
                    <input
                        type="date"
                        name="submission_date">
                </div>

                <div class="form-group">
                    <label>จำนวนเงินที่เสนอทำสัญญา (บาท)</label>
                    <input
                        type="number"
                        name="proposed_contract_amount"
                        step="0.01"
                        min="0"
                        placeholder="กรอกจำนวนเงิน">
                </div>

                <div class="form-group">
                    <label>ผู้แสดงความคิดเห็น</label>
                    <textarea
                        name="commenter"
                        rows="4"
                        placeholder="กรอกผู้แสดงความคิดเห็น"></textarea>
                </div>

                <div class="form-group">
                    <label>รายงานผลการรับฟังความคิดเห็น</label>
                    <textarea
                        name="feedback_report"
                        rows="4"
                        placeholder="กรอกรายงานผลการรับฟังความคิดเห็น"></textarea>
                </div>

                <div class="form-group">
                    <label>ผู้ร้องเรียน / อุทธรณ์</label>
                    <textarea
                        name="appellant"
                        rows="4"
                        placeholder="กรอกข้อมูลผู้ร้องเรียนหรืออุทธรณ์"></textarea>
                </div>

                <div class="form-group">
                    <label>อ้างอิงคณะกรรมการจัดทำ TOR</label>
                    <input
                        type="text"
                        name="tor_drafting_committee_ref"
                        maxlength="255"
                        placeholder="กรอกข้อมูลอ้างอิง">
                </div>

                <div class="form-group">
                    <label>อ้างอิงคณะกรรมการพิจารณาผล</label>
                    <input
                        type="text"
                        name="evaluation_committee_ref"
                        maxlength="255"
                        placeholder="กรอกข้อมูลอ้างอิง">
                </div>

                <div class="form-group">
                    <label>อ้างอิงคณะกรรมการตรวจรับ</label>
                    <input
                        type="text"
                        name="inspection_committee_ref"
                        maxlength="255"
                        placeholder="กรอกข้อมูลอ้างอิง">
                </div>

            </div>

            <div class="form-actions">

                <a href="index.php?page=procurement" class="btn btn-reset">
                    ยกเลิก
                </a>

                <button type="reset" class="btn-reset">
                    ล้างข้อมูล
                </button>

                <button type="submit" name="save_procurement" class="btn-save">
                    + เพิ่มแผนจัดซื้อจัดจ้าง
                </button>

            </div>

        </form>

    </div>

</section>
