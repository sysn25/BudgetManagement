<?php

/**
 * Returned Budget Insert
 *
 * ตัวแปรจาก layout.php
 *
 * @var PDO $conn
 */

// ========================================
// 01. ดึงข้อมูลโครงการ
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
     02. ส่วนหลักของหน้าเพจ
======================================== -->

<section class="group-page">


    <!-- ========================================
         03. ส่วนหัวหน้าเพจ
    ======================================== -->

    <div class="page-header">

        <div>
            <h2>เพิ่มข้อมูลส่งคืนเงินคลัง</h2>
            <p>เพิ่มข้อมูลวงเงินคงเหลือและการส่งคืนเงินคลัง</p>
        </div>

        <div class="page-breadcrumb">
            การบริหารงบประมาณ / ส่งคืนเงินคลัง / เพิ่ม
        </div>

    </div>


    <!-- ========================================
         04. ส่วนฟอร์มข้อมูลส่งคืนเงินคลัง
    ======================================== -->

    <div class="card group-form-card">

        <div class="section-heading">

            <div>
                <h3>ข้อมูลส่งคืนเงินคลัง</h3>
                <p>กรอกรายละเอียดโครงการและวงเงินที่ส่งคืนคลัง</p>
            </div>

        </div>


        <!-- ========================================
             05. ฟอร์มเพิ่มข้อมูล
        ======================================== -->

        <form action="actions/returned-budget/insert.php" method="POST">

            <div class="form-grid">


                <!-- ปีงบประมาณที่ส่งคืนคลัง -->
                <div class="form-group">

                    <label>ปีงบประมาณที่ส่งคืนคลัง</label>

                    <input
                        type="number"
                        name="returned_fiscal_year"
                        placeholder="เช่น 2569"
                        required>

                </div>


                <!-- โครงการ -->
                <div class="form-group">

                    <label>โครงการ</label>

                    <select name="project_id" required>

                        <option value="">-- เลือกโครงการ --</option>

                        <?php foreach ($projects as $project): ?>

                            <option value="<?= htmlspecialchars($project['project_id']) ?>">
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
                        placeholder="กรอกแผนงานหรือรายการ">

                </div>


                <!-- รหัสแผนงาน -->
                <div class="form-group">

                    <label>รหัสแผนงาน</label>

                    <input
                        type="text"
                        name="work_plan"
                        maxlength="50"
                        placeholder="กรอกรหัสแผนงาน">

                </div>


                <!-- ประเภทงบประมาณ -->
                <div class="form-group">

                    <label>ประเภทงบประมาณ</label>

                    <input
                        type="text"
                        name="budget_type"
                        maxlength="50"
                        placeholder="กรอกประเภทงบประมาณ">

                </div>


                <!-- วงเงินคงเหลือส่งคืนคลัง -->
                <div class="form-group">

                    <label>วงเงินคงเหลือส่งคืนคลัง (บาท)</label>

                    <input
                        type="number"
                        name="remaining_amount"
                        step="0.01"
                        min="0"
                        value="0.00"
                        placeholder="กรอกวงเงินคงเหลือ"
                        required>

                </div>


                <!-- รายการนำเงินเหลือจ่ายไปใช้ก่อนคืน -->
                <div class="form-group">

                    <label>รายการนำเงินเหลือจ่ายไปใช้ก่อนคืน (ถ้ามี)</label>

                    <textarea
                        name="surplus_usage_item"
                        placeholder="กรอกรายการนำเงินเหลือจ่ายไปใช้ก่อนคืน"></textarea>

                </div>


                <!-- วงเงินใช้จ่ายไปแล้ว -->
                <div class="form-group">

                    <label>วงเงินใช้จ่ายไปแล้ว (บาท)</label>

                    <input
                        type="number"
                        name="spent_amount_thb"
                        step="0.01"
                        min="0"
                        value="0.00"
                        placeholder="กรอกวงเงินใช้จ่ายไปแล้ว"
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
                        value="0.00"
                        placeholder="กรอกยอดคงเหลือสุทธิ"
                        required>

                </div>


            </div>


            <!-- ========================================
                 06. ปุ่มจัดการฟอร์ม
            ======================================== -->

            <div class="form-actions">

                <a href="index.php?page=returned" class="btn btn-reset">
                    ยกเลิก
                </a>

                <button type="reset" class="btn-reset">
                    ล้างข้อมูล
                </button>

                <button
                    type="submit"
                    name="save_returned"
                    class="btn-save">
                    + เพิ่มข้อมูลส่งคืนเงินคลัง
                </button>

            </div>

        </form>

    </div>

</section>