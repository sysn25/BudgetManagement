<?php

/**
 * ContractInsert.php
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


// ========================================
// 02. ดึงข้อมูลบริษัท
// ========================================

$stmt = $conn->prepare("
    SELECT
        company_id,
        company_name
    FROM companies
    ORDER BY company_name ASC
");

$stmt->execute();
$companies = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!-- ========================================
     03. ส่วนหัวหน้าเว็บ
======================================== -->

<section class="group-page">

    <div class="page-header">
        <div>
            <h2>เพิ่มข้อมูลสัญญา</h2>
            <p>เพิ่มข้อมูลสัญญาของโครงการ</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลโครงการ / สัญญา / เพิ่ม
        </div>
    </div>


    <!-- ========================================
         04. ฟอร์มเพิ่มข้อมูลสัญญา
    ======================================== -->

    <div class="card group-form-card">

        <div class="section-heading">
            <div>
                <h3>ข้อมูลสัญญา</h3>
                <p>กรอกข้อมูลสัญญาที่ต้องการเพิ่ม</p>
            </div>
        </div>

        <form action="actions/contract/insert.php" method="POST">

            <div class="form-grid">

                <!-- เลขที่สัญญา -->
                <div class="form-group">
                    <label>เลขที่สัญญา</label>
                    <input
                        type="text"
                        name="contract_no"
                        maxlength="100"
                        required
                        placeholder="กรอกเลขที่สัญญา">
                </div>


                <!-- โครงการ -->
                <div class="form-group">
                    <label>โครงการ</label>

                    <select name="project_id" required>
                        <option value="">-- เลือกโครงการ --</option>

                        <?php foreach ($projects as $project): ?>
                            <option value="<?= htmlspecialchars($project['project_id']) ?>">
                                <?= htmlspecialchars($project['project_id'] . ' - ' . $project['project_name']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>


                <!-- รอบการทำสัญญา -->
                <div class="form-group">
                    <label>ทำสัญญารอบที่</label>
                    <input
                        type="number"
                        name="contract_round"
                        min="1"
                        value="1"
                        required
                        placeholder="กรอกครั้งที่ทำสัญญา">
                </div>


                <!-- บริษัท -->
                <div class="form-group">
                    <label>ผู้รับจ้าง / คู่สัญญา</label>

                    <select name="company_id" required>
                        <option value="">-- เลือกบริษัท --</option>

                        <?php foreach ($companies as $company): ?>
                            <option value="<?= htmlspecialchars($company['company_id']) ?>">
                                <?= htmlspecialchars($company['company_name']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>


                <!-- วงเงินตามสัญญา -->
                <div class="form-group">
                    <label>วงเงินตามสัญญา (บาท)</label>
                    <input
                        type="number"
                        name="contract_amount"
                        step="0.01"
                        min="0"
                        required
                        placeholder="กรอกจำนวนเงิน">
                </div>


                <!-- วันลงนามสัญญา -->
                <div class="form-group">
                    <label>วันลงนามสัญญา</label>
                    <input
                        type="date"
                        name="signed_date">
                </div>


                <!-- วันที่เริ่มต้นสัญญา -->
                <div class="form-group">
                    <label>วันที่เริ่มต้นสัญญา</label>
                    <input
                        type="date"
                        name="start_date">
                </div>


                <!-- วันที่สิ้นสุดสัญญา -->
                <div class="form-group">
                    <label>วันที่สิ้นสุดสัญญา</label>
                    <input
                        type="date"
                        name="end_date">
                </div>


                <!-- ระยะเวลาตามสัญญา -->
                <div class="form-group">
                    <label>ระยะเวลาตามสัญญา</label>
                    <input
                        type="text"
                        name="contract_duration"
                        maxlength="100"
                        placeholder="เช่น 120 วัน">
                </div>


                <!-- ระยะเวลารับประกัน -->
                <div class="form-group">
                    <label>ระยะเวลารับประกันผลงาน</label>
                    <input
                        type="text"
                        name="warranty_period"
                        maxlength="100"
                        placeholder="เช่น 1 ปี">
                </div>


                <!-- จำนวนงวดงาน -->
                <div class="form-group">
                    <label>จำนวนงวดงาน / เงิน</label>
                    <input
                        type="number"
                        name="payment_phases"
                        min="1"
                        value="1"
                        required
                        placeholder="กรอกจำนวนงวด">
                </div>


                <!-- งบคงเหลือ -->
                <div class="form-group">
                    <label>งบคงเหลือหลังลงนามสัญญา (บาท)</label>
                    <input
                        type="number"
                        name="remaining_budget"
                        step="0.01"
                        min="0"
                        placeholder="กรอกจำนวนเงินคงเหลือ">
                </div>


                <!-- หมายเหตุ -->
                <div class="form-group">
                    <label>หมายเหตุ</label>
                    <textarea
                        name="notes"
                        rows="4"
                        placeholder="กรอกหมายเหตุเพิ่มเติม"></textarea>
                </div>

            </div>


            <!-- ========================================
                 05. ปุ่มจัดการฟอร์ม
            ======================================== -->

            <div class="form-actions">

                <a href="index.php?page=contract" class="btn btn-reset">
                    ยกเลิก
                </a>

                <button type="reset" class="btn-reset">
                    ล้างข้อมูล
                </button>

                <button type="submit" name="save_contract" class="btn-save">
                    + เพิ่มข้อมูลสัญญา
                </button>

            </div>

        </form>

    </div>

</section>