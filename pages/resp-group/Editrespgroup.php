<?php

/* ========================================
   01. รับรหัสกลุ่มผู้รับผิดชอบจาก URL
======================================== */

$resp_group_id = $_GET['id'] ?? '';


/* ========================================
   02. ดึงข้อมูลกลุ่มผู้รับผิดชอบ
======================================== */

$stmt = $conn->prepare("
    SELECT
        resp_group_id,
        resp_group_name
    FROM resp_groups
    WHERE resp_group_id = :resp_group_id
");

$stmt->execute([
    ':resp_group_id' => $resp_group_id
]);

$respGroup = $stmt->fetch(PDO::FETCH_ASSOC);


/* ========================================
   03. ตรวจสอบข้อมูลกลุ่มผู้รับผิดชอบ
======================================== */

if (!$respGroup) {
    echo "<div class='alert-error'>ไม่พบข้อมูล</div>";
    return;
}

?>


<!-- ========================================
     04. Responsible Group Edit Page
======================================== -->

<section class="group-page">

    <!-- Page Header -->
    <div class="page-header">

        <div>
            <h2>แก้ไขกลุ่มผู้รับผิดชอบโครงการ</h2>
            <p>แก้ไขข้อมูลพื้นฐานของกลุ่มผู้รับผิดชอบโครงการ</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลพื้นฐาน / กลุ่มผู้รับผิดชอบโครงการ / แก้ไข
        </div>

    </div>


    <!-- ========================================
         05. Form Card
    ======================================== -->

    <div class="card group-form-card">

        <!-- Section Heading -->
        <div class="section-heading">

            <div>
                <h3>ข้อมูลกลุ่มผู้รับผิดชอบโครงการ</h3>
                <p>แก้ไขชื่อกลุ่มผู้รับผิดชอบโครงการที่ต้องการ</p>
            </div>

        </div>


        <!-- ========================================
             06. Responsible Group Edit Form
        ======================================== -->

        <form action="actions/resp-group/update.php" method="POST">

            <div class="form-grid">

                <!-- รหัสกลุ่มผู้รับผิดชอบโครงการ -->
                <div class="form-group">
                    <label>รหัสกลุ่มผู้รับผิดชอบโครงการ</label>

                    <input
                        type="text"
                        value="<?= htmlspecialchars($respGroup['resp_group_id']) ?>"
                        readonly>

                    <input
                        type="hidden"
                        name="resp_group_id"
                        value="<?= htmlspecialchars($respGroup['resp_group_id']) ?>">
                </div>


                <!-- ชื่อกลุ่มผู้รับผิดชอบโครงการ -->
                <div class="form-group">
                    <label>ชื่อกลุ่มผู้รับผิดชอบโครงการ</label>

                    <input
                        type="text"
                        name="resp_group_name"
                        maxlength="255"
                        value="<?= htmlspecialchars($respGroup['resp_group_name']) ?>"
                        required>
                </div>

            </div>


            <!-- ========================================
                 07. Form Actions
            ======================================== -->

            <div class="form-actions">

                <a
                    href="index.php?page=respgroup"
                    class="btn btn-reset">
                    ยกเลิก
                </a>

                <button
                    type="submit"
                    name="update_resp_group"
                    class="btn-save">
                    บันทึกการแก้ไข
                </button>

            </div>

        </form>

    </div>

</section>