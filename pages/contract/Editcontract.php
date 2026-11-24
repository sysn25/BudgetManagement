<?php

/**
 * ContractEdit.php
 *
 * ตัวแปรจาก layout.php
 *
 * @var PDO $conn
 */


// ========================================
// 01. รับค่าเลขที่สัญญา
// ========================================

$contract_no = $_GET['id'] ?? '';


// ========================================
// 02. ดึงข้อมูลสัญญา
// ========================================

$stmt = $conn->prepare("
    SELECT *
    FROM contracts
    WHERE contract_no = :contract_no
");

$stmt->execute([
    ':contract_no' => $contract_no
]);

$contract = $stmt->fetch(PDO::FETCH_ASSOC);


// ========================================
// 03. ตรวจสอบข้อมูลสัญญา
// ========================================

if (!$contract) {
    echo "<div class='alert-error'>ไม่พบข้อมูลสัญญา</div>";
    return;
}


// ========================================
// 04. ดึงข้อมูลโครงการสำหรับ Dropdown
// ========================================

$stmt = $conn->prepare("
    SELECT project_id, project_name
    FROM projects
    ORDER BY project_name ASC
");

$stmt->execute();

$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);


// ========================================
// 05. ดึงข้อมูลบริษัทสำหรับ Dropdown
// ========================================

$stmt = $conn->prepare("
    SELECT company_id, company_name
    FROM companies
    ORDER BY company_name ASC
");

$stmt->execute();

$companies = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!-- ========================================
     06. Page Header
======================================== -->

<section class="group-page">

    <div class="page-header">

        <div>
            <h2>แก้ไขข้อมูลสัญญา</h2>
            <p>แก้ไขข้อมูลสัญญาของโครงการ</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลโครงการ / สัญญา / แก้ไข
        </div>

    </div>


    <!-- ========================================
         07. Contract Form Card
    ======================================== -->

    <div class="card group-form-card">

        <div class="section-heading">

            <div>
                <h3>ข้อมูลสัญญา</h3>
                <p>แก้ไขรายละเอียดสัญญาที่ต้องการ</p>
            </div>

        </div>


        <!-- ========================================
             08. Contract Form
        ======================================== -->

        <form action="actions/contract/update.php" method="POST">

            <!-- เลขที่สัญญา -->
            <input
                type="hidden"
                name="contract_no"
                value="<?= htmlspecialchars($contract['contract_no']) ?>">

            <div class="form-grid">

                <!-- เลขที่สัญญา -->
                <div class="form-group">
                    <label>เลขที่สัญญา</label>

                    <input
                        type="text"
                        value="<?= htmlspecialchars($contract['contract_no']) ?>"
                        disabled>
                </div>


                <!-- โครงการ -->
                <div class="form-group">
                    <label>โครงการ</label>

                    <select name="project_id" required>
                        <option value="">-- เลือกโครงการ --</option>

                        <?php foreach ($projects as $project): ?>

                            <option
                                value="<?= htmlspecialchars($project['project_id']) ?>"
                                <?= $contract['project_id'] == $project['project_id'] ? 'selected' : '' ?>>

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
                        required
                        value="<?= htmlspecialchars($contract['contract_round']) ?>">
                </div>


                <!-- บริษัท -->
                <div class="form-group">
                    <label>ผู้รับจ้าง / คู่สัญญา</label>

                    <select name="company_id" required>
                        <option value="">-- เลือกบริษัท --</option>

                        <?php foreach ($companies as $company): ?>

                            <option
                                value="<?= htmlspecialchars($company['company_id']) ?>"
                                <?= $contract['company_id'] == $company['company_id'] ? 'selected' : '' ?>>

                                <?= htmlspecialchars($company['company_name']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>
                </div>


                <!-- วงเงินตามสัญญา -->
                <div class="form-group">
                    <label>วงเงินตามสัญญา</label>

                    <input
                        type="number"
                        name="contract_amount"
                        step="0.01"
                        min="0"
                        required
                        value="<?= htmlspecialchars($contract['contract_amount']) ?>">
                </div>


                <!-- วันลงนามสัญญา -->
                <div class="form-group">
                    <label>วันลงนามสัญญา</label>

                    <input
                        type="date"
                        name="signed_date"
                        value="<?= htmlspecialchars($contract['signed_date'] ?? '') ?>">
                </div>


                <!-- วันที่เริ่มต้นสัญญา -->
                <div class="form-group">
                    <label>วันที่เริ่มต้นสัญญา</label>

                    <input
                        type="date"
                        name="start_date"
                        value="<?= htmlspecialchars($contract['start_date'] ?? '') ?>">
                </div>


                <!-- วันที่สิ้นสุดสัญญา -->
                <div class="form-group">
                    <label>วันที่สิ้นสุดสัญญา</label>

                    <input
                        type="date"
                        name="end_date"
                        value="<?= htmlspecialchars($contract['end_date'] ?? '') ?>">
                </div>


                <!-- ระยะเวลาตามสัญญา -->
                <div class="form-group">
                    <label>ระยะเวลาตามสัญญา</label>

                    <input
                        type="text"
                        name="contract_duration"
                        maxlength="100"
                        value="<?= htmlspecialchars($contract['contract_duration'] ?? '') ?>">
                </div>


                <!-- ระยะเวลารับประกัน -->
                <div class="form-group">
                    <label>ระยะเวลารับประกันผลงาน</label>

                    <input
                        type="text"
                        name="warranty_period"
                        maxlength="100"
                        value="<?= htmlspecialchars($contract['warranty_period'] ?? '') ?>">
                </div>


                <!-- จำนวนงวดงาน -->
                <div class="form-group">
                    <label>จำนวนงวดงาน / เงิน</label>

                    <input
                        type="number"
                        name="payment_phases"
                        min="1"
                        required
                        value="<?= htmlspecialchars($contract['payment_phases']) ?>">
                </div>


                <!-- งบประมาณคงเหลือ -->
                <div class="form-group">
                    <label>งบคงเหลือหลังลงนามสัญญา</label>

                    <input
                        type="number"
                        name="remaining_budget"
                        step="0.01"
                        min="0"
                        value="<?= htmlspecialchars($contract['remaining_budget'] ?? '') ?>">
                </div>


                <!-- หมายเหตุ -->
                <div class="form-group">
                    <label>หมายเหตุ</label>

                    <textarea name="notes"><?= htmlspecialchars($contract['notes'] ?? '') ?></textarea>
                </div>

            </div>


            <!-- ========================================
                 09. Form Actions
            ======================================== -->

            <div class="form-actions">

                <a href="index.php?page=contract" class="btn btn-reset">
                    ยกเลิก
                </a>

                <button
                    type="submit"
                    name="update_contract"
                    class="btn-save">
                    บันทึกการแก้ไข
                </button>

            </div>

        </form>

    </div>

</section>