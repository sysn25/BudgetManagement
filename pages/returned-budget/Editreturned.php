<?php

/**
 * Returned Budget Edit
 *
 * ตัวแปรจาก layout.php
 *
 * @var PDO $conn
 */

// ========================================
// 01. รับค่า ID การส่งคืนเงินคลัง
// ========================================

$return_id = $_GET['id'] ?? '';


// ========================================
// 02. ดึงข้อมูลส่งคืนเงินคลัง
// ========================================

$stmt = $conn->prepare("
    SELECT *
    FROM returned_budgets
    WHERE return_id = :return_id
");

$stmt->execute([
    ':return_id' => $return_id
]);

$returned = $stmt->fetch(PDO::FETCH_ASSOC);


// ========================================
// 03. ตรวจสอบข้อมูลส่งคืนเงินคลัง
// ========================================

if (!$returned) {

    echo "<div class='alert-error'>ไม่พบข้อมูลส่งคืนเงินคลัง</div>";

    return;
}


// ========================================
// 04. ดึงข้อมูลโครงการ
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


// ========================================
// 05. ดึงปีงบประมาณของโครงการเดิม
// ========================================

$selectedProjectYear = '';

foreach ($projects as $project) {

    if ($project['project_id'] === $returned['project_id']) {

        $selectedProjectYear = $project['fiscal_year'];

        break;
    }
}

?>

<!-- ========================================
     06. ส่วนหลักของหน้าเพจ
======================================== -->

<section class="group-page">


    <!-- ========================================
         07. ส่วนหัวหน้าเพจ
    ======================================== -->

    <div class="page-header">

        <div>
            <h2>แก้ไขข้อมูลส่งคืนเงินคลัง</h2>
            <p>แก้ไขรายละเอียดวงเงินคงเหลือและการส่งคืนเงินคลัง</p>
        </div>

        <div class="page-breadcrumb">
            การบริหารงบประมาณ / ส่งคืนเงินคลัง / แก้ไข
        </div>

    </div>


    <!-- ========================================
         08. ส่วนฟอร์มแก้ไขข้อมูล
    ======================================== -->

    <div class="card group-form-card">

        <div class="section-heading">

            <div>
                <h3>ข้อมูลส่งคืนเงินคลัง</h3>
                <p>แก้ไขข้อมูลส่งคืนเงินคลังที่ต้องการ</p>
            </div>

        </div>


        <!-- ========================================
             09. ฟอร์มแก้ไขข้อมูล
        ======================================== -->

        <form action="actions/returned-budget/update.php" method="POST">

            <!-- ID การส่งคืนเงินคลัง -->
            <input
                type="hidden"
                name="return_id"
                value="<?= htmlspecialchars($returned['return_id']) ?>">


            <div class="form-grid">


                <!-- ปีงบประมาณของโครงการ -->
                <div class="form-group">

                    <label>ปีงบประมาณของโครงการ</label>

                    <select id="filter_fiscal_year">

                        <option value="">-- เลือกปีงบประมาณ --</option>

                        <?php foreach ($fiscalYears as $year): ?>

                            <option
                                value="<?= htmlspecialchars($year) ?>"
                                <?= (string)$selectedProjectYear === (string)$year ? 'selected' : '' ?>>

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
                        value="<?= htmlspecialchars($returned['returned_fiscal_year']) ?>"
                        required>

                </div>


                <!-- โครงการ -->
                <div class="form-group">

                    <label>โครงการ</label>

                    <select name="project_id" id="project_id" required>

                        <option value="">-- เลือกโครงการ --</option>

                        <?php foreach ($projects as $project): ?>

                            <option
                                value="<?= htmlspecialchars($project['project_id']) ?>"
                                data-year="<?= htmlspecialchars($project['fiscal_year']) ?>"
                                <?= $returned['project_id'] === $project['project_id'] ? 'selected' : '' ?>>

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
                        value="<?= htmlspecialchars($returned['plan_project_item'] ?? '') ?>">

                </div>


                <!-- รหัสแผนงาน -->
                <div class="form-group">

                    <label>แผนงาน</label>

                    <input
                        type="text"
                        name="work_plan"
                        maxlength="50"
                        value="<?= htmlspecialchars($returned['work_plan'] ?? '') ?>">

                </div>


                <!-- ประเภทงบประมาณ -->
                <div class="form-group">

                    <label>ประเภทงบประมาณ</label>

                    <input
                        type="text"
                        name="budget_type"
                        maxlength="50"
                        value="<?= htmlspecialchars($returned['budget_type'] ?? '') ?>">

                </div>


                <!-- วงเงินคงเหลือส่งคืนคลัง -->
                <div class="form-group">

                    <label>วงเงินคงเหลือส่งคืนคลัง (บาท)</label>

                    <input
                        type="number"
                        name="remaining_amount"
                        step="0.01"
                        min="0"
                        value="<?= htmlspecialchars($returned['remaining_amount']) ?>"
                        required>

                </div>


                <!-- รายการนำเงินเหลือจ่ายไปใช้ก่อนคืน -->
                <div class="form-group">

                    <label>รายการนำเงินเหลือจ่ายไปใช้ก่อนคืน (ถ้ามี)</label>

                    <textarea
                        name="surplus_usage_item"><?= htmlspecialchars($returned['surplus_usage_item'] ?? '') ?></textarea>

                </div>


                <!-- วงเงินใช้จ่ายไปแล้ว -->
                <div class="form-group">

                    <label>วงเงินใช้จ่ายไปแล้ว (บาท)</label>

                    <input
                        type="number"
                        name="spent_amount_thb"
                        step="0.01"
                        min="0"
                        value="<?= htmlspecialchars($returned['spent_amount_thb']) ?>"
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
                        value="<?= htmlspecialchars($returned['balance_thb']) ?>"
                        required>

                </div>


            </div>


            <!-- ========================================
                 10. ปุ่มจัดการฟอร์ม
            ======================================== -->

            <div class="form-actions">

                <a href="index.php?page=returned" class="btn btn-reset">
                    ยกเลิก
                </a>

                <button
                    type="submit"
                    name="update_returned"
                    class="btn-save">
                    บันทึกการแก้ไข
                </button>

            </div>

        </form>

    </div>


    <!-- ========================================
         11. JavaScript กรองโครงการตามปีงบประมาณ
    ======================================== -->

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const yearSelect = document.getElementById('filter_fiscal_year');
            const projectSelect = document.getElementById('project_id');

            const projects = Array.from(projectSelect.options)
                .filter(option => option.value !== '');

            // เก็บรหัสโครงการเดิม
            const originalProjectId = projectSelect.value;

            // ฟังก์ชันกรองโครงการตามปี
            function filterProjects(selectedYear, selectedProjectId = '') {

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

                    const option = new Option(
                        project.textContent.trim(),
                        project.value
                    );

                    if (project.value === selectedProjectId) {
                        option.selected = true;
                    }

                    projectSelect.add(option);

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

            }

            // แสดงโครงการเดิมทันทีเมื่อเปิดหน้าแก้ไข
            filterProjects(
                yearSelect.value,
                originalProjectId
            );

            // เมื่อเปลี่ยนปีงบประมาณ
            yearSelect.addEventListener('change', function() {

                filterProjects(this.value);

            });

        });
    </script>

</section>