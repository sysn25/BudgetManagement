<?php

/**
 * Residual Budget Insert
 *
 * ตัวแปรจาก layout.php
 *
 * @var PDO $conn
 */


// ========================================
// 01. ดึงข้อมูลโครงการพร้อมปีงบประมาณ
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


// ========================================
// 02. ดึงปีงบประมาณทั้งหมด
// ========================================

$stmt = $conn->prepare("
    SELECT DISTINCT fiscal_year
    FROM projects
    WHERE fiscal_year IS NOT NULL
    ORDER BY fiscal_year DESC
");

$stmt->execute();

$fiscalYears = $stmt->fetchAll(PDO::FETCH_COLUMN);

?>

<!-- ========================================
     03. ส่วนหลักของหน้าเพจ
======================================== -->

<section class="group-page">

    <!-- ========================================
         04. ส่วนหัวหน้าเพจ
    ======================================== -->

    <div class="page-header">

        <div>
            <h2>เพิ่มข้อมูลเงินเหลือจ่าย คืนคลัง</h2>
            <p>เพิ่มข้อมูลเงินเหลือจ่ายและงบประมาณที่ต้องการนำไปใช้</p>
        </div>

        <div class="page-breadcrumb">
            การบริหารงบประมาณ / เงินเหลือจ่าย คืนคลัง / เพิ่ม
        </div>

    </div>


    <!-- ========================================
         05. ส่วนฟอร์มข้อมูลเงินเหลือจ่าย
    ======================================== -->

    <div class="card group-form-card">

        <div class="section-heading">

            <div>
                <h3>ข้อมูลเงินเหลือจ่าย</h3>
                <p>กรอกรายละเอียดเงินเหลือจ่ายและโครงการต้นทาง</p>
            </div>

        </div>


        <!-- ========================================
             06. ฟอร์มเพิ่มข้อมูล
        ======================================== -->

        <form action="actions/residual-budget/insert.php" method="POST">

            <div class="form-grid">

                <!-- ปีงบประมาณที่เกิดเงินเหลือจ่าย -->
                <div class="form-group">

                    <label>ปีงบประมาณที่เกิดเงินเหลือจ่าย</label>

                    <input
                        type="number"
                        name="surplus_fiscal_year"
                        placeholder="เช่น 2569"
                        required>

                </div>


                <!-- ปีงบประมาณของโครงการ -->
                <div class="form-group">

                    <label>ปีงบประมาณของโครงการ</label>

                    <select
                        id="filter_fiscal_year"
                        required>

                        <option value="">-- เลือกปีงบประมาณ --</option>

                        <?php foreach ($fiscalYears as $year): ?>

                            <option value="<?= htmlspecialchars($year) ?>">
                                <?= htmlspecialchars($year) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- โครงการต้นทาง -->
                <div class="form-group">

                    <label>โครงการต้นทาง</label>

                    <select
                        name="project_id"
                        id="project_id"
                        required
                        disabled>

                        <option value="">-- เลือกปีงบประมาณก่อน --</option>

                        <?php foreach ($projects as $project): ?>

                            <option
                                value="<?= htmlspecialchars($project['project_id']) ?>"
                                data-year="<?= htmlspecialchars($project['fiscal_year'] ?? '') ?>">

                                <?= htmlspecialchars(
                                    $project['project_id'] . ' - ' . $project['project_name']
                                ) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- รายการหรือโครงการใหม่ที่ขอใช้เงินเหลือจ่าย -->
                <div class="form-group">

                    <label>รายการ / โครงการใหม่ที่ขอใช้เงินเหลือจ่าย</label>

                    <input
                        type="text"
                        name="requested_item"
                        maxlength="255"
                        placeholder="กรอกรายการหรือชื่อโครงการที่ขอใช้เงิน">

                </div>


                <!-- งบประมาณคงเหลือ -->
                <div class="form-group">

                    <label>งบประมาณคงเหลือ</label>

                    <input
                        type="number"
                        name="remaining_budget"
                        step="0.01"
                        min="0"
                        value="0.00"
                        placeholder="กรอกงบประมาณคงเหลือ"
                        required>

                </div>


                <!-- ผลการเบิกจ่ายจากงบคงเหลือ -->
                <div class="form-group">

                    <label>ผลการเบิกจ่ายจากงบคงเหลือ</label>

                    <input
                        type="number"
                        name="disbursement_from_balance"
                        step="0.01"
                        min="0"
                        value="0.00"
                        placeholder="กรอกผลการเบิกจ่าย"
                        required>

                </div>


                <!-- แหล่งงบประมาณต้นทาง -->
                <div class="form-group">

                    <label>แหล่งงบประมาณต้นทาง</label>

                    <input
                        type="text"
                        name="budget_source"
                        maxlength="255"
                        placeholder="กรอกแหล่งงบประมาณ">

                </div>


                <!-- เหตุผลความจำเป็น -->
                <div class="form-group">

                    <label>เหตุผลความจำเป็น</label>

                    <textarea
                        name="justification_reason"
                        placeholder="กรอกเหตุผลความจำเป็น"></textarea>

                </div>


                <!-- หมายเหตุ -->
                <div class="form-group">

                    <label>หมายเหตุ</label>

                    <textarea
                        name="notes"
                        placeholder="กรอกหมายเหตุเพิ่มเติม"></textarea>

                </div>

            </div>


            <!-- ========================================
                 07. ปุ่มจัดการฟอร์ม
            ======================================== -->

            <div class="form-actions">

                <a href="index.php?page=residual" class="btn btn-reset">
                    ยกเลิก
                </a>

                <button type="reset" class="btn-reset">
                    ล้างข้อมูล
                </button>

                <button
                    type="submit"
                    name="save_residualbudget"
                    class="btn-save">

                    + เพิ่มเงินเหลือจ่าย

                </button>

            </div>

        </form>

    </div>

</section>


<!-- ========================================
     08. Filter Projects by Fiscal Year
======================================== -->

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const yearSelect = document.getElementById('filter_fiscal_year');
        const projectSelect = document.getElementById('project_id');

        // เก็บตัวเลือกโครงการทั้งหมด
        const allProjectOptions = Array.from(projectSelect.options).slice(1);


        function filterProjects() {

            const selectedYear = yearSelect.value;

            // ล้างตัวเลือกโครงการเดิม
            projectSelect.innerHTML = '';

            // เพิ่มตัวเลือกเริ่มต้น
            const defaultOption = document.createElement('option');

            defaultOption.value = '';
            defaultOption.textContent = selectedYear ?
                '-- เลือกโครงการ --' :
                '-- เลือกปีงบประมาณก่อน --';

            projectSelect.appendChild(defaultOption);


            // กรองโครงการตามปีงบประมาณ
            const filteredProjects = allProjectOptions.filter(function(option) {

                return option.dataset.year === selectedYear;

            });


            // เพิ่มโครงการที่ตรงกับปีที่เลือก
            filteredProjects.forEach(function(option) {

                projectSelect.appendChild(option.cloneNode(true));

            });


            // เปิดหรือปิด Dropdown โครงการ
            projectSelect.disabled = selectedYear === '';


            // กรณีไม่มีโครงการในปีที่เลือก
            if (selectedYear !== '' && filteredProjects.length === 0) {

                defaultOption.textContent = '-- ไม่พบโครงการในปีงบประมาณนี้ --';

            }

        }


        // เมื่อเปลี่ยนปีงบประมาณ
        yearSelect.addEventListener('change', filterProjects);


        // ล้างข้อมูลเมื่อกดปุ่ม Reset
        const form = projectSelect.closest('form');

        form.addEventListener('reset', function() {

            setTimeout(function() {

                filterProjects();

            }, 0);

        });

    });
</script>