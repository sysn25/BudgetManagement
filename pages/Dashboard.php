<?php

// 1. ดึงปีงบประมาณล่าสุด

$stmt = $conn->prepare("
    SELECT MAX(fiscal_year)
    FROM projects
");

$stmt->execute();

$latestFiscalYear = $stmt->fetchColumn();

$latestFiscalYear = $latestFiscalYear ?: (date('Y') + 543);

// 2. รับปีงบประมาณจาก URL

$fiscalYear = isset($_GET['fiscal_year'])
    ? (int)$_GET['fiscal_year']
    : (int)$latestFiscalYear;


// 3. ดึงรายการปีงบประมาณทั้งหมด

$stmt = $conn->prepare("
    SELECT DISTINCT fiscal_year
    FROM projects
    WHERE fiscal_year IS NOT NULL
    ORDER BY fiscal_year DESC
");

$stmt->execute();

$fiscalYears = $stmt->fetchAll(PDO::FETCH_COLUMN);

// 4. ดึงข้อมูลโครงการและงบประมาณ

$stmt = $conn->prepare("
    SELECT
        COUNT(project_id) AS total_projects,
        COALESCE(SUM(budget_request), 0) AS total_budget_request,
        COALESCE(SUM(allocated_budget), 0) AS total_allocated_budget
    FROM projects
    WHERE fiscal_year = :fiscal_year
");

$stmt->execute([
    ':fiscal_year' => $fiscalYear
]);

$projectData = $stmt->fetch(PDO::FETCH_ASSOC);


// กำหนดค่าข้อมูลโครงการ

$totalProjects = (int)($projectData['total_projects'] ?? 0);

$totalBudgetRequest = (float)($projectData['total_budget_request'] ?? 0);

$totalAllocatedBudget = (float)($projectData['total_allocated_budget'] ?? 0);


// 5. ค้นหาปีที่มีข้อมูลเบิกจ่ายล่าสุด

// ถ้าปีที่เลือกไม่มีข้อมูล จะค้นหาปีก่อนหน้าที่มีข้อมูล
// ตัวอย่าง เลือก 2570 แต่ไม่มีข้อมูล จะได้ปี 2569

$stmt = $conn->prepare("
    SELECT MAX(payout_year)
    FROM yearly_disbursements
    WHERE payout_year <= :fiscal_year
");

$stmt->execute([
    ':fiscal_year' => $fiscalYear
]);

$disbursementYear = $stmt->fetchColumn();


// 6. ดึงยอดเบิกจ่ายจริง

$totalActualAmount = 0;

$disbursementAllocatedBudget = 0;

if ($disbursementYear !== false && $disbursementYear !== null) {

    $disbursementYear = (int)$disbursementYear;

    // ดึงยอดเบิกจ่ายจริงของปีที่พบ
    $stmt = $conn->prepare("
        SELECT
            COALESCE(SUM(actual_amount), 0) AS total_actual_amount
        FROM yearly_disbursements
        WHERE payout_year = :payout_year
    ");

    $stmt->execute([
        ':payout_year' => $disbursementYear
    ]);

    $totalActualAmount = (float)$stmt->fetchColumn();


    // ดึงงบประมาณที่ได้รับจัดสรรของปีเดียวกับยอดเบิกจ่าย
    $stmt = $conn->prepare("
        SELECT
            COALESCE(SUM(allocated_budget), 0)
        FROM projects
        WHERE fiscal_year = :fiscal_year
    ");

    $stmt->execute([
        ':fiscal_year' => $disbursementYear
    ]);

    $disbursementAllocatedBudget = (float)$stmt->fetchColumn();
} else {

    $disbursementYear = null;
}

// 7. คำนวณเปอร์เซ็นต์เบิกจ่าย

$disbursementPercent = $disbursementAllocatedBudget > 0
    ? ($totalActualAmount / $disbursementAllocatedBudget) * 100
    : 0;

// 8. แปลงหน่วยเป็นล้านบาท

$totalBudgetRequestMillion = $totalBudgetRequest / 1000000;

$totalAllocatedBudgetMillion = $totalAllocatedBudget / 1000000;

$totalActualMillion = $totalActualAmount / 1000000;


$formatMillion = function ($number) {
    return number_format($number, 2);
};

?>
<section class="group-page">

    <div class="page-header">

        <div>
            <h2>Dashboard</h2>
            <p>ภาพรวมข้อมูลโครงการและงบประมาณ</p>
        </div>

        <div class="page-breadcrumb">
            Dashboard / ภาพรวม
        </div>

    </div>

    <!-- ==================================
             เลือกปีงบประมาณ
        =================================== -->

    <div class="card" style="padding: 20px; margin-bottom: 20px;">

        <form method="GET" action="index.php"
            style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">

            <input type="hidden" name="page" value="dashboard">

            <label for="fiscal_year">
                <strong>ปีงบประมาณ</strong>
            </label>

            <select
                name="fiscal_year"
                id="fiscal_year"
                onchange="this.form.submit()"
                style="padding: 9px 14px; border: 1px solid #ddd; border-radius: 6px;">

                <?php foreach ($fiscalYears as $year): ?>

                    <option
                        value="<?= htmlspecialchars($year) ?>"
                        <?= ((int)$year === $fiscalYear) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($year) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </form>

    </div>

    <div class="kpis ">

        <!-- การ์ด 1 โครงการทั้งหมด -->

        <div class="card kpi">

            <div class="kpi-top">
                โครงการทั้งหมด
                <span class="kpi-icon">▦</span>
            </div>

            <div class="kpi-value" id="totalProjects">
                <?= number_format($totalProjects) ?>
            </div>

            <div class="kpi-foot">
                รายการโครงการในปีงบประมาณ <?= htmlspecialchars($fiscalYear) ?>
            </div>

        </div>


        <!-- การ์ด 2 งบประมาณที่เสนอขอ -->

        <div class="card kpi">

            <div class="kpi-top">
                งบประมาณที่เสนอขอ
                <span class="kpi-icon">▤</span>
            </div>

            <div class="kpi-value">
                ฿ <?= $formatMillion($totalBudgetRequestMillion) ?>
                <small style="font-size:13px">ล้าน</small>
            </div>

            <div class="kpi-foot">
                อ้างอิงฟิลด์ <b>budget_request</b>
            </div>

        </div>


        <!-- การ์ด 3 งบประมาณที่ได้รับจัดสรร -->

        <div class="card kpi">

            <div class="kpi-top">
                งบประมาณที่ได้รับจัดสรร
                <span class="kpi-icon">▣</span>
            </div>

            <div class="kpi-value">
                ฿ <?= $formatMillion($totalAllocatedBudgetMillion) ?>
                <small style="font-size:13px">ล้าน</small>
            </div>

            <div class="kpi-foot">
                อ้างอิงฟิลด์ <b>allocated_budget</b>
            </div>

        </div>


        <!-- การ์ด 4 เบิกจ่ายจริง -->

        <div class="card kpi">

            <div class="kpi-top">
                เบิกจ่ายจริง
                <span class="kpi-icon">✓</span>
            </div>

            <div class="kpi-value">
                ฿ <?= $formatMillion($totalActualMillion) ?>
                <small style="font-size:13px">ล้าน</small>
            </div>

            <div class="kpi-foot">

                คิดเป็น
                <b><?= number_format($disbursementPercent, 2) ?>%</b>
                ของงบจัดสรร

                <?php if ($disbursementYear !== null): ?>

                    <br>

                    <span style="font-size: 12px; color: #777;">
                        ข้อมูลเบิกจ่ายปีงบประมาณ <?= htmlspecialchars($disbursementYear) ?>
                    </span>

                    <?php if ($disbursementYear !== $fiscalYear): ?>

                        <br>

                        <span style="font-size: 12px; color: #d97706;">
                            ไม่มีข้อมูลปี <?= htmlspecialchars($fiscalYear) ?>
                            จึงแสดงยอดจากปีก่อนหน้า
                        </span>

                    <?php endif; ?>

                <?php else: ?>

                    <br>

                    <span style="font-size: 12px; color: #d97706;">
                        ยังไม่มีข้อมูลเบิกจ่าย
                    </span>

                <?php endif; ?>

            </div>

        </div>

    </div>
</section>