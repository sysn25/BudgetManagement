<?php

/* ========================================
   01. รับรหัสตำแหน่งกรรมการจาก URL
======================================== */

$committee_id = $_GET['id'] ?? '';


/* ========================================
   02. ดึงข้อมูลตำแหน่งกรรมการ
======================================== */

$stmt = $conn->prepare("
    SELECT
        committee_id,
        committee_name
    FROM committee_positions
    WHERE committee_id = :committee_id
");

$stmt->execute([
    ':committee_id' => $committee_id
]);

$committee = $stmt->fetch(PDO::FETCH_ASSOC);


/* ========================================
   03. ตรวจสอบข้อมูลตำแหน่งกรรมการ
======================================== */

if (!$committee) {
    echo "<div class='alert-error'>ไม่พบข้อมูลตำแหน่งกรรมการ</div>";
    return;
}

?>


<!-- ========================================
     04. Committee Position Edit Page
======================================== -->

<section class="group-page">

    <!-- Page Header -->
    <div class="page-header">

        <div>
            <h2>แก้ไขตำแหน่งกรรมการ</h2>
            <p>แก้ไขข้อมูลพื้นฐานของตำแหน่งกรรมการ</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลพื้นฐาน / ตำแหน่งกรรมการ / แก้ไข
        </div>

    </div>


    <!-- ========================================
         05. Form Card
    ======================================== -->

    <div class="card group-form-card">

        <!-- Section Heading -->
        <div class="section-heading">

            <div>
                <h3>ข้อมูลตำแหน่งกรรมการ</h3>
                <p>แก้ไขชื่อตำแหน่งกรรมการที่ต้องการ</p>
            </div>

        </div>


        <!-- ========================================
             06. Committee Position Edit Form
        ======================================== -->

        <form action="actions/committee-position/update.php" method="POST">

            <div class="form-grid">

                <!-- รหัสตำแหน่งกรรมการ -->
                <div class="form-group">
                    <label>รหัสตำแหน่งกรรมการ</label>

                    <input
                        type="text"
                        value="<?= htmlspecialchars($committee['committee_id']) ?>"
                        readonly>

                    <input
                        type="hidden"
                        name="committee_id"
                        value="<?= htmlspecialchars($committee['committee_id']) ?>">
                </div>


                <!-- ชื่อตำแหน่งกรรมการ -->
                <div class="form-group">
                    <label>ชื่อตำแหน่งกรรมการ</label>

                    <input
                        type="text"
                        name="committee_name"
                        maxlength="100"
                        value="<?= htmlspecialchars($committee['committee_name']) ?>"
                        required>
                </div>

            </div>


            <!-- ========================================
                 07. Form Actions
            ======================================== -->

            <div class="form-actions">

                <a
                    href="index.php?page=position"
                    class="btn btn-reset">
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
