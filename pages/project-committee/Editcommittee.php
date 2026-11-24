<?php

// ========================================
// 01. รับค่าจาก URL
// ========================================

$project_id = $_GET['project_id'] ?? '';
$committee_type = $_GET['committee_type'] ?? '';


// ========================================
// 02. ตรวจสอบข้อมูลที่ส่งมา
// ========================================

if ($project_id === '' || $committee_type === '') {
    echo "<div class='alert-error'>ไม่พบข้อมูลโครงการหรือประเภทคณะกรรมการ</div>";
    return;
}


// ========================================
// 03. ดึงข้อมูลกรรมการตามโครงการและประเภท
// ========================================

$stmt = $conn->prepare("
    SELECT *
    FROM project_committees
    WHERE project_id = :project_id
        AND committee_type = :committee_type
    ORDER BY id ASC
");

$stmt->execute([
    ':project_id' => $project_id,
    ':committee_type' => $committee_type
]);

$committees = $stmt->fetchAll(PDO::FETCH_ASSOC);


// ========================================
// 04. ตรวจสอบข้อมูลกรรมการ
// ========================================

if (!$committees) {
    echo "<div class='alert-error'>ไม่พบข้อมูลคณะกรรมการ</div>";
    return;
}


// ========================================
// 05. ดึงข้อมูลโครงการ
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


// ========================================
// 06. ดึงข้อมูลบุคลากร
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
// 07. ดึงข้อมูลตำแหน่งกรรมการ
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
// 08. กำหนดข้อมูลหลักของกลุ่มกรรมการ
// ========================================

$committee = $committees[0];

?>


<!-- ========================================
     09. Page Header
======================================== -->

<section class="group-page">

    <div class="page-header">

        <div>
            <h2>แก้ไขข้อมูลคณะกรรมการ</h2>
            <p>แก้ไขรายชื่อและตำแหน่งกรรมการของโครงการ</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลโครงการ / คณะกรรมการ / แก้ไข
        </div>

    </div>


    <!-- ========================================
         10. Committee Form Card
    ======================================== -->

    <div class="card group-form-card">

        <div class="section-heading">

            <div>
                <h3>ข้อมูลคณะกรรมการโครงการ</h3>
                <p>แก้ไขข้อมูลกรรมการทั้งหมดในโครงการและประเภทที่เลือก</p>
            </div>

        </div>


        <!-- ========================================
             11. Committee Form
        ======================================== -->

        <form action="actions/project-committee/update.php" method="POST">

            <!-- เก็บข้อมูลกลุ่มเดิมไว้ใช้ค้นหารายการ -->
            <input
                type="hidden"
                name="old_project_id"
                value="<?= htmlspecialchars($project_id) ?>">

            <input
                type="hidden"
                name="old_committee_type"
                value="<?= htmlspecialchars($committee_type) ?>">


            <!-- ========================================
                 12. Project Information
            ======================================== -->

            <div class="form-grid">

                <!-- โครงการ -->
                <div class="form-group">

                    <label>โครงการ</label>

                    <select name="project_id" required>

                        <option value="">-- เลือกโครงการ --</option>

                        <?php foreach ($projects as $project): ?>

                            <option
                                value="<?= htmlspecialchars($project['project_id']) ?>"
                                <?= $project_id == $project['project_id'] ? 'selected' : '' ?>>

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

                        <option
                            value="TOR"
                            <?= $committee_type === 'TOR' ? 'selected' : '' ?>>
                            คณะกรรมการร่าง TOR
                        </option>

                        <option
                            value="EVALUATION"
                            <?= $committee_type === 'EVALUATION' ? 'selected' : '' ?>>
                            คณะกรรมการพิจารณาผล
                        </option>

                        <option
                            value="INSPECTION"
                            <?= $committee_type === 'INSPECTION' ? 'selected' : '' ?>>
                            คณะกรรมการตรวจรับ
                        </option>

                    </select>

                </div>

            </div>


            <!-- ========================================
                 13. Committee Members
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
                            เพิ่ม ลบ หรือแก้ไขรายชื่อกรรมการได้
                        </p>
                    </div>

                    <button
                        type="button"
                        class="btn-save"
                        onclick="addCommitteeRow()">
                        + เพิ่มรายชื่อ
                    </button>

                </div>


                <!-- รายการกรรมการเดิม -->
                <div id="committeeList">

                    <?php foreach ($committees as $item): ?>

                        <div
                            class="committee-row form-grid"
                            style="padding: 15px; margin-bottom: 12px; border: 1px solid #ddd; border-radius: 8px;">

                            <!-- เก็บ ID ของกรรมการเดิม -->
                            <input
                                type="hidden"
                                name="row_id[]"
                                value="<?= htmlspecialchars($item['id']) ?>">


                            <!-- บุคลากร -->
                            <div class="form-group">

                                <label>บุคลากร</label>

                                <select name="employee_id[]" required>

                                    <option value="">-- เลือกบุคลากร --</option>

                                    <?php foreach ($employees as $employee): ?>

                                        <option
                                            value="<?= htmlspecialchars($employee['employees_id']) ?>"
                                            <?= $item['employee_id'] == $employee['employees_id'] ? 'selected' : '' ?>>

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

                                        <option
                                            value="<?= htmlspecialchars($position['committee_id']) ?>"
                                            <?= $item['committee_id'] == $position['committee_id'] ? 'selected' : '' ?>>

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

                    <?php endforeach; ?>

                </div>

            </div>


            <!-- ========================================
                 14. Appointment Information
            ======================================== -->

            <div class="form-grid" style="margin-top: 20px;">

                <!-- เลขที่คำสั่งแต่งตั้ง -->
                <div class="form-group">

                    <label>เลขที่คำสั่งแต่งตั้ง</label>

                    <input
                        type="text"
                        name="appointment_order_no"
                        maxlength="100"
                        value="<?= htmlspecialchars($committee['appointment_order_no'] ?? '') ?>"
                        placeholder="กรอกเลขที่คำสั่งแต่งตั้ง">

                </div>


                <!-- หมายเหตุ -->
                <div class="form-group">

                    <label>หมายเหตุ</label>

                    <textarea
                        name="notes"
                        rows="4"
                        maxlength="255"
                        placeholder="กรอกหมายเหตุเพิ่มเติม"><?= htmlspecialchars($committee['notes'] ?? '') ?></textarea>

                </div>

            </div>


            <!-- ========================================
                 15. Form Actions
            ======================================== -->

            <div class="form-actions">

                <a href="index.php?page=projectcommittee" class="btn btn-reset">
                    ยกเลิก
                </a>

                <button
                    type="submit"
                    name="update_committee"
                    class="btn-save">
                    บันทึกการแก้ไข
                </button>

            </div>

        </form>

    </div>

</section>


<!-- ========================================
     16. Committee Row Template
======================================== -->

<template id="committeeTemplate">

    <div
        class="committee-row form-grid"
        style="padding: 15px; margin-bottom: 12px; border: 1px solid #ddd; border-radius: 8px;">

        <!-- แถวใหม่ไม่มี ID เดิม -->
        <input type="hidden" name="row_id[]" value="">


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
     17. JavaScript: Committee Management
======================================== -->

<script>

// เพิ่มแถวกรรมการ
function addCommitteeRow() {

    const template = document.getElementById('committeeTemplate');
    const committeeList = document.getElementById('committeeList');

    const newRow = template.content.cloneNode(true);

    committeeList.appendChild(newRow);
}


// ลบแถวกรรมการ
function removeCommitteeRow(button) {

    const committeeRows = document.querySelectorAll('.committee-row');

    // ต้องเหลือกรรมการอย่างน้อย 1 คน
    if (committeeRows.length <= 1) {
        alert('ต้องมีรายชื่อกรรมการอย่างน้อย 1 คน');
        return;
    }

    button.closest('.committee-row').remove();
}

</script>
