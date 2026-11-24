<?php

// ดึงข้อมูลโครงการ
$stmt = $conn->prepare("
    SELECT project_id, project_name
    FROM projects
    ORDER BY project_id ASC
");

$stmt->execute();
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);


// ดึงข้อมูลบุคลากร
$stmt = $conn->prepare("
    SELECT employees_id, first_name, last_name
    FROM employees
    ORDER BY employees_id ASC
");

$stmt->execute();
$employees = $stmt->fetchAll(PDO::FETCH_ASSOC);


// ดึงข้อมูลตำแหน่งกรรมการ
$stmt = $conn->prepare("
    SELECT committee_id, committee_name
    FROM committee_positions
    ORDER BY committee_id ASC
");

$stmt->execute();
$committeePositions = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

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

    <div class="card group-form-card">

        <div class="section-heading">
            <div>
                <h3>ข้อมูลคณะกรรมการโครงการ</h3>
                <p>เลือกโครงการและเพิ่มรายชื่อกรรมการได้หลายคน</p>
            </div>
        </div>

        <form action="actions/project-committee/insert.php" method="POST">

            <div class="form-grid">

                <!-- โครงการ -->
                <div class="form-group">
                    <label>โครงการ</label>

                    <select name="project_id" required>
                        <option value="">-- เลือกโครงการ --</option>

                        <?php foreach ($projects as $project): ?>
                            <option value="<?= htmlspecialchars($project['project_id']) ?>">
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


            <!-- รายชื่อกรรมการ -->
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


                <div id="committeeList">

                    <!-- รายชื่อกรรมการเริ่มต้น -->
                    <div class="committee-row form-grid"
                        style="padding: 15px; margin-bottom: 12px; border: 1px solid #ddd; border-radius: 8px;">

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


            <!-- ข้อมูลคำสั่งแต่งตั้ง -->
            <div class="form-grid" style="margin-top: 20px;">

                <div class="form-group">
                    <label>เลขที่คำสั่งแต่งตั้ง</label>

                    <input
                        type="text"
                        name="appointment_order_no"
                        maxlength="100"
                        placeholder="กรอกเลขที่คำสั่งแต่งตั้ง">
                </div>

                <div class="form-group">
                    <label>หมายเหตุ</label>

                    <textarea
                        name="notes"
                        rows="4"
                        maxlength="255"
                        placeholder="กรอกหมายเหตุเพิ่มเติม"></textarea>
                </div>

            </div>


            <div class="form-actions">
                <a href="index.php?page=committee" class="btn btn-reset">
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


<!-- แม่แบบแถวกรรมการสำหรับเพิ่มรายชื่อ -->
<template id="committeeTemplate">

    <div class="committee-row form-grid"
        style="padding: 15px; margin-bottom: 12px; border: 1px solid #ddd; border-radius: 8px;">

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


<script>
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


    // ควบคุมปุ่มลบ
    function updateRemoveButtons() {

        const committeeRows = document.querySelectorAll('.committee-row');

        committeeRows.forEach(function(row) {

            const removeButton = row.querySelector('.btn-delete');

            removeButton.disabled = committeeRows.length <= 1;

        });

    }
</script>