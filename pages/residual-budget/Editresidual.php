<?php

/**
 * Residual Budget Edit
 *
 * ตัวแปรจาก layout.php
 *
 * @var PDO $conn
 */

// ========================================
// 01. รับค่า ID เงินเหลือจ่าย
// ========================================

$residual_id = $_GET['id'] ?? '';


// ========================================
// 02. ดึงข้อมูลเงินเหลือจ่าย
// ========================================

$stmt = $conn->prepare("
    SELECT *
    FROM residual_budgets
    WHERE residual_id = :residual_id
");

$stmt->execute([
    ':residual_id' => $residual_id
]);

$residual = $stmt->fetch(PDO::FETCH_ASSOC);


// ========================================
// 03. ตรวจสอบข้อมูลเงินเหลือจ่าย
// ========================================

if (!$residual) {

    echo "<div class='alert-error'>ไม่พบข้อมูลเงินเหลือจ่าย</div>";

    return;
}


// ========================================
// 04. ดึงข้อมูลโครงการและปีงบประมาณ
// ========================================

$stmt = $conn->prepare("
    SELECT
        project_id,
        project_name,
        fiscal_year
    FROM projects
    ORDER BY project_id ASC
");

$stmt->execute();

$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);


// ========================================
// 05. ดึงปีงบประมาณของโครงการทั้งหมด
// ========================================

$stmt = $conn->prepare("
    SELECT DISTINCT fiscal_year
    FROM projects
    WHERE fiscal_year IS NOT NULL
    ORDER BY fiscal_year DESC
");

$stmt->execute();

$fiscalYears = $stmt->fetchAll(PDO::FETCH_COLUMN);


// ========================================
// 06. หาปีงบประมาณของโครงการที่เลือกอยู่
// ========================================

$selectedProjectYear = '';

foreach ($projects as $project) {

    if ($project['project_id'] === $residual['project_id']) {

        $selectedProjectYear = $project['fiscal_year'];
        break;
    }
}

?>

<!-- ========================================
     07. ส่วนหลักของหน้าเพจ
======================================== -->

<section class="group-page">


    <!-- ========================================
         08. ส่วนหัวหน้าเพจ
    ======================================== -->

    <div class="page-header">

        <div>
            <h2>แก้ไขข้อมูลเงินเหลือจ่าย คืนคลัง</h2>
            <p>แก้ไขรายละเอียดเงินเหลือจ่ายและงบประมาณ</p>
        </div>

        <div class="page-breadcrumb">
            การบริหารงบประมาณ / เงินเหลือจ่าย คืนคลัง / แก้ไข
        </div>

    </div>


    <!-- ========================================
         09. ส่วนฟอร์มแก้ไขข้อมูล
    ======================================== -->

    <div class="card group-form-card">

        <div class="section-heading">

            <div>
                <h3>ข้อมูลเงินเหลือจ่าย</h3>
                <p>แก้ไขข้อมูลเงินเหลือจ่ายที่ต้องการ</p>
            </div>

        </div>


        <!-- ========================================
             10. ฟอร์มแก้ไขข้อมูล
        ======================================== -->

        <form action="actions/residual-budget/update.php" method="POST">

            <!-- ID เงินเหลือจ่าย -->
            <input
                type="hidden"
                name="residual_id"
                value="<?= htmlspecialchars($residual['residual_id']) ?>">


            <div class="form-grid">


                <!-- ปีงบประมาณที่เกิดเงินเหลือจ่าย -->
                <div class="form-group">

                    <label>ปีงบประมาณที่เกิดเงินเหลือจ่าย</label>

                    <input
                        type="number"
                        name="surplus_fiscal_year"
                        value="<?= htmlspecialchars($residual['surplus_fiscal_year']) ?>"
                        required>

                </div>


                <!-- ปีงบประมาณของโครงการต้นทาง -->
                <div class="form-group">

                    <label>ปีงบประมาณของโครงการต้นทาง</label>

                    <select id="filter_fiscal_year" required>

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


                <!-- โครงการต้นทาง -->
                <div class="form-group">

                    <label>โครงการต้นทาง</label>

                    <select
                        name="project_id"
                        id="project_id"
                        required>

                        <option value="">-- เลือกโครงการ --</option>

                        <?php foreach ($projects as $project): ?>

                            <option
                                value="<?= htmlspecialchars($project['project_id']) ?>"
                                data-year="<?= htmlspecialchars($project['fiscal_year'] ?? '') ?>"
                                <?= $residual['project_id'] === $project['project_id'] ? 'selected' : '' ?>>

                                <?= htmlspecialchars($project['project_name']) ?>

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
                        value="<?= htmlspecialchars($residual['requested_item'] ?? '') ?>">

                </div>


                <!-- งบประมาณคงเหลือ -->
                <div class="form-group">

                    <label>งบประมาณคงเหลือ</label>

                    <input
                        type="number"
                        name="remaining_budget"
                        step="0.01"
                        min="0"
                        value="<?= htmlspecialchars($residual['remaining_budget']) ?>"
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
                        value="<?= htmlspecialchars($residual['disbursement_from_balance']) ?>"
                        required>

                </div>


                <!-- แหล่งงบประมาณต้นทาง -->
                <div class="form-group">

                    <label>แหล่งงบประมาณต้นทาง</label>

                    <input
                        type="text"
                        name="budget_source"
                        maxlength="255"
                        value="<?= htmlspecialchars($residual['budget_source'] ?? '') ?>">

                </div>


                <!-- เหตุผลความจำเป็น -->
                <div class="form-group">

                    <label>เหตุผลความจำเป็น</label>

                    <textarea name="justification_reason"><?= htmlspecialchars($residual['justification_reason'] ?? '') ?></textarea>

                </div>


                <!-- หมายเหตุ -->
                <div class="form-group">

                    <label>หมายเหตุ</label>

                    <textarea name="notes"><?= htmlspecialchars($residual['notes'] ?? '') ?></textarea>

                </div>


            </div>


            <!-- ========================================
                 11. ปุ่มจัดการฟอร์ม
            ======================================== -->

            <div class="form-actions">

                <a href="index.php?page=residual" class="btn btn-reset">
                    ยกเลิก
                </a>

                <button
                    type="submit"
                    name="update_residualbudget"
                    class="btn-save">

                    บันทึกการแก้ไข

                </button>

            </div>

        </form>

    </div>

</section>


<!-- ========================================
     12. JavaScript กรองโครงการตามปีงบประมาณ
======================================== -->

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const yearSelect = document.getElementById('filter_fiscal_year');
        const projectSelect = document.getElementById('project_id');

        // เก็บรายการโครงการทั้งหมด
        const allProjectOptions = Array.from(projectSelect.options).slice(1);

        // เก็บรหัสโครงการเดิม
        const originalProjectId = projectSelect.value;


        // ========================================
        // กรองรายการโครงการตามปีงบประมาณ
        // ========================================

        function filterProjects(isInitial = false) {

            const selectedYear = yearSelect.value;

            // ล้างรายการเดิม
            projectSelect.innerHTML = '';

            // เพิ่มตัวเลือกเริ่มต้น
            const defaultOption = document.createElement('option');

            defaultOption.value = '';
            defaultOption.textContent = '-- เลือกโครงการ --';

            projectSelect.appendChild(defaultOption);


            // กรองโครงการตามปีงบประมาณ
            let matchedProjects = 0;

            allProjectOptions.forEach(function(option) {

                if (option.dataset.year === selectedYear && selectedYear !== '') {

                    const newOption = option.cloneNode(true);

                    // เลือกโครงการเดิมเมื่อเปิดหน้าแก้ไขครั้งแรก
                    if (isInitial && newOption.value === originalProjectId) {
                        newOption.selected = true;
                    }

                    projectSelect.appendChild(newOption);

                    matchedProjects++;

                }

            });


            // หากไม่มีโครงการในปีงบประมาณที่เลือก
            if (selectedYear !== '' && matchedProjects === 0) {

                const emptyOption = document.createElement('option');

                emptyOption.value = '';
                emptyOption.textContent = '-- ไม่พบโครงการในปีงบประมาณนี้ --';
                emptyOption.disabled = true;

                projectSelect.appendChild(emptyOption);

            }

        }


        // ========================================
        // เมื่อเปลี่ยนปีงบประมาณ
        // ========================================

        yearSelect.addEventListener('change', function() {

            // กรองโครงการใหม่และล้างโครงการที่เลือกไว้
            filterProjects(false);

        });


        // ========================================
        // เริ่มต้นเมื่อเปิดหน้าแก้ไข
        // ========================================

        filterProjects(true);

    });
</script>