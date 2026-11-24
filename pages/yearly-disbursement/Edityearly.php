<?php

/**
 * YearlyDisbursementEdit.php
 *
 * ตัวแปรจาก layout.php
 *
 * @var PDO $conn
 */


// ========================================
// 01. รับรหัสรายการจาก URL
// ========================================

$disbursement_id = $_GET['id'] ?? '';


// ========================================
// 02. ดึงข้อมูลการเบิกจ่าย
// ========================================

$stmt = $conn->prepare("
    SELECT *
    FROM yearly_disbursements
    WHERE disbursement_id = :disbursement_id
");

$stmt->execute([
    ':disbursement_id' => $disbursement_id
]);

$disbursement = $stmt->fetch(PDO::FETCH_ASSOC);


// ========================================
// 03. ตรวจสอบข้อมูลการเบิกจ่าย
// ========================================

if (!$disbursement) {
    echo "<div class='alert-error'>ไม่พบข้อมูลการเบิกจ่าย</div>";
    return;
}


// ========================================
// 04. ดึงข้อมูลสัญญา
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
// 05. ดึงข้อมูลไตรมาส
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


// ========================================
// 06. คำนวณสถานะเริ่มต้นจากวันที่
// ========================================

$dueDate = $disbursement['contract_disbursement_date'] ?? '';
$submissionDate = $disbursement['payment_submission_date'] ?? '';

$isOnSchedule = 'PENDING';
$scheduleText = 'กรุณาระบุวันที่กำหนดและวันที่ส่งเอกสาร';

if ($dueDate !== '') {

    if ($submissionDate !== '') {

        if ($submissionDate <= $dueDate) {
            $isOnSchedule = 'ON_TRACK';
            $scheduleText = 'เป็นไปตามงวดงาน';
        } else {
            $isOnSchedule = 'DELAYED';
            $scheduleText = 'ไม่เป็นไปตามงวดงาน';
        }
    } else {

        if (date('Y-m-d') > $dueDate) {
            $isOnSchedule = 'DELAYED';
            $scheduleText = 'เกินกำหนดส่งมอบ';
        } else {
            $isOnSchedule = 'PENDING';
            $scheduleText = 'อยู่ระหว่างดำเนินการ';
        }
    }
}

?>


<!-- ========================================
     07. ส่วนหัวหน้าเว็บ
======================================== -->

<section class="group-page">

    <div class="page-header">

        <div>
            <h2>แก้ไขข้อมูลเบิกจ่าย</h2>
            <p>แก้ไขข้อมูลการเบิกจ่ายงบประมาณของโครงการ</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลโครงการ / เบิกจ่าย / แก้ไข
        </div>

    </div>


    <!-- ========================================
         08. ฟอร์มแก้ไขข้อมูลเบิกจ่าย
    ======================================== -->

    <div class="card group-form-card">

        <div class="section-heading">

            <div>
                <h3>ข้อมูลการเบิกจ่าย</h3>
                <p>แก้ไขรายละเอียดการเบิกจ่ายที่ต้องการ</p>
            </div>

        </div>


        <form action="actions/yearly-disbursement/update.php" method="POST">

            <!-- รหัสรายการ -->
            <input
                type="hidden"
                name="disbursement_id"
                value="<?= htmlspecialchars($disbursement['disbursement_id']) ?>">


            <div class="form-grid">


                <!-- รหัสรายการ -->
                <input
                    type="hidden"
                    name="disbursement_id"
                    value="<?= htmlspecialchars($disbursement['disbursement_id']) ?>">


                <!-- เลขที่สัญญา -->
                <div class="form-group">

                    <label>เลขที่สัญญา</label>

                    <select name="contract_no" id="contract_no" required>

                        <option value="">-- เลือกเลขที่สัญญา --</option>

                        <?php foreach ($contracts as $contract): ?>

                            <option
                                value="<?= htmlspecialchars($contract['contract_no']) ?>"
                                data-project="<?= htmlspecialchars($contract['project_id']) ?>"
                                <?= $disbursement['contract_no'] == $contract['contract_no'] ? 'selected' : '' ?>>

                                <?= htmlspecialchars($contract['contract_no']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- รหัสโครงการ -->
                <div class="form-group">

                    <label>รหัสโครงการ</label>

                    <input
                        type="text"
                        id="project_id"
                        name="project_id"
                        value="<?= htmlspecialchars($disbursement['project_id']) ?>"
                        readonly
                        required>

                </div>


                <!-- ปีงบประมาณ -->
                <div class="form-group">

                    <label>ปีงบประมาณที่เบิกจ่าย</label>

                    <input
                        type="number"
                        name="payout_year"
                        required
                        value="<?= htmlspecialchars($disbursement['payout_year']) ?>">

                </div>


                <!-- รอบรายจ่าย -->
                <div class="form-group">

                    <label>รอบรายจ่ายงบประจำปี</label>

                    <input
                        type="number"
                        name="annual_expense_round"
                        min="1"
                        value="<?= htmlspecialchars($disbursement['annual_expense_round'] ?? '') ?>">

                </div>


                <!-- งวดที่ -->
                <div class="form-group">

                    <label>งวดที่</label>

                    <input
                        type="number"
                        name="period_no"
                        min="1"
                        required
                        value="<?= htmlspecialchars($disbursement['period_no']) ?>">

                </div>


                <!-- เดือน -->
                <div class="form-group">

                    <label>เดือนที่เบิกจ่าย</label>

                    <input
                        type="number"
                        name="month"
                        min="1"
                        max="12"
                        value="<?= htmlspecialchars($disbursement['month'] ?? '') ?>">

                </div>


                <!-- ปี -->
                <div class="form-group">

                    <label>ปี พ.ศ./ค.ศ.</label>

                    <input
                        type="number"
                        name="year"
                        value="<?= htmlspecialchars($disbursement['year'] ?? '') ?>">

                </div>


                <!-- ไตรมาส -->
                <div class="form-group">

                    <label>ไตรมาส</label>

                    <select name="quarter_id" required>

                        <option value="">-- เลือกไตรมาส --</option>

                        <?php foreach ($quarters as $quarter): ?>

                            <option
                                value="<?= htmlspecialchars($quarter['quarter_id']) ?>"
                                <?= (string)$disbursement['quarter_id'] === (string)$quarter['quarter_id'] ? 'selected' : '' ?>>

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
                        value="<?= htmlspecialchars($disbursement['plan_amount'] ?? '') ?>">

                </div>


                <!-- วงเงินเบิกจ่ายจริง -->
                <div class="form-group">

                    <label>วงเงินที่เบิกจ่ายจริงตามผลงาน (บาท)</label>

                    <input
                        type="number"
                        name="actual_amount"
                        step="0.01"
                        min="0"
                        value="<?= htmlspecialchars($disbursement['actual_amount'] ?? '') ?>">

                </div>


                <!-- กรอบงบประมาณ -->
                <div class="form-group">

                    <label>กรอบงบประมาณของปีนั้นๆ (บาท)</label>

                    <input
                        type="number"
                        name="yearly_budget"
                        step="0.01"
                        min="0"
                        value="<?= htmlspecialchars($disbursement['yearly_budget'] ?? '') ?>">

                </div>


                <!-- วันที่ต้องเบิกจ่าย -->
                <div class="form-group">

                    <label>วันที่ต้องส่งมอบ/เบิกจ่ายตามสัญญา</label>

                    <input
                        type="date"
                        name="contract_disbursement_date"
                        id="contract_disbursement_date"
                        value="<?= htmlspecialchars($disbursement['contract_disbursement_date'] ?? '') ?>">

                </div>


                <!-- วันที่ส่งเอกสาร -->
                <div class="form-group">

                    <label>วันส่งเอกสารขอเบิกเงินจริง</label>

                    <input
                        type="date"
                        name="payment_submission_date"
                        id="payment_submission_date"
                        value="<?= htmlspecialchars($disbursement['payment_submission_date'] ?? '') ?>">

                </div>


                <!-- เป็นไปตามงวดงาน -->
                <div class="form-group">

                    <label>เป็นไปตามงวดงานหรือไม่</label>

                    <input
                        type="text"
                        id="schedule_status"
                        value="<?= htmlspecialchars($scheduleText) ?>"
                        readonly>

                    <input
                        type="hidden"
                        name="is_on_schedule"
                        id="is_on_schedule"
                        value="<?= htmlspecialchars($isOnSchedule) ?>">

                </div>


                <!-- สถานะตรวจรับ -->
                <div class="form-group">

                    <label>สถานะการตรวจรับ</label>

                    <select name="inspection_status">

                        <option value="">-- เลือกสถานะ --</option>

                        <option
                            value="อยู่ระหว่างการตรวจรับ"
                            <?= $disbursement['inspection_status'] == 'อยู่ระหว่างการตรวจรับ' ? 'selected' : '' ?>>
                            อยู่ระหว่างการตรวจรับ
                        </option>

                        <option
                            value="ผ่านการตรวจรับ"
                            <?= $disbursement['inspection_status'] == 'ผ่านการตรวจรับ' ? 'selected' : '' ?>>
                            ผ่านการตรวจรับ
                        </option>

                        <option
                            value="ไม่ผ่านการตรวจรับ"
                            <?= $disbursement['inspection_status'] == 'ไม่ผ่านการตรวจรับ' ? 'selected' : '' ?>>
                            ไม่ผ่านการตรวจรับ
                        </option>

                        <option
                            value="อยู่ระหว่างการแก้ไข"
                            <?= $disbursement['inspection_status'] == 'อยู่ระหว่างการแก้ไข' ? 'selected' : '' ?>>
                            อยู่ระหว่างการแก้ไข
                        </option>

                    </select>

                </div>


                <!-- หมายเหตุ -->
                <div class="form-group">

                    <label>หมายเหตุ</label>

                    <textarea
                        name="notes"
                        rows="4"><?= htmlspecialchars($disbursement['notes'] ?? '') ?></textarea>

                </div>


            </div>


            <!-- ========================================
                 09. ปุ่มจัดการฟอร์ม
            ======================================== -->

            <div class="form-actions">

                <a href="index.php?page=yearly" class="btn btn-reset">
                    ยกเลิก
                </a>

                <button
                    type="submit"
                    name="update_disbursement"
                    class="btn-save">
                    บันทึกการแก้ไข
                </button>

            </div>

        </form>

    </div>

</section>