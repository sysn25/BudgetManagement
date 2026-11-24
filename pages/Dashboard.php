<?php

/**
 * ตัวแปรจาก layout.php
 *
 * @var PDO $conn
 * @var int $perPage
 * @var int $currentPage
 * @var int $offset
 */

// ปีงบประมาณล่าสุด
$stmt = $conn->prepare("
    SELECT MAX(fiscal_year)
    FROM projects
");
$stmt->execute();

$latestFiscalYear = $stmt->fetchColumn();
$latestFiscalYear = $latestFiscalYear ?: (date('Y') + 543);

// รับปีงบประมาณจาก URL
$fiscalYear = isset($_GET['fiscal_year'])
    ? (int)$_GET['fiscal_year']
    : (int)$latestFiscalYear;

// รายการปีงบประมาณทั้งหมด
$stmt = $conn->prepare("
    SELECT DISTINCT fiscal_year
    FROM projects
    WHERE fiscal_year IS NOT NULL
    ORDER BY fiscal_year DESC
");
$stmt->execute();

$fiscalYears = $stmt->fetchAll(PDO::FETCH_COLUMN);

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

$totalProjects = (int)($projectData['total_projects'] ?? 0);
$totalBudgetRequest = (float)($projectData['total_budget_request'] ?? 0);
$totalAllocatedBudget = (float)($projectData['total_allocated_budget'] ?? 0);

// ค้นหาปีที่มีข้อมูลเบิกจ่ายล่าสุด
$stmt = $conn->prepare("
    SELECT MAX(payout_year)
    FROM yearly_disbursements
    WHERE payout_year <= :fiscal_year
");

$stmt->execute([
    ':fiscal_year' => $fiscalYear
]);

$disbursementYear = $stmt->fetchColumn();

// กำหนดค่าเริ่มต้น
$totalActualAmount = 0;
$disbursementAllocatedBudget = 0;

// ดึงข้อมูลเบิกจ่าย
if ($disbursementYear !== false && $disbursementYear !== null) {

    $disbursementYear = (int)$disbursementYear;

    // ยอดเบิกจ่ายจริง
    $stmt = $conn->prepare("
        SELECT COALESCE(SUM(actual_amount), 0)
        FROM yearly_disbursements
        WHERE payout_year = :payout_year
    ");

    $stmt->execute([
        ':payout_year' => $disbursementYear
    ]);

    $totalActualAmount = (float)$stmt->fetchColumn();

    // งบประมาณจัดสรรของปีที่เบิกจ่าย
    $stmt = $conn->prepare("
        SELECT COALESCE(SUM(allocated_budget), 0)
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

// เปอร์เซ็นต์เบิกจ่าย
$disbursementPercent = $disbursementAllocatedBudget > 0
    ? ($totalActualAmount / $disbursementAllocatedBudget) * 100
    : 0;

// แปลงหน่วยเป็นล้านบาท
$totalBudgetRequestMillion = $totalBudgetRequest / 1000000;
$totalAllocatedBudgetMillion = $totalAllocatedBudget / 1000000;
$totalActualMillion = $totalActualAmount / 1000000;

// รูปแบบตัวเลข
$formatMillion = function ($number) {
    return number_format($number, 2);
};

// จำนวนโครงการทั้งหมด
$countStmt = $conn->prepare("
    SELECT COUNT(*)
    FROM projects
");

$countStmt->execute();

$totalItems = (int)$countStmt->fetchColumn();

// จำนวนหน้าทั้งหมด
$totalPages = (int)ceil($totalItems / $perPage);

// ป้องกันเลขหน้าเกินจำนวนหน้าที่มี
if ($totalPages > 0 && $currentPage > $totalPages) {
    $currentPage = $totalPages;
}

// คำนวณ OFFSET
$offset = ($currentPage - 1) * $perPage;

$stmt = $conn->prepare("
    SELECT
        p.project_id,
        p.project_name,
        p.allocated_budget,

        COALESCE(c.contract_amount, 0) AS contract_amount,

        (
            p.allocated_budget - COALESCE(c.contract_amount, 0)
        ) AS remaining_budget,

        COALESCE(rb.returned_budget, 0) AS returned_budget

    FROM projects p

    LEFT JOIN (
        SELECT
            project_id,
            SUM(contract_amount) AS contract_amount
        FROM contracts
        GROUP BY project_id
    ) c ON p.project_id = c.project_id

    LEFT JOIN (
        SELECT
            project_id,
            SUM(balance_thb) AS returned_budget
        FROM returned_budgets
        GROUP BY project_id
    ) rb ON p.project_id = rb.project_id

    ORDER BY p.project_id ASC
    LIMIT :limit OFFSET :offset
");

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$budgets = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>


<!-- =====================================================
     7. Dashboard ภาพรวมโครงการ
===================================================== -->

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


    <!-- เลือกปีงบประมาณ -->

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
                        value="<?= htmlspecialchars((string)$year) ?>"
                        <?= ((int)$year === $fiscalYear) ? 'selected' : '' ?>>
                        <?= htmlspecialchars((string)$year) ?>
                    </option>
                <?php endforeach; ?>

            </select>

        </form>

    </div>


    <!-- KPI Cards -->

    <div class="kpis">

        <!-- 1. โครงการทั้งหมด -->

        <div class="card kpi">

            <div class="kpi-top">
                โครงการทั้งหมด
                <span class="kpi-icon">▦</span>
            </div>

            <div class="kpi-value" id="totalProjects">
                <?= number_format($totalProjects) ?>
            </div>

            <div class="kpi-foot">
                รายการโครงการในปีงบประมาณ
                <?= htmlspecialchars((string)$fiscalYear) ?>
            </div>

        </div>


        <!-- 2. งบประมาณที่เสนอขอ -->

        <div class="card kpi">

            <div class="kpi-top">
                งบประมาณที่เสนอขอ
                <span class="kpi-icon">▤</span>
            </div>

            <div class="kpi-value">
                ฿ <?= $formatMillion($totalBudgetRequestMillion) ?>
                <small style="font-size: 13px;">ล้าน</small>
            </div>

            <div class="kpi-foot">
                อ้างอิงฟิลด์ <b>budget_request</b>
            </div>

        </div>


        <!-- 3. งบประมาณที่ได้รับจัดสรร -->

        <div class="card kpi">

            <div class="kpi-top">
                งบประมาณที่ได้รับจัดสรร
                <span class="kpi-icon">▣</span>
            </div>

            <div class="kpi-value">
                ฿ <?= $formatMillion($totalAllocatedBudgetMillion) ?>
                <small style="font-size: 13px;">ล้าน</small>
            </div>

            <div class="kpi-foot">
                อ้างอิงฟิลด์ <b>allocated_budget</b>
            </div>

        </div>


        <!-- 4. เบิกจ่ายจริง -->

        <div class="card kpi">

            <div class="kpi-top">
                เบิกจ่ายจริง
                <span class="kpi-icon">✓</span>
            </div>

            <div class="kpi-value">
                ฿ <?= $formatMillion($totalActualMillion) ?>
                <small style="font-size: 13px;">ล้าน</small>
            </div>

            <div class="kpi-foot">

                คิดเป็น
                <b><?= number_format($disbursementPercent, 2) ?>%</b>
                ของงบจัดสรร

                <?php if ($disbursementYear !== null): ?>

                    <br>

                    <span style="font-size: 12px; color: #777;">
                        ข้อมูลเบิกจ่ายปีงบประมาณ
                        <?= htmlspecialchars((string)$disbursementYear) ?>
                    </span>

                    <?php if ($disbursementYear !== $fiscalYear): ?>
                        <br>
                        <span style="font-size: 12px; color: #d97706;">
                            ไม่มีข้อมูลปี <?= htmlspecialchars((string)$fiscalYear) ?>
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


<!-- =====================================================
     8. ตารางสรุปงบประมาณโครงการ
===================================================== -->

<section class="group-page">

    <div class="page-header">
        <div>
            <h2>สรุปงบประมาณโครงการ</h2>
            <p>แสดงงบประมาณจัดสรร วงเงินตามสัญญา และเงินส่งคืนคลัง</p>
        </div>
    </div>


    <div class="card group-table-card">

        <div class="section-heading">
            <div>
                <h3>รายละเอียดงบประมาณ</h3>
                <p>ข้อมูลสรุปแยกตามโครงการ</p>
            </div>
        </div>


        <div class="table-wrap">

            <table>

                <thead>
                    <tr>
                        <th>รหัสโครงการ</th>
                        <th>ชื่อโครงการ</th>
                        <th>งบประมาณจัดสรร</th>
                        <th>วงเงินตามสัญญา</th>
                        <th>เงินเหลือหลังทำสัญญา</th>
                        <th>ยอดเงินส่งคืนคลัง</th>
                    </tr>
                </thead>


                <tbody>

                    <?php if (!empty($budgets)): ?>

                        <?php foreach ($budgets as $budget): ?>

                            <tr>
                                <td>
                                    <?= htmlspecialchars((string)$budget['project_id']) ?>
                                </td>

                                <td class="project-name">
                                    <?= htmlspecialchars((string)$budget['project_name']) ?>
                                </td>

                                <td class="money">
                                    <?= number_format((float)$budget['allocated_budget'], 2) ?>
                                </td>

                                <td class="money">
                                    <?= number_format((float)$budget['contract_amount'], 2) ?>
                                </td>

                                <td class="money">
                                    <?= number_format((float)$budget['remaining_budget'], 2) ?>
                                </td>

                                <td class="money">
                                    <?= number_format((float)$budget['returned_budget'], 2) ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="empty-data">
                                ไม่พบข้อมูลโครงการ
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</section>