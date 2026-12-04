
<?php

/**
 * Returned Budget Insert
 *
 * ตัวแปรจาก layout.php
 *
 * @var PDO $conn
 */

// ========================================
// 01. ดึงข้อมูลโครงการ
// ========================================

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
     02. ส่วนหลักของหน้าเพจ
======================================== -->

<section class="group-page">


    <!-- ========================================
         03. ส่วนหัวหน้าเพจ
    ======================================== -->

    <div class="page-header">

        <div>
            <h2>เพิ่มข้อมูลส่งคืนเงินคลัง</h2>
            <p>เพิ่มข้อมูลวงเงินคงเหลือและการส่งคืนเงินคลัง</p>
        </div>

        <div class="page-breadcrumb">
            การบริหารงบประมาณ / ส่งคืนเงินคลัง / เพิ่ม
        </div>

    </div>


    <!-- ========================================
         04. ส่วนฟอร์มข้อมูลส่งคืนเงินคลัง
    ======================================== -->

    <div class="card group-form-card">

        <div class="section-heading">

            <div>
                <h3>ข้อมูลส่งคืนเงินคลัง</h3>
                <p>กรอกรายละเอียดโครงการและวงเงินที่ส่งคืนคลัง</p>
            </div>

        </div>


        <!-- ========================================
             05. ฟอร์มเพิ่มข้อมูล
        ======================================== -->

        <form action="actions/returned-budget/insert.php" method="POST">

            <div class="form-grid">


                <!-- ปีงบประมาณของโครงการ -->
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


                <!-- ปีงบประมาณที่ส่งคืนคลัง -->
                <div class="form-group">

                    <label>ปีงบประมาณที่ส่งคืนคลัง</label>

                    <input
                        type="number"
                        name="returned_fiscal_year"
                        placeholder="เช่น 2569"
                        required>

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

                                <?= htmlspecialchars($project['project_name']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- แผนงาน / โครงการ / รายการ -->
                <div class="form-group">

                    <label>แผนงาน / โครงการ / รายการ</label>

                    <input
                        type="text"
                        name="plan_project_item"
                        maxlength="255"
                        placeholder="กรอกแผนงานหรือรายการ">

                </div>


                <!-- รหัสแผนงาน -->
                <div class="form-group">

                    <label>แผนงาน</label>

                    <input
                        type="text"
                        name="work_plan"
                        maxlength="50"
                        placeholder="กรอกรหัสแผนงาน">

                </div>


                <!-- ประเภทงบประมาณ -->
                <div class="form-group">

                    <label>ประเภทงบประมาณ</label>

                    <input
                        type="text"
                        name="budget_type"
                        maxlength="50"
                        placeholder="กรอกประเภทงบประมาณ">

                </div>


                <!-- วงเงินคงเหลือส่งคืนคลัง -->
                <div class="form-group">

                    <label>วงเงินคงเหลือส่งคืนคลัง (บาท)</label>

                    <input
                        type="number"
                        name="remaining_amount"
                        step="0.01"
                        min="0"
                        value="0.00"
                        placeholder="กรอกวงเงินคงเหลือ"
                        required>

                </div>


                <!-- รายการนำเงินเหลือจ่ายไปใช้ก่อนคืน -->
                <div class="form-group">

                    <label>รายการนำเงินเหลือจ่ายไปใช้ก่อนคืน (ถ้ามี)</label>

                    <textarea
                        name="surplus_usage_item"
                        placeholder="กรอกรายการนำเงินเหลือจ่ายไปใช้ก่อนคืน"></textarea>

                </div>


                <!-- วงเงินใช้จ่ายไปแล้ว -->
                <div class="form-group">

                    <label>วงเงินใช้จ่ายไปแล้ว (บาท)</label>

                    <input
                        type="number"
                        name="spent_amount_thb"
                        step="0.01"
                        min="0"
                        value="0.00"
                        placeholder="กรอกวงเงินใช้จ่ายไปแล้ว"
                        required>

                </div>


                <!-- ยอดคงเหลือสุทธิส่งคืนคลัง -->
                <div class="form-group">

                    <label>ยอดคงเหลือสุทธิส่งคืนคลัง (บาท)</label>

                    <input
                        type="number"
                        name="balance_thb"
                        step="0.01"
                        min="0"
                        value="0.00"
                        placeholder="กรอกยอดคงเหลือสุทธิ"
                        required>

                </div>


            </div>


            <!-- ========================================
                 06. ปุ่มจัดการฟอร์ม
            ======================================== -->

            <div class="form-actions">

                <a href="index.php?page=returned" class="btn btn-reset">
                    ยกเลิก
                </a>

                <button type="reset" class="btn-reset">
                    ล้างข้อมูล
                </button>

                <button
                    type="submit"
                    name="save_returned"
                    class="btn-save">
                    + เพิ่มข้อมูลส่งคืนเงินคลัง
                </button>

            </div>

        </form>

    </div>


    <!-- ========================================
         07. JavaScript กรองโครงการตามปีงบประมาณ
    ======================================== -->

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
                        new Option(
                            project.textContent.trim(),
                            project.value
                        )
                    );

                });

                // กรณีไม่มีโครงการในปีที่เลือก
                if (filteredProjects.length === 0) {

                    projectSelect.innerHTML = '';

                    projectSelect.add(
                        new Option(
                            '-- ไม่พบโครงการในปีงบประมาณนี้ --',
                            ''
                        )
                    );

                    projectSelect.disabled = true;

                }

            });

        });
    </script>

</section>
