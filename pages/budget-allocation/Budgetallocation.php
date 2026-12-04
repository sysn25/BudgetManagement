<?php

/**
 * BudgetAllocation.php
 *
 * ตัวแปรจาก layout.php
 *
 * @var PDO $conn
 * @var int $perPage
 * @var int $currentPage
 * @var int $offset
 */


/* ========================================
   01. กำหนดค่า Pagination
======================================== */

// จำนวนรายการต่อหน้า
$perPage = 10;

// หน้าปัจจุบัน
$currentPage = max(1, (int)($_GET['p'] ?? 1));


/* ========================================
   02. รับค่าค้นหา
======================================== */

// รับคำค้นหา
$search = trim($_GET['search'] ?? '');

// จำกัดความยาวคำค้นหา
$search = mb_substr($search, 0, 100);


/* ========================================
   03. รับค่าตัวกรอง
======================================== */

// รับค่าตัวกรองสถานะการจัดสรร
$allocationStatus = $_GET['allocation'] ?? 'all';

// ตรวจสอบค่าที่อนุญาต
$allowedStatuses = [
    'all',
    'allocated',
    'not_allocated'
];

if (!in_array($allocationStatus, $allowedStatuses, true)) {
    $allocationStatus = 'all';
}


/* ========================================
   04. สร้างเงื่อนไข SQL
======================================== */

$whereConditions = [];

$params = [];


// ----------------------------------------
// 4.1 กรองสถานะการจัดสรร
// ----------------------------------------

if ($allocationStatus === 'allocated') {

    $whereConditions[] = "
        p.allocated_budget > 0
    ";
} elseif ($allocationStatus === 'not_allocated') {

    $whereConditions[] = "
        (
            p.allocated_budget IS NULL
            OR p.allocated_budget <= 0
        )
    ";
}


// ----------------------------------------
// 4.2 ค้นหาข้อมูลโครงการ
// ----------------------------------------

if ($search !== '') {

    $whereConditions[] = "
        (
            p.project_id LIKE :project_id

            OR p.project_name LIKE :project_name

            OR bt.budget_name LIKE :budget_name

            OR CAST(p.budget_type AS CHAR) LIKE :budget_type

            OR CAST(p.fiscal_year AS CHAR) LIKE :fiscal_year

            OR p.budget_source LIKE :budget_source

            OR p.notes LIKE :notes
        )
    ";

    $keyword = '%' . $search . '%';

    $params = [
        ':project_id'   => $keyword,
        ':project_name' => $keyword,
        ':budget_name'  => $keyword,
        ':budget_type'  => $keyword,
        ':fiscal_year'  => $keyword,
        ':budget_source' => $keyword,
        ':notes'        => $keyword
    ];
}


// ----------------------------------------
// 4.3 รวมเงื่อนไข WHERE
// ----------------------------------------

$whereSQL = '';

if (!empty($whereConditions)) {

    $whereSQL = 'WHERE ' . implode(
        ' AND ',
        $whereConditions
    );
}


/* ========================================
   05. นับจำนวนรายการทั้งหมด
======================================== */

