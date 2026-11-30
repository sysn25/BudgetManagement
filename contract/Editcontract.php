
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
// 04. ดึงข้อมูลโครงการพร้อมปีงบประมาณ
// ========================================

$stmt = $conn->prepare("
    SELECT
        project_id,
        project_name,
        fiscal_year
    FROM projects
    ORDER BY fiscal_year DESC, project_name ASC
");

$stmt->execute();

$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);


// ========================================
// 05. ดึงปีงบประมาณทั้งหมด
// ========================================

$stmt = $conn->prepare("
    SELECT DISTINCT fiscal_year
    FROM projects
    WHERE fiscal_year IS NOT NULL
    ORDER BY fiscal_year DESC
");

$stmt->execute();

$fiscalYears = $stmt->fetchAll(PDO::FETCH_COLUMN);


// ========================================
// 06. หาปีงบประมาณของโครงการเดิม
// ========================================

$selectedProjectYear = '';

foreach ($projects as $project) {

    if ($project['project_id'] == $contract['project_id']) {

        $selectedProjectYear = $project['fiscal_year'];
        break;
    }
}


// ========================================
// 07. ดึงข้อมูลบริษัทสำหรับ Dropdown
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
     08. Page Header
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
         09. Contract Form Card
    ======================================== -->

    <div class="card group-form-card">

        <div class="section-heading">

            <div>
                <h3>ข้อมูลสัญญา</h3>
                <p>แก้ไขรายละเอียดสัญญาที่ต้องการ</p>
            </div>

        </div>


        <!-- ========================================
             10. Contract Form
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


                <!-- ปีงบประมาณของโครงการ -->
                <div class="form-group">

                    <label>ปีงบประมาณของโครงการ</label>

                    <select
                        id="filter_fiscal_year"
                        required>

                        <option value="">-- เลือกปีงบประมาณ --</option>

                        <?php foreach ($fiscalYears as $year): ?>

                            <option
                                value="<?= htmlspecialchars($year) ?>"
                                <?= (string)$selectedProjectYear === (string)$year ? 'selected' : '' ?>>

                                <?= htmlspecialchars($year) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- โครงการ -->
                <div class="form-group">

                    <label>โครงการ</label>

                    <select
                        name="project_id"
                        id="project_id"
                        required>

                        <option value="">-- เลือกโครงการ --</option>

                        <?php foreach ($projects as $project): ?>

                            <option
                                value="<?= htmlspecialchars($project['project_id']) ?>"
                                data-year="<?= htmlspecialchars($project['fiscal_year'] ?? '') ?>"
                                <?= $contract['project_id'] == $project['project_id'] ? 'selected' : '' ?>>

                                <?= htmlspecialchars(
                                    $project['project_id'] . ' - ' . $project['project_name']
                                ) ?>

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
                 11. Form Actions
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


<!-- ========================================
     12. Filter Projects by Fiscal Year
======================================== -->

<script>

document.addEventListener('DOMContentLoaded', function () {

    const yearSelect = document.getElementById('filter_fiscal_year');
    const projectSelect = document.getElementById('project_id');

    // เก็บตัวเลือกโครงการทั้งหมด
    const allProjectOptions = Array.from(projectSelect.options).slice(1);

    // เก็บ project_id เดิม
    const originalProjectId = projectSelect.value;


    function filterProjects(isInitial = false) {

        const selectedYear = yearSelect.value;

        // ล้างตัวเลือกโครงการเดิม
        projectSelect.innerHTML = '';

        // เพิ่มตัวเลือกเริ่มต้น
        const defaultOption = document.createElement('option');

        defaultOption.value = '';
        defaultOption.textContent = '-- เลือกโครงการ --';

        projectSelect.appendChild(defaultOption);


        // กรองโครงการตามปีงบประมาณ
        const filteredProjects = allProjectOptions.filter(function (option) {

            return option.dataset.year === selectedYear;

        });


        // เพิ่มโครงการที่ตรงกับปีที่เลือก
        filteredProjects.forEach(function (option) {

            projectSelect.appendChild(option.cloneNode(true));

        });


        // เลือกโครงการเดิมเมื่อเปิดหน้าแก้ไขครั้งแรก
        if (isInitial && originalProjectId !== '') {

            projectSelect.value = originalProjectId;

        } else {

            projectSelect.value = '';

        }


        // หากไม่มีโครงการในปีที่เลือก
        if (selectedYear === '' || filteredProjects.length === 0) {

            projectSelect.value = '';

        }

    }


    // กรองโครงการเมื่อเปิดหน้า
    filterProjects(true);


    // กรองใหม่เมื่อเปลี่ยนปีงบประมาณ
    yearSelect.addEventListener('change', function () {

        filterProjects(false);

    });

});

</script>
