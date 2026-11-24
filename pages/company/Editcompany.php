<?php

// ========================================
// 01. รับรหัสผู้ประกอบการ
// ========================================

$company_id = $_GET['id'] ?? '';


// ========================================
// 02. ดึงข้อมูลผู้ประกอบการ
// ========================================

$stmt = $conn->prepare("
    SELECT
        company_id,
        company_name,
        address,
        contact_phone
    FROM companies
    WHERE company_id = :company_id
");

$stmt->execute([
    ':company_id' => $company_id
]);

$company = $stmt->fetch(PDO::FETCH_ASSOC);


// ========================================
// 03. ตรวจสอบข้อมูลผู้ประกอบการ
// ========================================

if (!$company) {
    echo "<div class='alert-error'>ไม่พบข้อมูลผู้ประกอบการ</div>";
    return;
}

?>

<!-- ========================================
     04. ส่วนแสดงผลหน้าแก้ไขผู้ประกอบการ
======================================== -->

<section class="group-page">

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h2>แก้ไขข้อมูลผู้ประกอบการ</h2>
            <p>แก้ไขข้อมูลพื้นฐานของผู้ประกอบการ</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลพื้นฐาน / ผู้ประกอบการ / แก้ไข
        </div>
    </div>


    <!-- ========================================
         05. ฟอร์มแก้ไขข้อมูลผู้ประกอบการ
    ======================================== -->

    <div class="card group-form-card">

        <div class="section-heading">
            <div>
                <h3>ข้อมูลผู้ประกอบการ</h3>
                <p>แก้ไขข้อมูลผู้ประกอบการที่ต้องการ</p>
            </div>
        </div>

        <form action="actions/company/update.php" method="POST">

            <div class="form-grid">

                <!-- รหัสผู้ประกอบการ -->
                <div class="form-group">
                    <label>รหัสผู้ประกอบการ / เลขประจำตัวผู้เสียภาษี</label>

                    <input
                        type="text"
                        value="<?= htmlspecialchars($company['company_id']) ?>"
                        readonly>

                    <input
                        type="hidden"
                        name="company_id"
                        value="<?= htmlspecialchars($company['company_id']) ?>">
                </div>


                <!-- ชื่อผู้ประกอบการ -->
                <div class="form-group">
                    <label>ชื่อผู้ประกอบการ / นิติบุคคล</label>

                    <input
                        type="text"
                        name="company_name"
                        maxlength="255"
                        value="<?= htmlspecialchars($company['company_name']) ?>"
                        required>
                </div>


                <!-- เบอร์โทรศัพท์ -->
                <div class="form-group">
                    <label>เบอร์โทรศัพท์</label>

                    <input
                        type="text"
                        name="contact_phone"
                        maxlength="50"
                        value="<?= htmlspecialchars($company['contact_phone'] ?? '') ?>">
                </div>


                <!-- ที่อยู่ -->
                <div class="form-group">
                    <label>ที่อยู่</label>

                    <textarea name="address"><?= htmlspecialchars($company['address'] ?? '') ?></textarea>
                </div>

            </div>


            <!-- Form Actions -->
            <div class="form-actions">

                <a href="index.php?page=company" class="btn btn-reset">
                    ยกเลิก
                </a>

                <button
                    type="submit"
                    name="update_company"
                    class="btn-save">
                    บันทึกการแก้ไข
                </button>

            </div>

        </form>

    </div>

</section>