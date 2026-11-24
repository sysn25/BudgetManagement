<?php

/* ========================================
   01. ดึงข้อมูลกลุ่มงาน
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

?>

<!-- ========================================
     02. Employee Form Page
======================================== -->

<section class="group-page">

    <!-- Page Header -->
    <div class="page-header">

        <div>
            <h2>แก้ไขกลุ่มโครงการ</h2>
            <p>แก้ไขข้อมูลพื้นฐานของกลุ่มโครงการ</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลพื้นฐาน / กลุ่มโครงการ / แก้ไข
        </div>

    </div>


    <!-- ========================================
         03. Form Card
    ======================================== -->

    <div class="card group-form-card">

        <!-- Section Heading -->
        <div class="section-heading">

            <div>
                <h3>ข้อมูลกลุ่มโครงการ</h3>
                <p>แก้ไขชื่อกลุ่มโครงการที่ต้องการ</p>
            </div>

        </div>


        <!-- ========================================
             04. Employee Form
        ======================================== -->

        <form action="actions/employee/insert.php" method="POST">

            <div class="form-grid">

                <!-- รหัสบุคลากร -->
                <div class="form-group">
                    <label>รหัสบุคลากร</label>

                    <input
                        type="text"
                        name="employees_id"
                        maxlength="50"
                        placeholder="เช่น EPY2569001"
                        required>
                </div>


                <!-- ชื่อ -->
                <div class="form-group">
                    <label>ชื่อ</label>

                    <input
                        type="text"
                        name="first_name"
                        maxlength="100"
                        placeholder="กรอกชื่อ"
                        required>
                </div>


                <!-- นามสกุล -->
                <div class="form-group">
                    <label>นามสกุล</label>

                    <input
                        type="text"
                        name="last_name"
                        maxlength="100"
                        placeholder="กรอกนามสกุล"
                        required>
                </div>


                <!-- กลุ่มงานที่สังกัด -->
                <div class="form-group">
                    <label>กลุ่มงานที่สังกัด</label>

                    <select name="resp_group_id">

                        <option value="">
                            -- เลือกกลุ่มงาน --
                        </option>

                        <?php foreach ($respGroups as $group): ?>

                            <option value="<?= htmlspecialchars($group['resp_group_id']) ?>">
                                <?= htmlspecialchars($group['resp_group_name']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>
                </div>

            </div>


            <!-- ========================================
                 05. Form Actions
            ======================================== -->

            <div class="form-actions">

                <button
                    type="reset"
                    class="btn-reset">
                    ล้างข้อมูล
                </button>

                <button
                    type="submit"
                    name="save_employee"
                    class="btn-save">
                    + เพิ่มบุคลากร
                </button>

            </div>

        </form>

    </div>

</section>
