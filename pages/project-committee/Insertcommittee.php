
<?php

// ========================================
// 01. ดึงข้อมูลปีงบประมาณ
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
// 02. ดึงข้อมูลโครงการ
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
// 03. ดึงข้อมูลบุคลากร
// ========================================

$stmt = $conn->prepare("
    SELECT
        employees_id,
        first_name,
        last_name
    FROM employees
    ORDER BY employees_id ASC
");

$stmt->execute();

$employees = $stmt->fetchAll(PDO::FETCH_ASSOC);


// ========================================
// 04. ดึงข้อมูลตำแหน่งกรรมการ
// ========================================

$stmt = $conn->prepare("
    SELECT
        committee_id,
        committee_name
    FROM committee_positions
    ORDER BY committee_id ASC
");

$stmt->execute();

$committeePositions = $stmt->fetchAll(PDO::FETCH_ASSOC);


// ========================================
// 05. กำหนดปีงบประมาณเริ่มต้น
// ========================================

$selectedFiscalYear = $fiscalYears[0] ?? '';

?>


<!-- ========================================
     06. Page Header
======================================== -->

<section class="group-page">

    <div class="page-header">

        <div>
            <h2>เพิ่มข้อมูลคณะกรรมการโครงการ</h2>
            <p>เพิ่มข้อมูลบุคลากรและตำแหน่งในคณะกรรมการโครงการ</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลโครงการ / คณะกรรมการ / เพิ่ม
        </div>

    </div>


    <!-- ========================================
         07. Committee Form Card
    ======================================== -->

    <div class="card group-form-card">

        <div class="section-heading">

            <div>
                <h3>ข้อมูลคณะกรรมการโครงการ</h3>
                <p>เลือกปีงบประมาณและโครงการเพื่อเพิ่มรายชื่อกรรมการ</p>
            </div>

        </div>


        <!-- ========================================
             08. Committee Form
        ======================================== -->

        <form action="actions/project-committee/insert.php" method="POST">

            <div class="form-grid">

                <!-- ปีงบประมาณ -->
                <div class="form-group">

                    <label>ปีงบประมาณ</label>

                    <select id="fiscalYearFilter" required>

                        <option value="">-- เลือกปีงบประมาณ --</option>

                        <?php foreach ($fiscalYears as $year): ?>

                            <option
                                value="<?= htmlspecialchars((string)$year) ?>"
                                <?= (string)$selectedFiscalYear === (string)$year ? 'selected' : '' ?>>

                                <?= htmlspecialchars((string)$year) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- โครงการ -->
                <div class="form-group">

                    <label>ชื่อโครงการ</label>

                    <select name="project_id" id="projectFilter" required>

                        <option value="">-- เลือกโครงการ --</option>

                        <?php foreach ($projects as $project): ?>

                            <option
                                value="<?= htmlspecialchars($project['project_id']) ?>"
                                data-fiscal-year="<?= htmlspecialchars((string)$project['fiscal_year']) ?>">

                                <?= htmlspecialchars(
                                    $project['project_id'] . ' - ' . $project['project_name']
                                ) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- ประเภทคณะกรรมการ -->
                <div class="form-group">

                    <label>ประเภทคณะกรรมการ</label>

                    <select name="committee_type" required>

                        <option value="">-- เลือกประเภทคณะกรรมการ --</option>
                        <option value="TOR">คณะกรรมการร่าง TOR</option>
                        <option value="EVALUATION">คณะกรรมการพิจารณาผล</option>
                        <option value="INSPECTION">คณะกรรมการตรวจรับ</option>

                    </select>

                </div>

            </div>


            <!-- ========================================
                 09. Committee Members
            ======================================== -->

            <div style="margin-top: 25px;">

                <div style="
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    margin-bottom: 15px;
                    gap: 10px;
                    flex-wrap: wrap;
                ">

                    <div>
                        <h3 style="margin: 0;">รายชื่อกรรมการ</h3>

                        <p style="margin: 5px 0 0;">
                            เพิ่มบุคลากรและกำหนดตำแหน่งกรรมการแต่ละคน
                        </p>
                    </div>

                    <button
                        type="button"
                        class="btn-save"
                        onclick="addCommitteeRow()">

                        + เพิ่มรายชื่อ

                    </button>

                </div>


                <!-- รายการกรรมการ -->
                <div id="committeeList">

                    <div
                        class="committee-row form-grid"
                        style="padding: 15px; margin-bottom: 12px; border: 1px solid #ddd; border-radius: 8px;">

                        <!-- บุคลากร -->
                        <div class="form-group">

                            <label>บุคลากร</label>

                            <select name="employee_id[]" required>

                                <option value="">-- เลือกบุคลากร --</option>

                                <?php foreach ($employees as $employee): ?>

                                    <option value="<?= htmlspecialchars($employee['employees_id']) ?>">

                                        <?= htmlspecialchars(
                                            $employee['employees_id'] . ' - ' .
                                            $employee['first_name'] . ' ' .
                                            $employee['last_name']
                                        ) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>


                        <!-- ตำแหน่งกรรมการ -->
                        <div class="form-group">

                            <label>ตำแหน่งกรรมการ</label>

                            <select name="committee_id[]" required>

                                <option value="">-- เลือกตำแหน่งกรรมการ --</option>

                                <?php foreach ($committeePositions as $position): ?>

                                    <option value="<?= htmlspecialchars($position['committee_id']) ?>">

                                        <?= htmlspecialchars($position['committee_name']) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>


                        <!-- ปุ่มลบ -->
                        <div class="form-group" style="display: flex; align-items: end;">

                            <button
                                type="button"
                                class="btn-delete"
                                onclick="removeCommitteeRow(this)"
                                disabled>

                                ลบรายชื่อ

                            </button>

                        </div>

                    </div>

                </div>

            </div>


            <!-- ========================================
                 10. Appointment Information
            ======================================== -->

            <div class="form-grid" style="margin-top: 20px;">

                <!-- เลขที่คำสั่งแต่งตั้ง -->
                <div class="form-group">

                    <label>เลขที่คำสั่งแต่งตั้ง</label>

                    <input
                        type="text"
                        name="appointment_order_no"
                        maxlength="100"
                        placeholder="กรอกเลขที่คำสั่งแต่งตั้ง">

                </div>


                <!-- หมายเหตุ -->
                <div class="form-group">

                    <label>หมายเหตุ</label>

                    <textarea
                        name="notes"
                        rows="4"
                        maxlength="255"
                        placeholder="กรอกหมายเหตุเพิ่มเติม"></textarea>

                </div>

            </div>


            <!-- ========================================
                 11. Form Actions
            ======================================== -->

            <div class="form-actions">

                <a href="index.php?page=projectcommittee" class="btn btn-reset">
                    ยกเลิก
                </a>

                <button type="reset" class="btn-reset">
                    ล้างข้อมูล
                </button>

                <button type="submit" name="save_committee" class="btn-save">
                    + บันทึกคณะกรรมการ
                </button>

            </div>

        </form>

    </div>

</section>


<!-- ========================================
     12. Committee Row Template
======================================== -->

<template id="committeeTemplate">

    <div
        class="committee-row form-grid"
        style="padding: 15px; margin-bottom: 12px; border: 1px solid #ddd; border-radius: 8px;">

        <!-- บุคลากร -->
        <div class="form-group">

            <label>บุคลากร</label>

            <select name="employee_id[]" required>

                <option value="">-- เลือกบุคลากร --</option>

                <?php foreach ($employees as $employee): ?>

                    <option value="<?= htmlspecialchars($employee['employees_id']) ?>">

                        <?= htmlspecialchars(
                            $employee['employees_id'] . ' - ' .
                            $employee['first_name'] . ' ' .
                            $employee['last_name']
                        ) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>


        <!-- ตำแหน่งกรรมการ -->
        <div class="form-group">

            <label>ตำแหน่งกรรมการ</label>

            <select name="committee_id[]" required>

                <option value="">-- เลือกตำแหน่งกรรมการ --</option>

                <?php foreach ($committeePositions as $position): ?>

                    <option value="<?= htmlspecialchars($position['committee_id']) ?>">

                        <?= htmlspecialchars($position['committee_name']) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>


        <!-- ปุ่มลบ -->
        <div class="form-group" style="display: flex; align-items: end;">

            <button
                type="button"
                class="btn-delete"
                onclick="removeCommitteeRow(this)">

                ลบรายชื่อ

            </button>

        </div>

    </div>

</template>


<!-- ========================================
     13. JavaScript: Filter Project
======================================== -->

<script>

// กรองโครงการตามปีงบประมาณ
const fiscalYearFilter = document.getElementById('fiscalYearFilter');
const projectFilter = document.getElementById('projectFilter');

const allProjectOptions = Array.from(
    projectFilter.querySelectorAll('option[data-fiscal-year]')
);

function filterProjectsByYear() {

    const selectedYear = fiscalYearFilter.value;

    // ล้างรายการโครงการเดิม
    projectFilter.innerHTML = '';

    // เพิ่มตัวเลือกเริ่มต้น
    const defaultOption = document.createElement('option');

    defaultOption.value = '';
    defaultOption.textContent = selectedYear
        ? '-- เลือกโครงการ --'
        : '-- กรุณาเลือกปีงบประมาณก่อน --';

    projectFilter.appendChild(defaultOption);

    // แสดงเฉพาะโครงการของปีที่เลือก
    allProjectOptions.forEach(function(option) {

        if (option.dataset.fiscalYear === selectedYear) {

            projectFilter.appendChild(option.cloneNode(true));

        }

    });

    // ยังไม่สามารถเลือกโครงการได้จนกว่าจะเลือกปี
    projectFilter.disabled = selectedYear === '';

    projectFilter.value = '';

}


// เมื่อเปลี่ยนปีงบประมาณ
fiscalYearFilter.addEventListener('change', filterProjectsByYear);


// กรองโครงการครั้งแรกเมื่อเปิดหน้า
filterProjectsByYear();


// ========================================
// 14. JavaScript: Committee Management
// ========================================

// เพิ่มแถวกรรมการ
function addCommitteeRow() {

    const template = document.getElementById('committeeTemplate');
    const committeeList = document.getElementById('committeeList');

    const newRow = template.content.cloneNode(true);

    committeeList.appendChild(newRow);

    updateRemoveButtons();

}


// ลบแถวกรรมการ
function removeCommitteeRow(button) {

    const committeeRows = document.querySelectorAll('.committee-row');

    if (committeeRows.length <= 1) {
        return;
    }

    button.closest('.committee-row').remove();

    updateRemoveButtons();

}


// ควบคุมสถานะปุ่มลบ
function updateRemoveButtons() {

    const committeeRows = document.querySelectorAll('.committee-row');

    committeeRows.forEach(function(row) {

        const removeButton = row.querySelector('.btn-delete');

        removeButton.disabled = committeeRows.length <= 1;

    });

}

</script>
