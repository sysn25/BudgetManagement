<?php

/**
 * Returned Budget Edit
 *
 * ตัวแปรจาก layout.php
 *
 * @var PDO $conn
 */

// ========================================
// 01. รับค่า ID การส่งคืนเงินคลัง
// ========================================

$return_id = $_GET['id'] ?? '';


// ========================================
// 02. ดึงข้อมูลส่งคืนเงินคลัง
// ========================================

$stmt = $conn->prepare("
    SELECT *
    FROM returned_budgets
    WHERE return_id = :return_id
");

$stmt->execute([
    ':return_id' => $return_id
]);

$returned = $stmt->fetch(PDO::FETCH_ASSOC);


// ========================================
// 03. ตรวจสอบข้อมูลส่งคืนเงินคลัง
// ========================================

if (!$returned) {

    echo "<div class='alert-error'>ไม่พบข้อมูลส่งคืนเงินคลัง</div>";

    return;
}


// ========================================
// 04. ดึงข้อมูลโครงการ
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

?>

<!-- ========================================
     05. ส่วนหลักของหน้าเพจ
======================================== -->

<section class="group-page">


    <!-- ========================================
         06. ส่วนหัวหน้าเพจ
    ======================================== -->

    <div class="page-header">

        <div>
            <h2>แก้ไขข้อมูลส่งคืนเงินคลัง</h2>
            <p>แก้ไขรายละเอียดวงเงินคงเหลือและการส่งคืนเงินคลัง</p>
        </div>

        <div class="page-breadcrumb">
            การบริหารงบประมาณ / ส่งคืนเงินคลัง / แก้ไข
        </div>

    </div>


    <!-- ========================================
         07. ส่วนฟอร์มแก้ไขข้อมูล
    ======================================== -->

    <div class="card group-form-card">

        <div class="section-heading">

            <div>
                <h3>ข้อมูลส่งคืนเงินคลัง</h3>
                <p>แก้ไขข้อมูลส่งคืนเงินคลังที่ต้องการ</p>
            </div>

        </div>


        <!-- ========================================
             08. ฟอร์มแก้ไขข้อมูล
        ======================================== -->

        <form action="actions/returned-budget/update.php" method="POST">

            <!-- ID การส่งคืนเงินคลัง -->
            <input
                type="hidden"
                name="return_id"
                value="<?= htmlspecialchars($returned['return_id']) ?>">


            <div class="form-grid">


                <!-- ปีงบประมาณที่ส่งคืนคลัง -->
                <div class="form-group">

                    <label>ปีงบประมาณที่ส่งคืนคลัง</label>

                    <input
                        type="number"
                        name="returned_fiscal_year"
                        value="<?= htmlspecialchars($returned['returned_fiscal_year']) ?>"
                        required>

                </div>


                <!-- โครงการ -->
                <div class="form-group">

                    <label>โครงการ</label>

                    <select name="project_id" required>

                        <option value="">-- เลือกโครงการ --</option>

                        <?php foreach ($projects as $project): ?>

                            <option
                                value="<?= htmlspecialchars($project['project_id']) ?>"
                                <?= $returned['project_id'] === $project['project_id'] ? 'selected' : '' ?>>

                                <?= htmlspecialchars($project['project_name']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- แผนงาน / โครงการ / รายการ -->
                <div class="form-group">

                    <label>แผนงาน / โครงการ / รายการ</label>

                    <input
                        type="text"
                        name="plan_project_item"
                        maxlength="255"
                        value="<?= htmlspecialchars($returned['plan_project_item'] ?? '') ?>">

                </div>


                <!-- รหัสแผนงาน -->
                <div class="form-group">

                    <label>รหัสแผนงาน</label>

                    <input
                        type="text"
                        name="work_plan"
                        maxlength="50"
                        value="<?= htmlspecialchars($returned['work_plan'] ?? '') ?>">

                </div>


                <!-- ประเภทงบประมาณ -->
                <div class="form-group">

                    <label>ประเภทงบประมาณ</label>

                    <input
                        type="text"
                        name="budget_type"
                        maxlength="50"
                        value="<?= htmlspecialchars($returned['budget_type'] ?? '') ?>">

                </div>


                <!-- วงเงินคงเหลือส่งคืนคลัง -->
                <div class="form-group">

                    <label>วงเงินคงเหลือส่งคืนคลัง (บาท)</label>

                    <input
                        type="number"
                        name="remaining_amount"
                        step="0.01"
                        min="0"
                        value="<?= htmlspecialchars($returned['remaining_amount']) ?>"
                        required>

                </div>


                <!-- รายการนำเงินเหลือจ่ายไปใช้ก่อนคืน -->
                <div class="form-group">

                    <label>รายการนำเงินเหลือจ่ายไปใช้ก่อนคืน (ถ้ามี)</label>

                    <textarea
                        name="surplus_usage_item"><?= htmlspecialchars($returned['surplus_usage_item'] ?? '') ?></textarea>

                </div>


                <!-- วงเงินใช้จ่ายไปแล้ว -->
                <div class="form-group">

                    <label>วงเงินใช้จ่ายไปแล้ว (บาท)</label>

                    <input
                        type="number"
                        name="spent_amount_thb"
                        step="0.01"
                        min="0"
                        value="<?= htmlspecialchars($returned['spent_amount_thb']) ?>"
                        required>

                </div>


                <!-- ยอดคงเหลือสุทธิส่งคืนคลัง -->
                <div class="form-group">

                    <label>ยอดคงเหลือสุทธิส่งคืนคลัง (บาท)</label>

                    <input
                        type="number"
                        name="balance_thb"
                        step="0.01"
                        min="0"
                        value="<?= htmlspecialchars($returned['balance_thb']) ?>"
                        required>

                </div>


            </div>


            <!-- ========================================
                 09. ปุ่มจัดการฟอร์ม
            ======================================== -->

            <div class="form-actions">

                <a href="index.php?page=returned" class="btn btn-reset">
                    ยกเลิก
                </a>

                <button
                    type="submit"
                    name="update_returned"
                    class="btn-save">
                    บันทึกการแก้ไข
                </button>

            </div>

        </form>

    </div>

</section>