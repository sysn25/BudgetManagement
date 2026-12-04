<?php

/**
 * ProjectDetail.php
 *
 * ตัวแปรจาก layout.php
 *
 * @var PDO $conn
 * @var int $perPage
 * @var int $currentPage
 * @var int $offset
 */


/* =========================================================
   01. ฟังก์ชันช่วยจัดการข้อมูล
========================================================= */

// ป้องกัน HTML Injection
$e = static function ($value) {

    return htmlspecialchars(
        (string) ($value ?? '-'),
        ENT_QUOTES,
        'UTF-8'
    );
};


// จัดรูปแบบวันที่
$formatDate = static function ($date) {

    if (empty($date)) {
        return '-';
    }

    return date('d/m/Y', strtotime($date));
};


/* =========================================================
   02. รับค่าค้นหา
========================================================= */

// รับคำค้นหา
$search = trim($_GET['search'] ?? '');


// จำกัดความยาวคำค้นหา
$search = mb_substr($search, 0, 100);


/* =========================================================
   03. ตัวกรองสถานะการจัดสรร
========================================================= */

// รับค่าตัวกรอง
$allocationStatus = $_GET['allocation_status'] ?? 'all';


// สถานะที่อนุญาต
$allowedStatuses = [
    'all',
    'allocated',
    'not_allocated'
];


// ตรวจสอบค่าตัวกรอง
if (!in_array($allocationStatus, $allowedStatuses, true)) {

    $allocationStatus = 'all';
}


/* =========================================================
   04. สร้างเงื่อนไข SQL
========================================================= */

// เก็บเงื่อนไข WHERE
$whereConditions = [];


// เก็บค่าพารามิเตอร์ SQL
$params = [];


// -----------------------------------------
// 4.1 กรองสถานะการจัดสรร
// -----------------------------------------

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


// -----------------------------------------
// 4.2 ค้นหาข้อมูลโครงการ
// -----------------------------------------

if ($search !== '') {

    $whereConditions[] = "
        (
            p.project_id LIKE :search_id

            OR p.project_name LIKE :search_name

            OR CAST(p.fiscal_year AS CHAR) LIKE :search_year

            OR g.project_group_name LIKE :search_group
        )
    ";

    $keyword = '%' . $search . '%';

    $params[':search_id'] = $keyword;

    $params[':search_name'] = $keyword;

    $params[':search_year'] = $keyword;

    $params[':search_group'] = $keyword;
}


// -----------------------------------------
// 4.3 รวม WHERE
// -----------------------------------------

$whereSQL = '';

if (!empty($whereConditions)) {

    $whereSQL = 'WHERE ' . implode(
        ' AND ',
        $whereConditions
    );
}


/* =========================================================
   05. นับจำนวนโครงการ
========================================================= */

$countStmt = $conn->prepare("
    SELECT COUNT(*)

    FROM projects p

    LEFT JOIN group_project g
        ON p.project_group_id = g.project_group_id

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


$totalItems = (int) $countStmt->fetchColumn();

$totalProjects = $totalItems;


/* =========================================================
   06. Pagination
========================================================= */

// คำนวณจำนวนหน้า
$totalPages = (int) ceil($totalItems / $perPage);


// ตรวจสอบหน้าปัจจุบัน
if ($totalPages > 0 && $currentPage > $totalPages) {

    $currentPage = $totalPages;
}


// กรณีไม่มีข้อมูล
if ($totalPages === 0) {

    $currentPage = 1;
}


// คำนวณตำแหน่งข้อมูล
$offset = ($currentPage - 1) * $perPage;


/* =========================================================
   07. ดึงข้อมูลโครงการ
========================================================= */

$stmt = $conn->prepare("
    SELECT

        p.project_id,

        p.project_name,

        p.fiscal_year,

        p.project_group_id,

        g.project_group_name,

        p.resp_group_id,

        r.resp_group_name,

        p.budget_request,

        p.allocated_budget,

        p.plan_id,

        w.plan_name,

        p.budget_type,

        bt.budget_name,

        p.imple_method_id,

        im.imple_method_name,

        p.notes,

        p.created_at,

        p.status_id,

        s.project_status

    FROM projects p

    LEFT JOIN group_project g
        ON p.project_group_id = g.project_group_id

    LEFT JOIN resp_groups r
        ON p.resp_group_id = r.resp_group_id

    LEFT JOIN work_plans w
        ON p.plan_id = w.plan_id

    LEFT JOIN budget_types bt
        ON p.budget_type = bt.budget_type

    LEFT JOIN imple_methods im
        ON p.imple_method_id = im.imple_method_id

    LEFT JOIN status_projects s
        ON p.status_id = s.status_id

    $whereSQL

    ORDER BY p.project_id ASC

    LIMIT :limit OFFSET :offset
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
    ':limit',
    (int) $perPage,
    PDO::PARAM_INT
);

$stmt->bindValue(
    ':offset',
    (int) $offset,
    PDO::PARAM_INT
);


$stmt->execute();

$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);


