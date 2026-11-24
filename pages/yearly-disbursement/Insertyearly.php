<?php

/**
 * YearlyDisbursementInsert.php
 *
 * ตัวแปรจาก layout.php
 *
 * @var PDO $conn
 */


// ========================================
// 01. ดึงข้อมูลสัญญา
// ========================================

$stmt = $conn->prepare("
    SELECT
        c.contract_no,
        c.project_id,
        p.project_name
    FROM contracts c

    LEFT JOIN projects p
        ON c.project_id = p.project_id

    ORDER BY c.contract_no ASC
");

$stmt->execute();
$contracts = $stmt->fetchAll(PDO::FETCH_ASSOC);


// ========================================
// 02. ดึงข้อมูลไตรมาส
// ========================================

$stmt = $conn->prepare("
    SELECT
        quarter_id,
        quarter_name
    FROM quarters
    ORDER BY quarter_id ASC
");

$stmt->execute();
$quarters = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>


<!-- ========================================
     03. ส่วนหัวหน้าเว็บ
======================================== -->

<section class="group-page">

    <div class="page-header">

        <div>
            <h2>เพิ่มข้อมูลเบิกจ่าย</h2>
            <p>เพิ่มข้อมูลการเบิกจ่ายงบประมาณของโครงการ</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลโครงการ / เบิกจ่าย / เพิ่ม
        </div>

    </div>


    <!-- ========================================
         04. ฟอร์มเพิ่มข้อมูลเบิกจ่าย
    ======================================== -->

    <div class="card group-form-card">

        <div class="section-heading">

            <div>
                <h3>ข้อมูลการเบิกจ่าย</h3>
                <p>กรอกข้อมูลการเบิกจ่ายที่ต้องการเพิ่ม</p>
            </div>

        </div>


        <form action="actions/yearly-disbursement/insert.php" method="POST">

            <div class="form-grid">


                <!-- สัญญา -->
                <div class="form-group">

                    <label>เลขที่สัญญา</label>

                    <select name="contract_no" id="contract_no" required>

                        <option value="">-- เลือกเลขที่สัญญา --</option>

                        <?php foreach ($contracts as $contract): ?>

                            <option
                                value="<?= htmlspecialchars($contract['contract_no']) ?>"
                                data-project="<?= htmlspecialchars($contract['project_id']) ?>">

                                <?= htmlspecialchars($contract['contract_no']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- โครงการ -->
                <div class="form-group">

                    <label>รหัสโครงการ</label>

                    <input
                        type="text"
                        id="project_id"
                        name="project_id"
                        readonly
                        required
                        placeholder="เลือกเลขที่สัญญาก่อน">

                </div>


                <!-- ปีงบประมาณที่เบิกจ่าย -->
                <div class="form-group">

                    <label>ปีงบประมาณที่เบิกจ่าย</label>

                    <input
                        type="number"
                        name="payout_year"
                        required
                        placeholder="เช่น 2569">

                </div>


                <!-- รอบรายจ่ายงบประจำปี -->
                <div class="form-group">

                    <label>รอบรายจ่ายงบประจำปี</label>

                    <input
                        type="number"
                        name="annual_expense_round"
                        min="1"
                        placeholder="กรอกรอบรายจ่าย">

                </div>


                <!-- งวดที่ -->
                <div class="form-group">

                    <label>งวดที่</label>

                    <input
                        type="number"
                        name="period_no"
                        min="1"
                        required
                        placeholder="กรอกงวดที่">

                </div>


                <!-- เดือน -->
                <div class="form-group">

                    <label>เดือนที่เบิกจ่าย</label>

                    <input
                        type="number"
                        name="month"
                        min="1"
                        max="12"
                        placeholder="1 - 12">

                </div>


                <!-- ปี -->
                <div class="form-group">

                    <label>ปี พ.ศ./ค.ศ.</label>

                    <input
                        type="number"
                        name="year"
                        placeholder="เช่น 2569">

                </div>


                <!-- ไตรมาส -->
                <div class="form-group">

                    <label>ไตรมาส</label>

                    <select name="quarter_id" required>

                        <option value="">-- เลือกไตรมาส --</option>

                        <?php foreach ($quarters as $quarter): ?>

                            <option value="<?= htmlspecialchars($quarter['quarter_id']) ?>">
                                <?= htmlspecialchars($quarter['quarter_name']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- วงเงินตามแผน -->
                <div class="form-group">

                    <label>วงเงินตามแผนงวดงาน (บาท)</label>

                    <input
                        type="number"
                        name="plan_amount"
                        step="0.01"
                        min="0"
                        placeholder="กรอกจำนวนเงิน">

                </div>


                <!-- วงเงินเบิกจ่ายจริง -->
                <div class="form-group">

                    <label>วงเงินที่เบิกจ่ายจริงตามผลงาน (บาท)</label>

                    <input
                        type="number"
                        name="actual_amount"
                        step="0.01"
                        min="0"
                        placeholder="กรอกจำนวนเงิน">

                </div>


                <!-- กรอบงบประมาณ -->
                <div class="form-group">

                    <label>กรอบงบประมาณของปีนั้นๆ (บาท)</label>

                    <input
                        type="number"
                        name="yearly_budget"
                        step="0.01"
                        min="0"
                        placeholder="กรอกจำนวนเงิน">

                </div>


                <!-- วันที่ต้องเบิกจ่าย -->
                <div class="form-group">

                    <label>วันที่ต้องส่งมอบ/เบิกจ่ายตามสัญญา</label>

                    <input
                        type="date"
                        name="contract_disbursement_date">

                </div>


                <!-- วันที่ส่งเอกสาร -->
                <div class="form-group">

                    <label>วันส่งเอกสารขอเบิกเงินจริง</label>

                    <input
                        type="date"
                        name="payment_submission_date">

                </div>


                <!-- เป็นไปตามงวดงาน -->
                <div class="form-group">

                    <label>เป็นไปตามงวดงานหรือไม่</label>

                    <input
                        type="text"
                        id="schedule_status"
                        value="กรุณาระบุวันที่กำหนดและวันที่ส่งเอกสาร"
                        readonly>

                    <input
                        type="hidden"
                        name="is_on_schedule"
                        id="is_on_schedule">

                </div>


                <!-- สถานะตรวจรับ -->
                <div class="form-group">

                    <label>สถานะการตรวจรับ</label>

                    <select name="inspection_status">

                        <option value="">-- เลือกสถานะ --</option>
                        <option value="อยู่ระหว่างการตรวจรับ">อยู่ระหว่างการตรวจรับ</option>
                        <option value="ผ่านการตรวจรับ">ผ่านการตรวจรับ</option>
                        <option value="ไม่ผ่านการตรวจรับ">ไม่ผ่านการตรวจรับ</option>
                        <option value="อยู่ระหว่างการแก้ไข">อยู่ระหว่างการแก้ไข</option>

                    </select>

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

                <a href="index.php?page=yearly" class="btn btn-reset">
                    ยกเลิก
                </a>

                <button type="reset" class="btn-reset">
                    ล้างข้อมูล
                </button>

                <button type="submit" name="save_disbursement" class="btn-save">
                    + เพิ่มข้อมูลเบิกจ่าย
                </button>

            </div>

        </form>

    </div>

</section>