$countStmt = $conn->prepare("

    SELECT COUNT(*)

    FROM projects p

    LEFT JOIN budget_types bt
        ON p.budget_type = bt.budget_type

    $whereSQL

");


foreach ($params as $key => $value) {

    $countStmt->bindValue(
        $key,
        $value,
        PDO::PARAM_STR
    );
}


$countStmt->execute();

$totalItems = (int)$countStmt->fetchColumn();


/* ========================================
   06. คำนวณ Pagination
======================================== */

// จำนวนหน้าทั้งหมด
$totalPages = (int)ceil($totalItems / $perPage);


// ป้องกันหน้าที่เกินจำนวนหน้าจริง
if ($totalPages > 0 && $currentPage > $totalPages) {

    $currentPage = $totalPages;
}


// กรณีไม่มีข้อมูล
if ($totalPages === 0) {

    $currentPage = 1;
}


// คำนวณตำแหน่งเริ่มต้น
$offset = ($currentPage - 1) * $perPage;


// คำนวณลำดับรายการ
$startItem = $totalItems > 0 ? $offset + 1 : 0;

$endItem = min(
    $offset + $perPage,
    $totalItems
);


/* ========================================
   07. ดึงข้อมูลการจัดสรรงบประมาณ
======================================== */

$stmt = $conn->prepare("

    SELECT

        p.project_id,

        p.project_name,

        p.budget_type,

        bt.budget_name,

        p.fiscal_year,

        p.budget_source,

        p.budget_request,

        p.allocated_budget,

        p.notes

    FROM projects p

    LEFT JOIN budget_types bt
        ON p.budget_type = bt.budget_type

    $whereSQL

    ORDER BY
        p.fiscal_year DESC,
        p.project_id ASC

    LIMIT :offset, :perPage

");


// Bind ค่าค้นหา
foreach ($params as $key => $value) {

    $stmt->bindValue(
        $key,
        $value,
        PDO::PARAM_STR
    );
}


// Bind Pagination
$stmt->bindValue(
    ':offset',
    $offset,
    PDO::PARAM_INT
);

$stmt->bindValue(
    ':perPage',
    $perPage,
    PDO::PARAM_INT
);


$stmt->execute();

$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);


// จำนวนรายการในหน้าปัจจุบัน
$totalProjects = count($projects);

?>


<!-- ========================================
     08. Page Header
======================================== -->

<section class="group-page" id="projects">

    <div class="page-header">

        <div>

            <h2>จัดสรรงบประมาณ</h2>

            <p>
                กำหนดข้อมูลการจัดสรรงบประมาณของโครงการ
            </p>

        </div>

        <div class="page-breadcrumb">
            การบริหารโครงการ / การจัดสรรงบประมาณ
        </div>

    </div>


    <!-- ========================================
         09. Budget Allocation Table Panel
    ======================================== -->

    <div class="card table-panel group-page">

        <!-- Panel Header -->

        <div class="panel-head">

            <div>

                <div class="panel-title">
                    การจัดสรรงบประมาณ
                </div>

                <div class="panel-sub">
                    ข้อมูลโครงการจากระบบบริหารโครงการและงบประมาณ
                </div>

            </div>


            <!-- Table Tools -->

            <div class="table-tools">


                <!-- Search and Filter Form -->

                <form
                    method="GET"
                    action="index.php"
                    class="table-tools">

                    <input
                        type="hidden"
                        name="page"
                        value="budgetallocation">


                    <!-- Allocation Filter -->

                    <select
                        class="search"
                        id="allocationFilter"
                        name="allocation"
                        onchange="this.form.submit()">

                        <option
                            value="all"
                            <?= $allocationStatus === 'all' ? 'selected' : '' ?>>
                            ทั้งหมด
                        </option>

                        <option
                            value="not_allocated"
                            <?= $allocationStatus === 'not_allocated' ? 'selected' : '' ?>>
                            ยังไม่จัดสรร
                        </option>

                        <option
                            value="allocated"
                            <?= $allocationStatus === 'allocated' ? 'selected' : '' ?>>
                            จัดสรรแล้ว
                        </option>

                    </select>


                    <!-- Search -->

                    <input
                        class="search"
                        type="text"
                        id="searchInput"
                        name="search"
                        value="<?= htmlspecialchars(
                                    $search,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                        placeholder="ค้นหาชื่อหรือรหัสโครงการ...">


                    <!-- Search Button -->

                    <button
                        type="submit"
                        class="btn-view">
                        ค้นหา
                    </button>


                    <!-- Clear Search -->

                    <?php if ($search !== ''): ?>

                        <a
                            href="index.php?page=budgetallocation&allocation=<?= urlencode($allocationStatus) ?>"
                            class="btn-view"
                            style="text-decoration:none;">
                            ล้างค้นหา
                        </a>

                    <?php endif; ?>


                </form>


                <!-- Total Items -->

                <span class="group-count">

                    <?= number_format($totalItems) ?> รายการ

                </span>


            </div>

        </div>


        <!-- Search Result Information -->

        <?php if ($search !== ''): ?>

            <div class="panel-sub" style="padding: 0 20px 12px;">

                ผลการค้นหา:

                <strong>
                    <?= htmlspecialchars(
                        $search,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </strong>

                พบ <?= number_format($totalItems) ?> รายการ

            </div>

        <?php endif; ?>


        <!-- ========================================
             10. Project Table
        ======================================== -->

        <div class="table-wrap">

            <table>

                <thead>

                    <tr>

                        <th>ลำดับ</th>

                        <th>รหัสโครงการ</th>

                        <th>ชื่อโครงการ</th>

                        <th>ประเภทงบประมาณ</th>

                        <th>ปีงบประมาณ</th>

                        <th>แหล่งที่มาของงบประมาณ</th>

                        <th>คำของบประมาณ (บาท)</th>

                        <th>งบประมาณที่ได้รับจัดสรร (บาท)</th>

                        <th>หมายเหตุ</th>

                        <th>จัดการ</th>

                    </tr>

                </thead>


                <tbody id="projectRows">


                    <?php if (!empty($projects)): ?>


                        <?php foreach ($projects as $index => $project): ?>


                            <tr>


                                <!-- ลำดับ -->

                                <td>
                                    <?= $index + 1 + $offset ?>
                                </td>


                                <!-- รหัสโครงการ -->

                                <td>

                                    <?= htmlspecialchars(
                                        $project['project_id'] ?? '-',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </td>


                                <!-- ชื่อโครงการ -->

                                <td>

                                    <?= htmlspecialchars(
                                        $project['project_name'] ?? '-',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </td>


                                <!-- ประเภทงบประมาณ -->

                                <td>

                                    <?= htmlspecialchars(
                                        $project['budget_name']
                                            ?? $project['budget_type']
                                            ?? '-',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </td>


                                <!-- ปีงบประมาณ -->

                                <td>

                                    <?= htmlspecialchars(
                                        $project['fiscal_year'] ?? '-',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </td>


                                <!-- แหล่งที่มาของงบประมาณ -->

                                <td>

                                    <?= htmlspecialchars(
                                        $project['budget_source'] ?? '-',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </td>


                                <!-- คำของบประมาณ -->

                                <td class="money">

                                    <?= number_format(
                                        (float)$project['budget_request'],
                                        2
                                    ) ?>

                                </td>


                                <!-- งบประมาณที่ได้รับจัดสรร -->

                                <td class="money">

                                    <?= number_format(
                                        (float)$project['allocated_budget'],
                                        2
                                    ) ?>

                                </td>


                                <!-- หมายเหตุ -->

                                <td>

                                    <?= htmlspecialchars(
                                        $project['notes'] ?? '-',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </td>


                                <!-- จัดการ -->

                                <td>

                                    <a
                                        href="index.php?page=editbudgetallocation&id=<?= urlencode(
                                                                                            $project['project_id']
                                                                                        ) ?>"
                                        class="btn btn-edit">
                                        จัดสรรงบ
                                    </a>

                                </td>


                            </tr>


                        <?php endforeach; ?>


                    <?php else: ?>


                        <!-- ไม่มีข้อมูล -->

                        <tr>

                            <td
                                colspan="10"
                                style="text-align:center; padding:30px;">

                                <?php if ($search !== ''): ?>

                                    ไม่พบข้อมูลที่ตรงกับคำค้นหา

                                <?php else: ?>

                                    ไม่พบข้อมูลการจัดสรรงบประมาณ

                                <?php endif; ?>

                            </td>

                        </tr>


                    <?php endif; ?>


                </tbody>

            </table>

        </div>


    </div>

</section>