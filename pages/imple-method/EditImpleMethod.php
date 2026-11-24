<?php

// ========================================
// 01. รับรหัสวิธีดำเนินการ
// ========================================

$imple_method_id = $_GET['id'] ?? '';


// ========================================
// 02. ดึงข้อมูลวิธีดำเนินการ
// ========================================

$stmt = $conn->prepare("
    SELECT
        imple_method_id,
        imple_method_name
    FROM imple_methods
    WHERE imple_method_id = :imple_method_id
");

$stmt->execute([
    ':imple_method_id' => $imple_method_id
]);

$imple = $stmt->fetch(PDO::FETCH_ASSOC);


// ========================================
// 03. ตรวจสอบข้อมูล
// ========================================

if (!$imple) {
    echo "<div class='alert-error'>ไม่พบข้อมูล</div>";
    return;
}

?>

<!-- ========================================
     04. ส่วนแสดงผลหน้าแก้ไขวิธีดำเนินการ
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
         05. ฟอร์มแก้ไขข้อมูล
    ======================================== -->

    <div class="card group-form-card">

        <div class="section-heading">
            <div>
                <h3>ข้อมูลกลุ่มโครงการ</h3>
                <p>แก้ไขชื่อกลุ่มโครงการที่ต้องการ</p>
            </div>
        </div>

        <form action="actions/imple-method/update.php" method="POST">

            <div class="form-grid">

                <!-- รหัสกลุ่มโครงการ -->
                <div class="form-group">
                    <label>รหัสกลุ่มโครงการ</label>

                    <input
                        type="text"
                        value="<?= htmlspecialchars($imple['imple_method_id']) ?>"
                        readonly>

                    <input
                        type="hidden"
                        name="imple_method_id"
                        value="<?= htmlspecialchars($imple['imple_method_id']) ?>">
                </div>

                <!-- ชื่อกลุ่มโครงการ -->
                <div class="form-group">
                    <label>ชื่อกลุ่มโครงการ</label>

                    <input
                        type="text"
                        name="imple_method_name"
                        maxlength="255"
                        value="<?= htmlspecialchars($imple['imple_method_name']) ?>"
                        required>
                </div>

            </div>


            <!-- Form Actions -->
            <div class="form-actions">

                <a href="index.php?page=    imple" class="btn btn-reset">
                    ยกเลิก
                </a>

                <button
                    type="submit"
                    name="update_imple_method"
                    class="btn-save">
                    บันทึกการแก้ไข
                </button>

            </div>

        </form>

    </div>

</section>