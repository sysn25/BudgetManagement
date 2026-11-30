<?php

// ========================================
// 01. ดึงข้อมูลโครงการ
// ========================================

$stmt = $conn->prepare("
    SELECT
        project_id,
        project_name
    FROM projects
    ORDER BY project_id ASC
");

$stmt->execute();

$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $conn->prepare("
    SELECT
        project_id,
        project_name,
        fiscal_year
    FROM projects
    ORDER BY fiscal_year DESC, project_id ASC
");

$stmt->execute();

$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);


// ดึงปีงบประมาณที่มีโครงการ
$yearStmt = $conn->prepare("
    SELECT DISTINCT fiscal_year
    FROM projects
    WHERE fiscal_year IS NOT NULL
    ORDER BY fiscal_year DESC
");

$yearStmt->execute();

$fiscalYears = $yearStmt->fetchAll(PDO::FETCH_COLUMN);

?>



<!-- ========================================
     02. Page Header
======================================== -->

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


    <!-- ========================================
         03. Procurement Form Card
    ======================================== -->

    <div class="card group-form-card">

        <div class="section-heading">

            <div>
                <h3>ข้อมูลแผนจัดซื้อจัดจ้าง</h3>
                <p>กรอกข้อมูลแผนจัดซื้อจัดจ้างที่ต้องการเพิ่ม</p>
            </div>

        </div>


        <!-- ========================================
             04. Procurement Form
        ======================================== -->

        <form action="actions/procurement-plan/insert.php" method="POST">

            <div class="form-grid">

                <!-- ปีงบประมาณโครงการ -->
                <div class="form-group">

                    <label>ปีงบประมาณของโครงการ</label>

                    <select id="filter_fiscal_year">

                        <option value="">-- เลือกปีงบประมาณ --</option>

                        <?php foreach ($fiscalYears as $year): ?>

                            <option value="<?= htmlspecialchars($year) ?>">
                                <?= htmlspecialchars($year) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- โครงการ -->
                <div class="form-group">

                    <label>โครงการ</label>

                    <select name="project_id" id="project_id" required disabled>

                        <option value="">-- เลือกปีงบประมาณก่อน --</option>

                        <?php foreach ($projects as $project): ?>

                            <option
                                value="<?= htmlspecialchars($project['project_id']) ?>"
                                data-year="<?= htmlspecialchars($project['fiscal_year']) ?>">
                                <?= htmlspecialchars(
                                    $project['project_id'] . ' - ' . $project['project_name']
                                ) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <!-- ปีงบประมาณ -->
                <div class="form-group">

                    <label>ปีงบประมาณที่แต่งตั้งกรรมการ</label>

                    <input
                        type="number"
                        name="fiscal_year_committee"
                        placeholder="กรอกปีงบประมาณ">

                </div>


                <!-- หนังสืออนุมัติหลักการ -->
                <div class="form-group">

                    <label>หนังสืออนุมัติหลักการ</label>

                    <input
                        type="text"
                        name="approval_in_principle_letter"
                        maxlength="100"
                        placeholder="กรอกเลขที่หนังสือ">

                </div>


                <!-- ร่างหนังสืออนุมัติและแต่งตั้งกรรมการ -->
                <div class="form-group">

                    <label>ร่างหนังสืออนุมัติและแต่งตั้งกรรมการ</label>

                    <input
                        type="text"
                        name="draft_approval_and_committee_letter"
                        maxlength="100"
                        placeholder="กรอกเลขที่หนังสือ">

                </div>


                <!-- ร่างหนังสืออนุมัติ -->
                <div class="form-group">

                    <label>ร่างหนังสืออนุมัติ</label>

                    <input
                        type="text"
                        name="draft_approval_letter"
                        maxlength="100"
                        placeholder="กรอกเลขที่หนังสือ">

                </div>


                <!-- หนังสืออนุมัติจัดซื้อจัดจ้าง -->
                <div class="form-group">

                    <label>หนังสืออนุมัติจัดซื้อจัดจ้าง</label>

                    <input
                        type="text"
                        name="procurement_approval_letter"
                        maxlength="100"
                        placeholder="กรอกเลขที่หนังสือ">

                </div>


                <!-- วันที่เริ่มประกาศร่าง -->
                <div class="form-group">

                    <label>วันที่เริ่มประกาศร่าง</label>

                    <input
                        type="date"
                        name="draft_announcement_start_date">

                </div>


                <!-- วันที่สิ้นสุดประกาศร่าง -->
                <div class="form-group">

                    <label>วันที่สิ้นสุดประกาศร่าง</label>

                    <input
                        type="date"
                        name="draft_announcement_end_date">

                </div>


                <!-- วันที่ส่งเรื่อง -->
                <div class="form-group">

                    <label>วันที่ส่งเรื่อง</label>

                    <input
                        type="date"
                        name="submission_date">

                </div>


                <!-- จำนวนเงินที่เสนอทำสัญญา -->
                <div class="form-group">

                    <label>จำนวนเงินที่เสนอทำสัญญา (บาท)</label>

                    <input
                        type="number"
                        name="proposed_contract_amount"
                        step="0.01"
                        min="0"
                        placeholder="กรอกจำนวนเงิน">

                </div>


                <!-- ผู้แสดงความคิดเห็น -->
                <div class="form-group">

                    <label>ผู้แสดงความคิดเห็น</label>

                    <textarea
                        name="commenter"
                        rows="4"
                        placeholder="กรอกผู้แสดงความคิดเห็น"></textarea>

                </div>


                <!-- รายงานผลการรับฟังความคิดเห็น -->
                <div class="form-group">

                    <label>รายงานผลการรับฟังความคิดเห็น</label>

                    <textarea
                        name="feedback_report"
                        rows="4"
                        placeholder="กรอกรายงานผลการรับฟังความคิดเห็น"></textarea>

                </div>


                <!-- ผู้ร้องเรียน / อุทธรณ์ -->
                <div class="form-group">

                    <label>ผู้ร้องเรียน / อุทธรณ์</label>

                    <textarea
                        name="appellant"
                        rows="4"
                        placeholder="กรอกข้อมูลผู้ร้องเรียนหรืออุทธรณ์"></textarea>

                </div>


                <!-- อ้างอิงคณะกรรมการจัดทำ TOR -->
                <div class="form-group">

                    <label>อ้างอิงคณะกรรมการจัดทำ TOR</label>

                    <input
                        type="text"
                        name="tor_drafting_committee_ref"
                        maxlength="255"
                        placeholder="กรอกข้อมูลอ้างอิง">

                </div>


                <!-- อ้างอิงคณะกรรมการพิจารณาผล -->
                <div class="form-group">

                    <label>อ้างอิงคณะกรรมการพิจารณาผล</label>

                    <input
                        type="text"
                        name="evaluation_committee_ref"
                        maxlength="255"
                        placeholder="กรอกข้อมูลอ้างอิง">

                </div>


                <!-- อ้างอิงคณะกรรมการตรวจรับ -->
                <div class="form-group">

                    <label>อ้างอิงคณะกรรมการตรวจรับ</label>

                    <input
                        type="text"
                        name="inspection_committee_ref"
                        maxlength="255"
                        placeholder="กรอกข้อมูลอ้างอิง">

                </div>

            </div>


            <!-- ========================================
                 05. Form Actions
            ======================================== -->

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

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const yearSelect = document.getElementById('filter_fiscal_year');
            const projectSelect = document.getElementById('project_id');

            const projects = Array.from(projectSelect.options)
                .filter(option => option.value !== '');

            yearSelect.addEventListener('change', function() {

                const selectedYear = this.value;

                // ล้างรายการโครงการเดิม
                projectSelect.innerHTML = '';

                // ยังไม่ได้เลือกปี
                if (!selectedYear) {

                    projectSelect.disabled = true;

                    projectSelect.add(
                        new Option('-- เลือกปีงบประมาณก่อน --', '')
                    );

                    return;
                }

                // กรองโครงการตามปีงบประมาณ
                const filteredProjects = projects.filter(function(project) {
                    return project.dataset.year === selectedYear;
                });

                projectSelect.disabled = false;

                projectSelect.add(
                    new Option('-- เลือกโครงการ --', '')
                );

                filteredProjects.forEach(function(project) {
                    projectSelect.add(
                        new Option(project.textContent.trim(), project.value)
                    );
                });

                // กรณีไม่มีโครงการในปีที่เลือก
                if (filteredProjects.length === 0) {

                    projectSelect.innerHTML = '';

                    projectSelect.add(
                        new Option('-- ไม่พบโครงการในปีงบประมาณนี้ --', '')
                    );

                    projectSelect.disabled = true;
                }

            });

        });
    </script>

</section>