<?php

/* ========================================
   01. รับรหัสแผนงานจาก URL
======================================== */

$plan_id = $_GET['id'] ?? '';


/* ========================================
   02. ดึงข้อมูลแผนงาน
======================================== */

$stmt = $conn->prepare("
    SELECT
        plan_id,
        plan_name
    FROM work_plans
    WHERE plan_id = :plan_id
");

$stmt->execute([
    ':plan_id' => $plan_id
]);

$work = $stmt->fetch(PDO::FETCH_ASSOC);


/* ========================================
   03. ตรวจสอบข้อมูลแผนงาน
======================================== */

if (!$work) {
    echo "<div class='alert-error'>ไม่พบข้อมูลแผนงาน</div>";
    return;
}

?>


<!-- ========================================
     04. Work Plan Edit Page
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
         05. Form Card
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
             06. Work Plan Edit Form
        ======================================== -->

        <form action="actions/workplan/update.php" method="POST">

            <div class="form-grid">

                <!-- รหัสกลุ่มโครงการ -->
                <div class="form-group">
                    <label>รหัสกลุ่มโครงการ</label>

                    <input
                        type="text"
                        value="<?= htmlspecialchars($work['plan_id']) ?>"
                        readonly>

                    <input
                        type="hidden"
                        name="plan_id"
                        value="<?= htmlspecialchars($work['plan_id']) ?>">
                </div>


                <!-- ชื่อกลุ่มโครงการ -->
                <div class="form-group">
                    <label>ชื่อกลุ่มโครงการ</label>

                    <input
                        type="text"
                        name="plan_name"
                        maxlength="255"
                        value="<?= htmlspecialchars($work['plan_name']) ?>"
                        required>
                </div>

            </div>


            <!-- ========================================
                 07. Form Actions
            ======================================== -->

            <div class="form-actions">

                <a
                    href="index.php?page=workplan"
                    class="btn btn-reset">
                    ยกเลิก
                </a>

                <button
                    type="submit"
                    name="update_plan"
                    class="btn-save">
                    บันทึกการแก้ไข
                </button>

            </div>

        </form>

    </div>

</section>