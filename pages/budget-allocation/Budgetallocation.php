<?php

/**
 * ตัวแปร Pagination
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
   02. รับค่าและตรวจสอบตัวกรอง
======================================== */

// รับค่าการกรองสถานะการจัดสรร
$allocationStatus = $_GET['allocation'] ?? 'all';

// ตรวจสอบค่าที่อนุญาต
if (!in_array($allocationStatus, ['all', 'allocated', 'not_allocated'], true)) {
    $allocationStatus = 'all';
}


/* ========================================
   03. กำหนดเงื่อนไขการกรองข้อมูล
======================================== */

$where = '';

if ($allocationStatus === 'allocated') {

    // แสดงโครงการที่ได้รับการจัดสรรแล้ว
    $where = "
        WHERE p.allocated_budget > 0
    ";
} elseif ($allocationStatus === 'not_allocated') {

    // แสดงโครงการที่ยังไม่ได้รับการจัดสรร
    $where = "
        WHERE p.allocated_budget IS NULL
        OR p.allocated_budget = 0
    ";
}


/* ========================================
   04. นับจำนวนรายการทั้งหมด
======================================== */

$countStmt = $conn->prepare("
    SELECT COUNT(*)
    FROM projects p
    $where
");

$countStmt->execute();

$totalItems = (int)$countStmt->fetchColumn();


/* ========================================
   05. คำนวณ Pagination
======================================== */

// จำนวนหน้าทั้งหมด
$totalPages = (int)ceil($totalItems / $perPage);

// ป้องกันกรณีระบุหน้าที่เกินจำนวนหน้าจริง
if ($totalPages > 0 && $currentPage > $totalPages) {
    $currentPage = $totalPages;
}

// คำนวณตำแหน่งเริ่มต้น
$offset = ($currentPage - 1) * $perPage;

// คำนวณลำดับรายการ
$startItem = $totalItems > 0 ? $offset + 1 : 0;
$endItem = min($offset + $perPage, $totalItems);


/* ========================================
   06. ดึงข้อมูลการจัดสรรงบประมาณ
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

    $where

    ORDER BY
        p.fiscal_year DESC,
        p.project_id ASC

    LIMIT :offset, :perPage
");

$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->bindValue(':perPage', $perPage, PDO::PARAM_INT);

$stmt->execute();

$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

// จำนวนรายการในหน้าปัจจุบัน
$totalProjects = count($projects);

?>


<!-- ========================================
     07. Page Header
======================================== -->

<section class="group-page" id="projects">

    <div class="page-header">

        <div>
            <h2>จัดสรรงบประมาณ</h2>
            <p>กำหนดข้อมูลการจัดสรรงบประมาณของโครงการ</p>
        </div>

        <div class="page-breadcrumb">
            การบริหารโครงการ / การจัดสรรงบประมาณ
        </div>

    </div>


    <!-- ========================================
         08. Budget Allocation Table Panel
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

                <!-- ตัวกรองสถานะการจัดสรร -->
                <select
                    class="search"
                    id="allocationFilter"
                    onchange="changeAllocationFilter()">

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


                <!-- ช่องค้นหา -->
                <input
                    class="search"
                    id="searchInput"
                    placeholder="ค้นหาชื่อหรือรหัสโครงการ..."
                    oninput="filterTable()">


                <!-- จำนวนรายการทั้งหมด -->
                <span class="group-count">
                    <?= number_format($totalItems) ?> รายการ
                </span>

            </div>

        </div>


        <!-- ========================================
             09. Project Table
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

                    <?php if ($totalProjects > 0): ?>

                        <?php foreach ($projects as $index => $project): ?>

                            <tr>

                                <!-- ลำดับ -->
                                <td>
                                    <?= $index + 1 + $offset ?>
                                </td>


                                <!-- รหัสโครงการ -->
                                <td>
                                    <?= htmlspecialchars($project['project_id']) ?>
                                </td>


                                <!-- ชื่อโครงการ -->
                                <td>
                                    <?= htmlspecialchars($project['project_name']) ?>
                                </td>


                                <!-- ประเภทงบประมาณ -->
                                <td>
                                    <?= htmlspecialchars(
                                        $project['budget_name'] ?? $project['budget_type'] ?? '-'
                                    ) ?>
                                </td>


                                <!-- ปีงบประมาณ -->
                                <td>
                                    <?= htmlspecialchars($project['fiscal_year'] ?? '-') ?>
                                </td>


                                <!-- แหล่งที่มาของงบประมาณ -->
                                <td>
                                    <?= htmlspecialchars($project['budget_source'] ?? '-') ?>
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
                                    <?= htmlspecialchars($project['notes'] ?? '-') ?>
                                </td>


                                <!-- จัดการ -->
                                <td>
                                    <a
                                        href="index.php?page=editbudgetallocation&id=<?= urlencode($project['project_id']) ?>"
                                        class="btn btn-edit">
                                        จัดสรรงบ
                                    </a>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <!-- ไม่มีข้อมูล -->
                        <tr>
                            <td colspan="10" style="text-align:center;">
                                ไม่พบข้อมูลการจัดสรรงบประมาณ
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</section>