/* =========================================================
   08. ฟังก์ชันสถานะการจัดสรร
========================================================= */

$getAllocationStatus = static function ($budget) {

    if ((float) $budget > 0) {

        return [
            'text' => 'ได้รับจัดสรรแล้ว',
            'class' => 'status-success'
        ];
    }

    return [
        'text' => 'ยังไม่ได้รับจัดสรร',
        'class' => 'status-warning'
    ];
};

?>

<!-- =====================================================
     PROJECT DETAIL CONTENT
===================================================== -->

<div class="group-page" id="projects">

    <!-- Page Header -->

    <div class="page-header">

        <div>
            <h2>โครงการที่ได้รับจัดสรรงบประมาณ</h2>

            <p>
                แสดงรายละเอียดโครงการและงบประมาณที่ได้รับจัดสรร
            </p>
        </div>

        <div class="page-breadcrumb">
            การบริหารโครงการ / โครงการที่ได้รับจัดสรร
        </div>

    </div>


    <!-- Project Table -->

    <div class="card table-panel group-page">

        <!-- Panel Header -->

        <div class="panel-head">

            <div>

                <div class="panel-title">
                    รายการโครงการ
                </div>

                <div class="panel-sub">
                    ข้อมูลโครงการและสถานะการได้รับจัดสรรงบประมาณ
                </div>

            </div>


            <!-- Table Tools -->

            <div class="table-tools">

                <!-- Search and Filter Form -->

                <form
                    method="GET"
                    action="index.php"
                    class="table-tools">

                    <!-- Allocation Filter -->

                    <select
                        name="allocation_status"
                        class="search"
                        onchange="this.form.submit()">

                        <option
                            value="all"
                            <?= $allocationStatus === 'all' ? 'selected' : '' ?>>
                            ทั้งหมด
                        </option>

                        <option
                            value="allocated"
                            <?= $allocationStatus === 'allocated' ? 'selected' : '' ?>>
                            ได้รับจัดสรรแล้ว
                        </option>

                        <option
                            value="not_allocated"
                            <?= $allocationStatus === 'not_allocated' ? 'selected' : '' ?>>
                            ยังไม่ได้รับจัดสรร
                        </option>

                    </select>

                    <!-- กำหนดหน้า -->
                    <input
                        type="hidden"
                        name="page"
                        value="projectview">


                    <!-- Search -->

                    <div class="search-box">

                        <input
                            class="search"
                            type="text"
                            name="search"
                            id="searchInput"
                            value="<?= $e($search) ?>"
                            placeholder="ค้นหารหัส ชื่อโครงการ ปีงบประมาณ...">

                    </div>


                    <!-- Search Button -->

                    <button
                        type="submit"
                        class="btn-view">
                        ค้นหา
                    </button>


                    <!-- Clear Search -->

                    <?php if ($search !== ''): ?>

                        <a
                            href="index.php?page=projectview&allocation_status=<?= urlencode($allocationStatus) ?>"
                            class="btn-view"
                            style="text-decoration:none;">
                            ล้างค้นหา
                        </a>

                    <?php endif; ?>





                </form>


                <!-- Total Projects -->

                <span class="group-count">

                    <?= number_format($totalProjects) ?> รายการ

                </span>

            </div>

        </div>


        <!-- Search Information -->

        <?php if ($search !== ''): ?>

            <div class="panel-sub" style="padding: 0 20px 12px;">

                ผลการค้นหา:
                <strong><?= $e($search) ?></strong>

                พบ <?= number_format($totalProjects) ?> รายการ

            </div>

        <?php endif; ?>


        <!-- Project Table -->

        <div class="table-wrap">

            <table>

                <thead>

                    <tr>

                        <th>รหัสโครงการ</th>

                        <th>ชื่อโครงการ</th>

                        <th>ปีงบประมาณ</th>

                        <th>กลุ่มโครงการ</th>

                        <th>งบประมาณที่ได้รับจัดสรร</th>

                        <th>สถานะการจัดสรร</th>

                        <th>รายละเอียด</th>

                    </tr>

                </thead>


                <tbody id="projectRows">

                    <?php if (!empty($projects)): ?>

                        <?php foreach ($projects as $project): ?>

                            <?php

                            $modalId = 'projectModal_' . md5(
                                $project['project_id']
                            );

                            $allocation = $getAllocationStatus(
                                $project['allocated_budget']
                            );

                            ?>

                            <tr>

                                <td>
                                    <?= $e($project['project_id']) ?>
                                </td>


                                <td class="project-name">
                                    <?= $e($project['project_name']) ?>
                                </td>


                                <td>
                                    <?= $e($project['fiscal_year']) ?>
                                </td>


                                <td>
                                    <?= $e($project['project_group_name']) ?>
                                </td>


                                <td class="money">

                                    <?= number_format(
                                        (float) $project['allocated_budget'],
                                        2
                                    ) ?>

                                </td>


                                <td>

                                    <span class="schedule-status <?= $allocation['class'] ?>">

                                        <?= $e($allocation['text']) ?>

                                    </span>

                                </td>


                                <td>

                                    <button
                                        type="button"
                                        class="btn-view"
                                        onclick="openProjectModal('<?= $modalId ?>')">
                                        ดูรายละเอียด
                                    </button>

                                </td>

                            </tr>

                        <?php endforeach; ?>


                    <?php else: ?>

                        <tr>

                            <td
                                colspan="7"
                                style="text-align:center; padding:30px;">

                                <?php if ($search !== ''): ?>

                                    ไม่พบข้อมูลที่ตรงกับคำค้นหา

                                <?php else: ?>

                                    ไม่พบข้อมูลโครงการตามเงื่อนไขที่เลือก

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>


        <!-- =================================================
             PROJECT DETAIL MODALS
        ================================================== -->

        <?php foreach ($projects as $project): ?>

            <?php

            $modalId = 'projectModal_' . md5(
                $project['project_id']
            );

            $allocation = $getAllocationStatus(
                $project['allocated_budget']
            );

            ?>


            <div
                class="disbursement-modal"
                id="<?= $modalId ?>"
                onclick="closeProjectModal(event, '<?= $modalId ?>')">

                <div
                    class="disbursement-modal-content"
                    onclick="event.stopPropagation()">


                    <!-- Modal Header -->

                    <div class="disbursement-modal-header">

                        <div>

                            <h3>รายละเอียดโครงการ</h3>

                            <small>
                                รหัสโครงการ:
                                <?= $e($project['project_id']) ?>
                            </small>

                        </div>


                        <button
                            type="button"
                            class="disbursement-modal-close"
                            onclick="closeProjectModal(null, '<?= $modalId ?>')">
                            &times;
                        </button>

                    </div>


                    <!-- 1. General Information -->

                    <div class="disbursement-detail-section">

                        <h4>1. ข้อมูลทั่วไป</h4>

                        <div class="disbursement-detail-grid">


                            <div class="disbursement-detail-item">

                                <span class="disbursement-detail-label">
                                    รหัสโครงการ
                                </span>

                                <span class="disbursement-detail-value">
                                    <?= $e($project['project_id']) ?>
                                </span>

                            </div>


                            <div class="disbursement-detail-item">

                                <span class="disbursement-detail-label">
                                    ปีงบประมาณ
                                </span>

                                <span class="disbursement-detail-value">
                                    <?= $e($project['fiscal_year']) ?>
                                </span>

                            </div>


                            <div class="disbursement-detail-item full">

                                <span class="disbursement-detail-label">
                                    ชื่อโครงการ
                                </span>

                                <span class="disbursement-detail-value">
                                    <?= $e($project['project_name']) ?>
                                </span>

                            </div>


                            <div class="disbursement-detail-item">

                                <span class="disbursement-detail-label">
                                    กลุ่มโครงการ
                                </span>

                                <span class="disbursement-detail-value">
                                    <?= $e($project['project_group_name']) ?>
                                </span>

                            </div>


                            <div class="disbursement-detail-item">

                                <span class="disbursement-detail-label">
                                    กลุ่มผู้รับผิดชอบโครงการ
                                </span>

                                <span class="disbursement-detail-value">
                                    <?= $e($project['resp_group_name']) ?>
                                </span>

                            </div>


                        </div>

                    </div>


                    <!-- 2. Budget Information -->

                    <div class="disbursement-detail-section">

                        <h4>2. ข้อมูลการของบประมาณและการจัดสรร</h4>

                        <div class="disbursement-detail-grid">


                            <div class="disbursement-detail-item">

                                <span class="disbursement-detail-label">
                                    ประเภทงบประมาณ
                                </span>

                                <span class="disbursement-detail-value">
                                    <?= $e($project['budget_name']) ?>
                                </span>

                            </div>


                            <div class="disbursement-detail-item">

                                <span class="disbursement-detail-label">
                                    สถานะการจัดสรร
                                </span>

                                <span class="disbursement-detail-value">

                                    <span class="schedule-status <?= $allocation['class'] ?>">

                                        <?= $e($allocation['text']) ?>

                                    </span>

                                </span>

                            </div>


                            <div class="disbursement-detail-item">

                                <span class="disbursement-detail-label">
                                    งบประมาณที่เสนอขอ
                                </span>

                                <span class="disbursement-detail-value">

                                    <?= number_format(
                                        (float) $project['budget_request'],
                                        2
                                    ) ?> บาท

                                </span>

                            </div>


                            <div class="disbursement-detail-item">

                                <span class="disbursement-detail-label">
                                    งบประมาณที่ได้รับจัดสรร
                                </span>

                                <span class="disbursement-detail-value">

                                    <?= number_format(
                                        (float) $project['allocated_budget'],
                                        2
                                    ) ?> บาท

                                </span>

                            </div>


                        </div>

                    </div>


                    <!-- 3. Plan Information -->

                    <div class="disbursement-detail-section">

                        <h4>3. ข้อมูลแผนงานและวิธีดำเนินการ</h4>

                        <div class="disbursement-detail-grid">


                            <div class="disbursement-detail-item">

                                <span class="disbursement-detail-label">
                                    แผนงาน
                                </span>

                                <span class="disbursement-detail-value">
                                    <?= $e($project['plan_name']) ?>
                                </span>

                            </div>


                            <div class="disbursement-detail-item">

                                <span class="disbursement-detail-label">
                                    วิธีดำเนินการ
                                </span>

                                <span class="disbursement-detail-value">
                                    <?= $e($project['imple_method_name']) ?>
                                </span>

                            </div>


                        </div>

                    </div>


                    <!-- 4. Additional Information -->

                    <div class="disbursement-detail-section">

                        <h4>4. ข้อมูลเพิ่มเติม</h4>

                        <div class="disbursement-detail-grid">


                            <div class="disbursement-detail-item">

                                <span class="disbursement-detail-label">
                                    สถานะโครงการ
                                </span>

                                <span class="disbursement-detail-value">
                                    <?= $e($project['project_status']) ?>
                                </span>

                            </div>


                            <div class="disbursement-detail-item">

                                <span class="disbursement-detail-label">
                                    วันที่สร้างระเบียน
                                </span>

                                <span class="disbursement-detail-value">
                                    <?= $formatDate($project['created_at']) ?>
                                </span>

                            </div>


                            <div class="disbursement-detail-item full">

                                <span class="disbursement-detail-label">
                                    หมายเหตุ
                                </span>

                                <span class="disbursement-detail-value">
                                    <?= nl2br($e($project['notes'])) ?>
                                </span>

                            </div>


                        </div>

                    </div>


                </div>

            </div>

        <?php endforeach; ?>


    </div>

</div>


<!-- =====================================================
     JAVASCRIPT : PROJECT DETAIL MODAL
===================================================== -->

<script>
    // ========================================
    // 01. OPEN PROJECT MODAL
    // ========================================

    function openProjectModal(id) {

        const modal = document.getElementById(id);

        if (!modal) return;

        modal.classList.add('show');

        document.body.style.overflow = 'hidden';

    }


    // ========================================
    // 02. CLOSE PROJECT MODAL
    // ========================================

    function closeProjectModal(event, id) {

        if (event && event.target !== event.currentTarget) {
            return;
        }

        const modal = document.getElementById(id);

        if (!modal) return;

        modal.classList.remove('show');

        // คืนค่า Scroll เมื่อไม่มี Modal เปิดอยู่
        if (!document.querySelector('.disbursement-modal.show')) {

            document.body.style.overflow = '';

        }

    }


    // ========================================
    // 03. CLOSE MODAL WITH ESCAPE
    // ========================================

    document.addEventListener('keydown', function(event) {

        if (event.key !== 'Escape') {
            return;
        }

        document.querySelectorAll('.disbursement-modal.show')
            .forEach(function(modal) {

                modal.classList.remove('show');

            });

        document.body.style.overflow = '';

    });
</script>