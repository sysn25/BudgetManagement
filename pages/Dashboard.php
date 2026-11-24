<?php

/**
 * Dashboard.php
 *
 * ตัวแปรจาก layout.php
 *
 * @var PDO $conn
 * @var int $perPage
 * @var int $currentPage
 * @var int $offset
 */


/* =========================================================
   01. ปีงบประมาณ
========================================================= */

// ปีงบประมาณล่าสุด
$stmt = $conn->prepare("
    SELECT MAX(fiscal_year)
    FROM projects
");
$stmt->execute();

$latestFiscalYear = $stmt->fetchColumn() ?: (date('Y') + 543);

// ปีงบประมาณที่เลือก
$fiscalYear = isset($_GET['fiscal_year'])
    ? (int) $_GET['fiscal_year']
    : (int) $latestFiscalYear;

// รายการปีงบประมาณทั้งหมด
$stmt = $conn->prepare("
    SELECT DISTINCT fiscal_year
    FROM projects
    WHERE fiscal_year IS NOT NULL
    ORDER BY fiscal_year DESC
");
$stmt->execute();

$fiscalYears = $stmt->fetchAll(PDO::FETCH_COLUMN);


/* =========================================================
   02. สรุปข้อมูลโครงการ
========================================================= */

// สรุปจำนวนโครงการและงบประมาณ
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

$totalProjects = (int) $projectData['total_projects'];
$totalBudgetRequest = (float) $projectData['total_budget_request'];
$totalAllocatedBudget = (float) $projectData['total_allocated_budget'];


// จำนวนโครงการทั้งหมดและโครงการที่สำเร็จ
$stmt = $conn->prepare("
    SELECT
        COUNT(p.project_id) AS total_projects,
        COALESCE(
            SUM(
                CASE
                    WHEN sp.project_status = 'จบโครงการ' THEN 1
                    ELSE 0
                END
            ),
            0
        ) AS completed_projects
    FROM projects p
    LEFT JOIN status_projects sp
        ON p.status_id = sp.status_id
    WHERE p.fiscal_year = :fiscal_year
");

$stmt->execute([
    ':fiscal_year' => $fiscalYear
]);

$projectStatusData = $stmt->fetch(PDO::FETCH_ASSOC);

$totalProjects = (int) $projectStatusData['total_projects'];
$completedProjects = (int) $projectStatusData['completed_projects'];


// จำนวนโครงการจำแนกตามสถานะ
$stmt = $conn->prepare("
    SELECT
        COALESCE(
            NULLIF(sp.project_status, ''),
            'ไม่ระบุสถานะ'
        ) AS project_status,
        COUNT(p.project_id) AS total
    FROM projects p
    LEFT JOIN status_projects sp
        ON p.status_id = sp.status_id
    WHERE p.fiscal_year = :fiscal_year
    GROUP BY
        COALESCE(
            NULLIF(sp.project_status, ''),
            'ไม่ระบุสถานะ'
        )
    ORDER BY total DESC
");

$stmt->execute([
    ':fiscal_year' => $fiscalYear
]);

$projectStatusDistribution = $stmt->fetchAll(PDO::FETCH_ASSOC);


/* =========================================================
   03. ข้อมูลการเบิกจ่าย
========================================================= */

// ค้นหาปีงบประมาณเบิกจ่ายล่าสุดที่ไม่เกินปีที่เลือก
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

if ($disbursementYear !== false && $disbursementYear !== null) {

    $disbursementYear = (int) $disbursementYear;

    // ยอดเบิกจ่ายจริง
    $stmt = $conn->prepare("
        SELECT COALESCE(SUM(actual_amount), 0)
        FROM yearly_disbursements
        WHERE payout_year = :payout_year
    ");

    $stmt->execute([
        ':payout_year' => $disbursementYear
    ]);

    $totalActualAmount = (float) $stmt->fetchColumn();


    // งบประมาณจัดสรร
    $stmt = $conn->prepare("
        SELECT COALESCE(SUM(allocated_budget), 0)
        FROM projects
        WHERE fiscal_year = :fiscal_year
    ");

    $stmt->execute([
        ':fiscal_year' => $disbursementYear
    ]);

    $disbursementAllocatedBudget = (float) $stmt->fetchColumn();
} else {

    $disbursementYear = null;
}


// คำนวณเปอร์เซ็นต์การเบิกจ่าย
$disbursementPercent = $disbursementAllocatedBudget > 0
    ? ($totalActualAmount / $disbursementAllocatedBudget) * 100
    : 0;


/* =========================================================
   04. เตรียมข้อมูลกราฟ
========================================================= */

// แปลงหน่วยเป็นล้านบาท
$totalBudgetRequestMillion = $totalBudgetRequest / 1000000;
$totalAllocatedBudgetMillion = $totalAllocatedBudget / 1000000;
$totalActualMillion = $totalActualAmount / 1000000;


// ฟังก์ชันจัดรูปแบบตัวเลข
$formatNumber = function ($number) {
    return number_format((float) $number, 2);
};


// ข้อมูลกราฟเปรียบเทียบงบประมาณ
$budgetChartData = [
    $totalBudgetRequest,
    $totalAllocatedBudget,
    $totalActualAmount
];

$budgetChartLabels = [
    'งบประมาณเสนอขอ',
    'งบประมาณจัดสรร',
    'เบิกจ่ายจริง'
];


// ข้อมูลกราฟเบิกจ่ายรายเดือน
$monthlyLabels = [];
$monthlyAmounts = [];

if ($disbursementYear !== null) {

    $stmt = $conn->prepare("
        SELECT
            YEAR(payment_submission_date) AS payment_year,
            MONTH(payment_submission_date) AS payment_month,
            COALESCE(SUM(actual_amount), 0) AS total_actual
        FROM yearly_disbursements
        WHERE payout_year = :payout_year
            AND payment_submission_date IS NOT NULL
            AND payment_submission_date <> '0000-00-00'
        GROUP BY
            YEAR(payment_submission_date),
            MONTH(payment_submission_date)
        ORDER BY
            payment_year ASC,
            payment_month ASC
    ");

    $stmt->execute([
        ':payout_year' => $disbursementYear
    ]);

    $monthlyData = $stmt->fetchAll(PDO::FETCH_ASSOC);


    // ชื่อเดือนภาษาไทย
    $thaiMonths = [
        1 => 'ม.ค.',
        2 => 'ก.พ.',
        3 => 'มี.ค.',
        4 => 'เม.ย.',
        5 => 'พ.ค.',
        6 => 'มิ.ย.',
        7 => 'ก.ค.',
        8 => 'ส.ค.',
        9 => 'ก.ย.',
        10 => 'ต.ค.',
        11 => 'พ.ย.',
        12 => 'ธ.ค.'
    ];


    // เตรียมข้อมูลสำหรับกราฟ
    foreach ($monthlyData as $row) {

        $month = (int) $row['payment_month'];
        $year = (int) $row['payment_year'];

        $monthlyLabels[] = ($thaiMonths[$month] ?? '') . ' ' . ($year + 543);
        $monthlyAmounts[] = (float) $row['total_actual'];
    }
}


/* =========================================================
   05. ตารางงบประมาณรายโครงการ
========================================================= */

// นับจำนวนโครงการ
$countStmt = $conn->prepare("
    SELECT COUNT(*)
    FROM projects
    WHERE fiscal_year = :fiscal_year
");

$countStmt->execute([
    ':fiscal_year' => $fiscalYear
]);

$totalItems = (int) $countStmt->fetchColumn();
$totalPages = (int) ceil($totalItems / $perPage);


// ตรวจสอบหน้าปัจจุบัน
if ($totalPages > 0 && $currentPage > $totalPages) {
    $currentPage = $totalPages;
}


// คำนวณตำแหน่งข้อมูล
$budgetOffset = ($currentPage - 1) * $perPage;


// ดึงข้อมูลงบประมาณรายโครงการ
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
    ) c
        ON p.project_id = c.project_id

    LEFT JOIN (
        SELECT
            project_id,
            SUM(balance_thb) AS returned_budget
        FROM returned_budgets
        GROUP BY project_id
    ) rb
        ON p.project_id = rb.project_id

    WHERE p.fiscal_year = :fiscal_year

    ORDER BY p.project_id ASC

    LIMIT :limit OFFSET :offset
");

$stmt->bindValue(':fiscal_year', $fiscalYear, PDO::PARAM_INT);
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $budgetOffset, PDO::PARAM_INT);

$stmt->execute();

$budgets = $stmt->fetchAll(PDO::FETCH_ASSOC);


/* =========================================================
   06. ข้อมูลแจ้งเตือนงวดงาน (ทุกปีงบประมาณ)
========================================================= */

$alertBaseSql = "
    SELECT
        yd.disbursement_id,
        yd.contract_no,
        yd.project_id,
        p.project_name,
        yd.payout_year,
        yd.period_no,
        yd.contract_disbursement_date,
        yd.payment_submission_date,
        yd.inspection_status,
        yd.is_on_schedule,

        CASE

            WHEN yd.inspection_status = 'ผ่านการตรวจรับ'
                THEN 'ตรวจรับแล้ว'

            WHEN yd.payment_submission_date IS NOT NULL
                AND yd.payment_submission_date <> '0000-00-00'
                AND yd.contract_disbursement_date IS NOT NULL
                AND yd.contract_disbursement_date <> '0000-00-00'
                AND yd.payment_submission_date > yd.contract_disbursement_date
                THEN 'ส่งงานล่าช้า'

            WHEN (
                yd.payment_submission_date IS NULL
                OR yd.payment_submission_date = '0000-00-00'
            )
                AND yd.contract_disbursement_date IS NOT NULL
                AND yd.contract_disbursement_date <> '0000-00-00'
                AND yd.contract_disbursement_date < CURDATE()
                THEN 'เกินกำหนด'

            WHEN (
                yd.payment_submission_date IS NULL
                OR yd.payment_submission_date = '0000-00-00'
            )
                AND yd.contract_disbursement_date IS NOT NULL
                AND yd.contract_disbursement_date <> '0000-00-00'
                AND yd.contract_disbursement_date BETWEEN
                    CURDATE()
                    AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
                THEN 'ใกล้ครบกำหนด'

            WHEN yd.payment_submission_date IS NOT NULL
                AND yd.payment_submission_date <> '0000-00-00'
                AND (
                    yd.inspection_status IS NULL
                    OR yd.inspection_status <> 'ผ่านการตรวจรับ'
                )
                THEN 'รอตรวจรับ'

            ELSE NULL

        END AS alert_status

    FROM yearly_disbursements yd

    LEFT JOIN projects p
        ON yd.project_id = p.project_id
";


/* =========================================================
   07. สรุปจำนวนสถานะแจ้งเตือนทุกปี
========================================================= */

// นับจำนวนรายการแยกตามสถานะ
$stmt = $conn->prepare("
    SELECT
        alert_status,
        COUNT(*) AS total
    FROM (
        $alertBaseSql
    ) AS alerts
    WHERE alert_status IS NOT NULL
    GROUP BY alert_status
");

$stmt->execute();

$alertStatusCounts = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);


// ค่าเริ่มต้นของสถานะแจ้งเตือน
$statusSummary = [
    'เกินกำหนด' => 0,
    'ใกล้ครบกำหนด' => 0,
    'ส่งงานล่าช้า' => 0,
    'รอตรวจรับ' => 0,
    'ตรวจรับแล้ว' => 0
];


// นำจำนวนข้อมูลมาใส่ในแต่ละสถานะ
foreach ($alertStatusCounts as $status => $total) {

    if (isset($statusSummary[$status])) {
        $statusSummary[$status] = (int) $total;
    }
}


// จำนวนรายการแจ้งเตือนทั้งหมด
$totalAlertStatus = array_sum($statusSummary);


/* =========================================================
   08. ตารางแจ้งเตือนและ Pagination ทุกปี
========================================================= */

// กำหนด Pagination
$alertPerPage = 10;
$alertCurrentPage = max(1, (int) ($_GET['alert_p'] ?? 1));


// นับจำนวนรายการแจ้งเตือนทั้งหมด
$countStmt = $conn->prepare("
    SELECT COUNT(*)
    FROM (
        $alertBaseSql
    ) AS alerts
    WHERE alert_status IS NOT NULL
");

$countStmt->execute();

$totalAlertItems = (int) $countStmt->fetchColumn();
$totalAlertPages = (int) ceil($totalAlertItems / $alertPerPage);


// ตรวจสอบหน้าปัจจุบัน
if ($totalAlertPages > 0 && $alertCurrentPage > $totalAlertPages) {
    $alertCurrentPage = $totalAlertPages;
}


// คำนวณตำแหน่งข้อมูล
$alertOffset = ($alertCurrentPage - 1) * $alertPerPage;


// ดึงรายการแจ้งเตือน
$stmt = $conn->prepare("
    SELECT *
    FROM (
        $alertBaseSql
    ) AS alerts

    WHERE alert_status IS NOT NULL

    ORDER BY
        CASE alert_status
            WHEN 'เกินกำหนด' THEN 1
            WHEN 'ส่งงานล่าช้า' THEN 2
            WHEN 'ใกล้ครบกำหนด' THEN 3
            WHEN 'รอตรวจรับ' THEN 4
            WHEN 'ตรวจรับแล้ว' THEN 5
            ELSE 6
        END ASC,

        contract_disbursement_date ASC

    LIMIT :limit OFFSET :offset
");

$stmt->bindValue(':limit', $alertPerPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $alertOffset, PDO::PARAM_INT);

$stmt->execute();

$workAlerts = $stmt->fetchAll(PDO::FETCH_ASSOC);


/* =========================================================
   09. ฟังก์ชัน Pagination และวันที่
========================================================= */

// URL สำหรับ Pagination แจ้งเตือน
if (!function_exists('alertPaginationUrl')) {

    function alertPaginationUrl($page)
    {
        $params = $_GET;
        $params['alert_p'] = $page;

        return '?' . http_build_query($params);
    }
}


// ฟังก์ชันจัดรูปแบบวันที่ พ.ศ.
$formatDate = function ($date) {

    if (empty($date) || $date === '0000-00-00') {
        return '-';
    }

    $timestamp = strtotime($date);

    if ($timestamp === false) {
        return '-';
    }

    return date('d/m/', $timestamp) . (date('Y', $timestamp) + 543);
};


/* =========================================================
   10. เตรียมข้อมูล JSON สำหรับ Chart.js
========================================================= */

// ฟังก์ชันแปลงข้อมูลเป็น JSON
$encodeChartData = function ($data) {

    return json_encode(
        $data,
        JSON_UNESCAPED_UNICODE
            | JSON_HEX_TAG
            | JSON_HEX_APOS
            | JSON_HEX_QUOT
            | JSON_HEX_AMP
    );
};


// JSON กราฟเปรียบเทียบงบประมาณ
$budgetChartJson = $encodeChartData($budgetChartData);
$budgetLabelsJson = $encodeChartData($budgetChartLabels);


// JSON กราฟเบิกจ่ายรายเดือน
$monthlyLabelsJson = $encodeChartData($monthlyLabels);
$monthlyAmountsJson = $encodeChartData($monthlyAmounts);


// JSON กราฟจำนวนโครงการและโครงการที่สำเร็จ
$projectStatusChartData = [
    $totalProjects,
    $completedProjects
];

$projectStatusChartLabels = [
    'โครงการทั้งหมด',
    'โครงการที่สำเร็จ'
];

$projectStatusChartJson = $encodeChartData($projectStatusChartData);
$projectStatusLabelsJson = $encodeChartData($projectStatusChartLabels);


// JSON กราฟสัดส่วนสถานะโครงการ
$projectStatusDistributionLabels = array_column(
    $projectStatusDistribution,
    'project_status'
);

$projectStatusDistributionData = array_map(
    'intval',
    array_column($projectStatusDistribution, 'total')
);

$projectStatusDistributionLabelsJson = $encodeChartData(
    $projectStatusDistributionLabels
);

$projectStatusDistributionDataJson = $encodeChartData(
    $projectStatusDistributionData
);

?>

<!-- =====================================================
     DASHBOARD CONTENT
===================================================== -->

<div class="dash-wrapper">

    <!-- Dashboard Header -->

    <div class="dash-header">

        <div>
            <h2>Dashboard</h2>
            <p>ภาพรวมโครงการและการบริหารงบประมาณ</p>
        </div>

        <form method="GET" action="index.php" class="dash-filter">

            <input type="hidden" name="page" value="dashboard">

            <label for="fiscal_year">ปีงบประมาณ</label>

            <select
                name="fiscal_year"
                id="fiscal_year"
                onchange="this.form.submit()">

                <?php foreach ($fiscalYears as $year): ?>

                    <option
                        value="<?= htmlspecialchars((string) $year) ?>"
                        <?= ((int) $year === $fiscalYear) ? 'selected' : '' ?>>

                        <?= htmlspecialchars((string) $year) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </form>

    </div>


    <!-- KPI Cards -->

    <section class="dash-kpis">

        <!-- จำนวนโครงการ -->

        <div class="dash-kpi">

            <div class="dash-kpi-top">
                โครงการทั้งหมด
                <span class="dash-kpi-icon dash-icon-blue">▦</span>
            </div>

            <div class="dash-kpi-value">
                <?= number_format($totalProjects) ?>
            </div>

            <div class="dash-kpi-note">
                โครงการในปีงบประมาณ <?= htmlspecialchars((string) $fiscalYear) ?>
            </div>

        </div>


        <!-- งบประมาณเสนอขอ -->

        <div class="dash-kpi">

            <div class="dash-kpi-top">
                งบประมาณที่เสนอขอ
                <span class="dash-kpi-icon dash-icon-gold">฿</span>
            </div>

            <div class="dash-kpi-value">
                <?= $formatNumber($totalBudgetRequestMillion) ?>
                <small>ล้านบาท</small>
            </div>

            <div class="dash-kpi-note">
                ยอดรวมงบประมาณที่เสนอขอ
            </div>

        </div>


        <!-- งบประมาณจัดสรร -->

        <div class="dash-kpi">

            <div class="dash-kpi-top">
                งบประมาณที่ได้รับจัดสรร
                <span class="dash-kpi-icon dash-icon-blue">▣</span>
            </div>

            <div class="dash-kpi-value">
                <?= $formatNumber($totalAllocatedBudgetMillion) ?>
                <small>ล้านบาท</small>
            </div>

            <div class="dash-kpi-note">
                ยอดรวมงบประมาณที่ได้รับจัดสรร
            </div>

        </div>


        <!-- ยอดเบิกจ่ายจริง -->

        <div class="dash-kpi">

            <div class="dash-kpi-top">
                เบิกจ่ายจริง
                <span class="dash-kpi-icon dash-icon-green">✓</span>
            </div>

            <div class="dash-kpi-value">
                <?= $formatNumber($totalActualMillion) ?>
                <small>ล้านบาท</small>
            </div>

            <div class="dash-kpi-note">

                เบิกจ่ายแล้ว
                <?= number_format($disbursementPercent, 2) ?>%

                <?php if ($disbursementYear !== null): ?>

                    <br>
                    ข้อมูลจากปีงบประมาณ <?= htmlspecialchars((string) $disbursementYear) ?>

                <?php else: ?>

                    <br>
                    ยังไม่มีข้อมูลเบิกจ่าย

                <?php endif; ?>

            </div>

        </div>

    </section>


    <!-- Charts -->

    <section>

        <div class="dash-chart-grid">

            <!-- กราฟเปรียบเทียบงบประมาณ -->

            <div class="dash-panel">

                <div class="dash-panel-header">

                    <div>
                        <h3>เปรียบเทียบงบประมาณ</h3>
                        <p>เปรียบเทียบงบเสนอขอ งบจัดสรร และยอดเบิกจ่าย</p>
                    </div>

                    <span class="dash-panel-tag">หน่วย: ล้านบาท</span>

                </div>

                <div class="dash-chart-container">
                    <canvas id="budgetChart"></canvas>
                </div>

                <div class="dash-chart-summary">

                    <span>งบประมาณคงเหลือจากการจัดสรรและเบิกจ่าย</span>

                    <strong>
                        <?= $formatNumber(
                            ($disbursementAllocatedBudget > 0
                                ? $disbursementAllocatedBudget
                                : $totalAllocatedBudget
                            ) - $totalActualAmount
                        ) ?>
                        ล้านบาท
                    </strong>

                </div>

            </div>


            <!-- กราฟแนวโน้มการเบิกจ่าย -->

            <div class="dash-panel">

                <div class="dash-panel-header">

                    <div>
                        <h3>แนวโน้มการเบิกจ่าย</h3>
                        <p>ยอดเบิกจ่ายจริงแยกตามเดือน</p>
                    </div>

                    <span class="dash-panel-tag">
                        <?= $disbursementYear !== null
                            ? htmlspecialchars((string) $disbursementYear)
                            : '-' ?>
                    </span>

                </div>

                <div class="dash-chart-container">
                    <canvas id="disbursementChart"></canvas>
                </div>

                <div class="dash-chart-summary">

                    <span>ยอดเบิกจ่ายรวม</span>

                    <strong>
                        <?= $formatNumber($totalActualMillion) ?> ล้านบาท
                    </strong>

                </div>

            </div>

            <!-- กราฟสัดส่วนสถานะโครงการ -->

        </div>


        <!-- กราฟสัดส่วนสถานะโครงการ -->

        <div class="dash-panel">

            <div class="dash-panel-header">

                <div>
                    <h3>สัดส่วนสถานะโครงการ</h3>
                    <p>แสดงจำนวนโครงการจำแนกตามสถานะ</p>
                </div>

                <span class="dash-panel-tag">
                    <?= htmlspecialchars((string) $fiscalYear) ?>
                </span>

            </div>

            <div class="dash-chart-container">
                <canvas id="projectStatusDistributionChart"></canvas>
            </div>

            <div class="dash-chart-summary">

                <span>จำนวนโครงการทั้งหมด</span>

                <strong>
                    <?= number_format(array_sum($projectStatusDistributionData)) ?>
                    โครงการ
                </strong>

            </div>

        </div>

    </section>


    <!-- Alert Status Summary -->

    <section class="dash-status-section">

        <div class="dash-section-heading">

            <div>
                <h3>สรุปสถานะงวดงาน</h3>
                <p>
                    จำนวน <?= number_format($totalAlertStatus) ?>
                    รายการจากทุกปีงบประมาณ
                </p>
            </div>

        </div>


        <div class="dash-status-grid">

            <!-- เกินกำหนด -->

            <div class="dash-status-card danger">

                <div class="dash-status-label">
                    <span class="dash-status-dot" style="background:#d45d5d"></span>
                    เกินกำหนด
                </div>

                <div class="dash-status-number">
                    <?= number_format($statusSummary['เกินกำหนด']) ?>
                </div>

            </div>


            <!-- ใกล้ครบกำหนด -->

            <div class="dash-status-card warning">

                <div class="dash-status-label">
                    <span class="dash-status-dot" style="background:#c59b45"></span>
                    ใกล้ครบกำหนด
                </div>

                <div class="dash-status-number">
                    <?= number_format($statusSummary['ใกล้ครบกำหนด']) ?>
                </div>

            </div>


            <!-- ส่งงานล่าช้า -->

            <div class="dash-status-card danger">

                <div class="dash-status-label">
                    <span class="dash-status-dot" style="background:#d45d5d"></span>
                    ส่งงานล่าช้า
                </div>

                <div class="dash-status-number">
                    <?= number_format($statusSummary['ส่งงานล่าช้า']) ?>
                </div>

            </div>


            <!-- รอตรวจรับ -->

            <div class="dash-status-card info">

                <div class="dash-status-label">
                    <span class="dash-status-dot" style="background:#3478b9"></span>
                    รอตรวจรับ
                </div>

                <div class="dash-status-number">
                    <?= number_format($statusSummary['รอตรวจรับ']) ?>
                </div>

            </div>


            <!-- ตรวจรับแล้ว -->

            <div class="dash-status-card success">

                <div class="dash-status-label">
                    <span class="dash-status-dot" style="background:#27966f"></span>
                    ตรวจรับแล้ว
                </div>

                <div class="dash-status-number">
                    <?= number_format($statusSummary['ตรวจรับแล้ว']) ?>
                </div>

            </div>

        </div>

    </section>


    <!-- Notification Table -->

    <section class="dash-panel dash-section">

        <div class="dash-section-heading">

            <div>
                <h3>แจ้งเตือนงวดงานและการตรวจรับ</h3>
                <p>
                    พบ <?= number_format($totalAlertItems) ?>
                    รายการที่ต้องติดตามจากทุกปีงบประมาณ
                </p>
            </div>

        </div>


        <!-- ตารางแจ้งเตือน -->

        <div class="dash-table-wrap">

            <table class="dash-table">

                <thead>
                    <tr>
                        <th>ชื่อโครงการ</th>
                        <th>เลขที่สัญญา</th>
                        <th>งวดที่</th>
                        <th>กำหนดส่ง</th>
                        <th>วันที่ส่งจริง</th>
                        <th>สถานะตรวจรับ</th>
                        <th>สถานะแจ้งเตือน</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($workAlerts)): ?>

                        <?php foreach ($workAlerts as $alert): ?>

                            <?php

                            // กำหนด CSS Class ตามสถานะแจ้งเตือน
                            $alertClasses = [
                                'เกินกำหนด' => 'danger',
                                'ส่งงานล่าช้า' => 'danger',
                                'ใกล้ครบกำหนด' => 'warning',
                                'รอตรวจรับ' => 'info',
                                'ตรวจรับแล้ว' => 'success'
                            ];

                            $alertClass = $alertClasses[$alert['alert_status']] ?? 'secondary';

                            // สถานะตรวจรับ
                            $inspectionStatus = $alert['inspection_status']
                                ?: 'ยังไม่มีข้อมูล';

                            ?>

                            <tr>

                                <td class="dash-project-name">
                                    <?= htmlspecialchars(
                                        (string) ($alert['project_name'] ?? '-')
                                    ) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        (string) ($alert['contract_no'] ?? '-')
                                    ) ?>
                                </td>

                                <td>
                                    งวด <?= (int) $alert['period_no'] ?>
                                </td>

                                <td>
                                    <?= $formatDate($alert['contract_disbursement_date']) ?>
                                </td>

                                <td>
                                    <?= $formatDate($alert['payment_submission_date']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars((string) $inspectionStatus) ?>
                                </td>

                                <td>
                                    <span class="dash-badge dash-badge-<?= $alertClass ?>">
                                        <?= htmlspecialchars((string) $alert['alert_status']) ?>
                                    </span>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="dash-empty">
                                ไม่มีรายการแจ้งเตือน
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>


        <!-- Pagination แจ้งเตือน -->

        <?php if ($totalAlertPages > 1): ?>

            <div class="dash-pagination">

                <div class="dash-pagination-info">
                    หน้า <?= $alertCurrentPage ?>
                    จาก <?= $totalAlertPages ?>
                </div>

                <div class="dash-pagination-links">

                    <?php if ($alertCurrentPage > 1): ?>

                        <a href="<?= htmlspecialchars(alertPaginationUrl($alertCurrentPage - 1)) ?>">
                            ก่อนหน้า
                        </a>

                    <?php endif; ?>


                    <?php for (
                        $i = max(1, $alertCurrentPage - 2);
                        $i <= min($totalAlertPages, $alertCurrentPage + 2);
                        $i++
                    ): ?>

                        <?php if ($i === $alertCurrentPage): ?>

                            <span class="active">
                                <?= $i ?>
                            </span>

                        <?php else: ?>

                            <a href="<?= htmlspecialchars(alertPaginationUrl($i)) ?>">
                                <?= $i ?>
                            </a>

                        <?php endif; ?>

                    <?php endfor; ?>


                    <?php if ($alertCurrentPage < $totalAlertPages): ?>

                        <a href="<?= htmlspecialchars(alertPaginationUrl($alertCurrentPage + 1)) ?>">
                            ถัดไป
                        </a>

                    <?php endif; ?>

                </div>

            </div>

        <?php endif; ?>

    </section>

</div>


<!-- =====================================================
     CHART.JS
===================================================== -->

<script>
    document.addEventListener('DOMContentLoaded', function() {

        /* -------------------------------------------------
           01. รูปแบบตัวเลขและการตั้งค่ากราฟ
        ------------------------------------------------- */

        // รูปแบบตัวเลขสกุลเงินบาท
        const currencyFormatter = new Intl.NumberFormat('th-TH', {
            style: 'currency',
            currency: 'THB',
            maximumFractionDigits: 0
        });


        // ตัวเลือกพื้นฐานของกราฟ
        const chartOptions = {

            responsive: true,
            maintainAspectRatio: false,

            plugins: {

                legend: {
                    display: false
                },

                tooltip: {

                    callbacks: {

                        label: function(context) {
                            return currencyFormatter.format(context.raw);
                        }

                    }

                }

            },

            scales: {

                y: {

                    beginAtZero: true,

                    ticks: {

                        callback: function(value) {
                            return (value / 1000000).toFixed(1) + ' ล.';
                        }

                    },

                    grid: {
                        color: '#edf1f5'
                    }

                },

                x: {

                    grid: {
                        display: false
                    }

                }

            }

        };


        /* -------------------------------------------------
           02. กราฟเปรียบเทียบงบประมาณ
        ------------------------------------------------- */

        const budgetCanvas = document.getElementById('budgetChart');

        if (budgetCanvas) {

            new Chart(budgetCanvas, {

                type: 'bar',

                data: {

                    labels: <?= $budgetLabelsJson ?: '[]' ?>,

                    datasets: [{

                        label: 'จำนวนเงิน (บาท)',

                        data: <?= $budgetChartJson ?: '[]' ?>,

                        backgroundColor: [
                            '#c59b45',
                            '#3478b9',
                            '#27966f'
                        ],

                        borderRadius: 6,
                        maxBarThickness: 55

                    }]

                },

                options: chartOptions

            });

        }


        /* -------------------------------------------------
           03. กราฟแนวโน้มการเบิกจ่ายรายเดือน
        ------------------------------------------------- */

        const disbursementCanvas = document.getElementById('disbursementChart');

        if (disbursementCanvas) {

            new Chart(disbursementCanvas, {

                type: 'line',

                data: {

                    labels: <?= $monthlyLabelsJson ?: '[]' ?>,

                    datasets: [{

                        label: 'ยอดเบิกจ่ายจริง',

                        data: <?= $monthlyAmountsJson ?: '[]' ?>,

                        borderColor: '#3478b9',
                        backgroundColor: 'rgba(52, 120, 185, 0.10)',

                        borderWidth: 2.5,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        pointBackgroundColor: '#3478b9',

                        fill: true,
                        tension: 0.35

                    }]

                },

                options: chartOptions

            });

        }


        /* -------------------------------------------------
           04. กราฟจำนวนโครงการและโครงการที่สำเร็จ
        ------------------------------------------------- */

        const projectStatusCanvas = document.getElementById('projectStatusChart');

        if (projectStatusCanvas) {

            new Chart(projectStatusCanvas, {

                type: 'bar',

                data: {

                    labels: <?= $projectStatusLabelsJson ?: '[]' ?>,

                    datasets: [{

                        label: 'จำนวนโครงการ',

                        data: <?= $projectStatusChartJson ?: '[]' ?>,

                        backgroundColor: [
                            '#3478b9',
                            '#27966f'
                        ],

                        borderRadius: 6,
                        maxBarThickness: 65

                    }]

                },

                options: {

                    responsive: true,
                    maintainAspectRatio: false,

                    plugins: {

                        legend: {
                            display: false
                        },

                        tooltip: {

                            callbacks: {

                                label: function(context) {

                                    return 'จำนวน ' +
                                        new Intl.NumberFormat('th-TH').format(context.raw) +
                                        ' โครงการ';

                                }

                            }

                        }

                    },

                    scales: {

                        y: {

                            beginAtZero: true,

                            ticks: {

                                precision: 0,
                                stepSize: 1,

                                callback: function(value) {
                                    return value + ' โครงการ';
                                }

                            },

                            grid: {
                                color: '#edf1f5'
                            }

                        },

                        x: {

                            grid: {
                                display: false
                            }

                        }

                    }

                }

            });

        }


        /* -------------------------------------------------
           05. กราฟสัดส่วนสถานะโครงการ
        ------------------------------------------------- */

        const projectStatusDistributionCanvas = document.getElementById(
            'projectStatusDistributionChart'
        );

        if (projectStatusDistributionCanvas) {

            new Chart(projectStatusDistributionCanvas, {

                type: 'doughnut',

                data: {

                    labels: <?= $projectStatusDistributionLabelsJson ?: '[]' ?>,

                    datasets: [{

                        label: 'จำนวนโครงการ',

                        data: <?= $projectStatusDistributionDataJson ?: '[]' ?>,

                        backgroundColor: [
                            '#3478b9',
                            '#27966f',
                            '#e5a83b',
                            '#d96b6b',
                            '#8b75bd',
                            '#5da6a6',
                            '#8492a6',
                            '#c28a65'
                        ],

                        borderWidth: 2,
                        borderColor: '#ffffff',
                        hoverOffset: 6

                    }]

                },

                options: {

                    responsive: true,
                    maintainAspectRatio: false,

                    plugins: {

                        legend: {

                            display: true,
                            position: 'bottom',

                            labels: {
                                usePointStyle: true,
                                padding: 18
                            }

                        },

                        tooltip: {

                            callbacks: {

                                label: function(context) {

                                    const total = context.dataset.data.reduce(
                                        (sum, value) => sum + value,
                                        0
                                    );

                                    const value = context.raw;

                                    const percentage = total > 0 ?
                                        ((value / total) * 100).toFixed(1) :
                                        0;

                                    return context.label + ': ' +
                                        new Intl.NumberFormat('th-TH').format(value) +
                                        ' โครงการ (' + percentage + '%)';

                                }

                            }

                        }

                    },

                    cutout: '65%'

                }

            });

        }

    });
</script>