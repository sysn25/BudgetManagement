<?php

/* ========================================
   01. รับรหัสพนักงานจาก URL
======================================== */

$employees_id = $_GET['id'] ?? '';


/* ========================================
   02. ดึงข้อมูลพนักงาน
======================================== */

$stmt = $conn->prepare("
    SELECT
        employees_id,
        first_name,
        last_name,
        resp_group_id
    FROM employees
    WHERE employees_id = :employees_id
");

$stmt->execute([
    ':employees_id' => $employees_id
]);

$employee = $stmt->fetch(PDO::FETCH_ASSOC);


/* ========================================
   03. ดึงข้อมูลกลุ่มรับผิดชอบ
======================================== */

$stmt = $conn->prepare("
    SELECT
        resp_group_id,
        resp_group_name
    FROM resp_groups
    ORDER BY resp_group_id ASC
");

$stmt->execute();

$respGroups = $stmt->fetchAll(PDO::FETCH_ASSOC);


/* ========================================
   04. ตรวจสอบข้อมูลพนักงาน
======================================== */

if (!$employee) {
    echo "<div class='alert-error'>ไม่พบข้อมูลพนักงาน</div>";
    return;
}

?>


<!-- ========================================
     05. Employee Edit Page
======================================== -->

<section class="group-page">

    <!-- Page Header -->
    <div class="page-header">

        <div>
            <h2>แก้ไขข้อมูลพนักงาน</h2>
            <p>แก้ไขข้อมูลพื้นฐานของพนักงาน</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลพื้นฐาน / พนักงาน / แก้ไข
        </div>

    </div>


    <!-- ========================================
         06. Form Card
    ======================================== -->

    <div class="card group-form-card">

        <!-- Section Heading -->
        <div class="section-heading">

            <div>
                <h3>ข้อมูลพนักงาน</h3>
                <p>แก้ไขข้อมูลพนักงานที่ต้องการ</p>
            </div>

        </div>


        <!-- ========================================
             07. Employee Edit Form
        ======================================== -->

        <form action="actions/employee/update.php" method="POST">

            <div class="form-grid">

                <!-- รหัสพนักงาน -->
                <div class="form-group">
                    <label>รหัสพนักงาน</label>

                    <input
                        type="text"
                        value="<?= htmlspecialchars($employee['employees_id']) ?>"
                        readonly>

                    <input
                        type="hidden"
                        name="employees_id"
                        value="<?= htmlspecialchars($employee['employees_id']) ?>">
                </div>


                <!-- ชื่อ -->
                <div class="form-group">
                    <label>ชื่อ</label>

                    <input
                        type="text"
                        name="first_name"
                        maxlength="100"
                        value="<?= htmlspecialchars($employee['first_name']) ?>"
                        required>
                </div>


                <!-- นามสกุล -->
                <div class="form-group">
                    <label>นามสกุล</label>

                    <input
                        type="text"
                        name="last_name"
                        maxlength="100"
                        value="<?= htmlspecialchars($employee['last_name']) ?>"
                        required>
                </div>


                <!-- กลุ่มรับผิดชอบ -->
                <div class="form-group">
                    <label>กลุ่มรับผิดชอบ</label>

                    <select name="resp_group_id">

                        <option value="">
                            -- เลือกกลุ่มรับผิดชอบ --
                        </option>

                        <?php foreach ($respGroups as $group): ?>

                            <option
                                value="<?= htmlspecialchars($group['resp_group_id']) ?>"
                                <?= $employee['resp_group_id'] == $group['resp_group_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($group['resp_group_name']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>
                </div>

            </div>


            <!-- ========================================
                 08. Form Actions
            ======================================== -->

            <div class="form-actions">

                <a
                    href="index.php?page=employee"
                    class="btn btn-reset">
                    ยกเลิก
                </a>

                <button
                    type="submit"
                    name="update_employee"
                    class="btn-save">
                    บันทึกการแก้ไข
                </button>

            </div>

        </form>

    </div>

</section>