<?php

/**
 * ProcurementList.php
 *
 * ตัวแปรจาก layout.php
 *
 * @var PDO $conn
 * @var int $perPage
 * @var int $currentPage
 * @var int $offset
 */


/* ========================================
   01. ฟังก์ชันจัดการข้อมูล
======================================== */

// Escape ข้อมูลก่อนแสดงผล
$e = static function ($value) {
    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};


// ฟังก์ชันแสดงวันที่
$formatDate = static function ($date) {
    return !empty($date)
        ? date('d/m/Y', strtotime($date))
        : '-';
};


/* ========================================
   02. กำหนดค่า Pagination
======================================== */

// จำนวนรายการต่อหน้า
$perPage = 10;

// หน้าปัจจุบัน
$currentPage = max(1, (int)($_GET['p'] ?? 1));


/* ========================================
   03. รับค่าค้นหา
======================================== */

// รับคำค้นหา
$search = trim($_GET['search'] ?? '');

// จำกัดความยาวคำค้นหา
$search = mb_substr($search, 0, 100);


/* ========================================
   04. สร้างเงื่อนไข SQL
======================================== */

$whereSQL = '';

$params = [];

if ($search !== '') {

    $whereSQL = "

        WHERE

            CAST(pr.procurement_id AS CHAR)
                LIKE :procurement_id

            OR pr.project_id
                LIKE :project_id

            OR p.project_name
                LIKE :project_name

            OR CAST(pr.fiscal_year_committee AS CHAR)
                LIKE :fiscal_year

            OR pr.approval_in_principle_letter
                LIKE :approval_letter

            OR pr.draft_approval_and_committee_letter
                LIKE :draft_committee_letter

            OR pr.draft_approval_letter
                LIKE :draft_approval_letter

            OR pr.procurement_approval_letter
                LIKE :procurement_approval_letter

            OR CAST(pr.proposed_contract_amount AS CHAR)
                LIKE :contract_amount

            OR CAST(pr.submission_date AS CHAR)
                LIKE :submission_date

            OR pr.commenter
                LIKE :commenter

            OR pr.feedback_report
                LIKE :feedback_report

            OR pr.appellant
                LIKE :appellant

            OR pr.tor_drafting_committee_ref
                LIKE :tor_ref

            OR pr.evaluation_committee_ref
                LIKE :evaluation_ref

            OR pr.inspection_committee_ref
                LIKE :inspection_ref

            OR CAST(pr.draft_announcement_start_date AS CHAR)
                LIKE :start_date

            OR CAST(pr.draft_announcement_end_date AS CHAR)
                LIKE :end_date

    ";

    $keyword = '%' . $search . '%';

    $params = [

        ':procurement_id' => $keyword,

        ':project_id' => $keyword,

        ':project_name' => $keyword,

        ':fiscal_year' => $keyword,

        ':approval_letter' => $keyword,

        ':draft_committee_letter' => $keyword,

        ':draft_approval_letter' => $keyword,

        ':procurement_approval_letter' => $keyword,

        ':contract_amount' => $keyword,

        ':submission_date' => $keyword,

        ':commenter' => $keyword,

        ':feedback_report' => $keyword,

        ':appellant' => $keyword,

        ':tor_ref' => $keyword,

        ':evaluation_ref' => $keyword,

        ':inspection_ref' => $keyword,

        ':start_date' => $keyword,

        ':end_date' => $keyword

    ];
}


/* ========================================
   05. นับจำนวนรายการจัดซื้อจัดจ้าง
======================================== */

$countStmt = $conn->prepare("

    SELECT COUNT(*)

    FROM procurement_plans pr

    LEFT JOIN projects p
        ON pr.project_id = p.project_id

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

$totalProcurement = $totalItems;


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
   07. ดึงข้อมูลจัดซื้อจัดจ้าง
======================================== */

$stmt = $conn->prepare("

    SELECT

        pr.procurement_id,

        pr.project_id,

        p.project_name,

        pr.fiscal_year_committee,

        pr.approval_in_principle_letter,

        pr.draft_approval_and_committee_letter,

        pr.draft_approval_letter,

        pr.procurement_approval_letter,

        pr.draft_announcement_start_date,

        pr.draft_announcement_end_date,

        pr.commenter,

        pr.feedback_report,

        pr.submission_date,

        pr.proposed_contract_amount,

        pr.appellant,

        pr.tor_drafting_committee_ref,

        pr.evaluation_committee_ref,

        pr.inspection_committee_ref

    FROM procurement_plans pr

    LEFT JOIN projects p
        ON pr.project_id = p.project_id

    $whereSQL

    ORDER BY pr.procurement_id ASC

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
    $perPage,
    PDO::PARAM_INT
);

$stmt->bindValue(
    ':offset',
    $offset,
    PDO::PARAM_INT
);


$stmt->execute();

$procurements = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>


<!-- ========================================
     08. Procurement Page
======================================== -->

<section class="group-page" id="procurement">


    <!-- Page Header -->

    <div class="page-header">

        <div>

            <h2>จัดการข้อมูลจัดซื้อจัดจ้าง</h2>

            <p>
                ข้อมูลการจัดซื้อจัดจ้างและเอกสารที่เกี่ยวข้องกับโครงการ
            </p>

        </div>


        <div class="page-breadcrumb">
            การดำเนินงาน / จัดซื้อจัดจ้าง
        </div>

    </div>


    <!-- ========================================
         09. Procurement Table Card
    ======================================== -->

    <div class="card table-panel group-page">


        <!-- Panel Header -->

        <div class="panel-head">

            <div>

                <div class="panel-title">
                    รายการจัดซื้อจัดจ้าง
                </div>

                <div class="panel-sub">
                    ข้อมูลการจัดซื้อจัดจ้างและเอกสารที่เกี่ยวข้องกับโครงการ
                </div>

            </div>


            <!-- Table Tools -->

            <div class="table-tools">


                <!-- Search Form -->

                <form
                    method="GET"
                    action="index.php"
                    class="table-tools">

                    <input
                        type="hidden"
                        name="page"
                        value="procurement">


                    <!-- Search Input -->

                    <input
                        class="search"
                        type="text"
                        id="searchInput"
                        name="search"
                        value="<?= $e($search) ?>"
                        placeholder="ค้นหารหัสโครงการหรือชื่อโครงการ...">


                    <!-- Search Button -->

                    <button
                        type="submit"
                        class="btn-view">
                        ค้นหา
                    </button>


                    <!-- Clear Search -->

                    <?php if ($search !== ''): ?>

                        <a
                            href="index.php?page=procurement"
                            class="btn-view"
                            style="text-decoration:none;">
                            ล้างค้นหา
                        </a>

                    <?php endif; ?>


                </form>


                <!-- Total Items -->

                <span class="group-count">

                    <?= number_format($totalProcurement) ?> รายการ

                </span>


                <!-- Add Procurement -->

                <a
                    href="index.php?page=insertprocurement"
                    class="btn-save">
                    + เพิ่มข้อมูลจัดซื้อจัดจ้าง
                </a>


            </div>

        </div>


        <!-- Search Result Information -->

        <?php if ($search !== ''): ?>

            <div class="panel-sub" style="padding: 0 20px 12px;">

                ผลการค้นหา:

                <strong>
                    <?= $e($search) ?>
                </strong>

                พบ <?= number_format($totalProcurement) ?> รายการ

            </div>

        <?php endif; ?>


        <!-- ========================================
             10. Procurement Table
        ======================================== -->

        <div class="table-wrap">

            <table>

                <thead>

                    <tr>

                        <th>รหัสรายการ</th>

                        <th>รหัสโครงการ</th>

                        <th>ชื่อโครงการ</th>

                        <th>ปีงบประมาณ</th>

                        <th>วงเงินที่จะลงนามในสัญญา</th>

                        <th>วันยื่นข้อเสนอ</th>

                        <th>จัดการ</th>

                    </tr>

                </thead>


                <tbody id="projectRows">


                    <?php if (!empty($procurements)): ?>


                        <?php foreach ($procurements as $procurement): ?>


                            <?php

                            $modalId = 'procurementModal_'
                                . (int)$procurement['procurement_id'];

                            ?>


                            <tr>


                                <!-- รหัสรายการ -->

                                <td>
                                    <?= $e($procurement['procurement_id']) ?>
                                </td>


                                <!-- รหัสโครงการ -->

                                <td>
                                    <?= $e($procurement['project_id']) ?>
                                </td>


                                <!-- ชื่อโครงการ -->

                                <td class="project-name">
                                    <?= $e($procurement['project_name'] ?? '-') ?>
                                </td>


                                <!-- ปีงบประมาณ -->

                                <td>
                                    <?= $e($procurement['fiscal_year_committee'] ?? '-') ?>
                                </td>


                                <!-- วงเงินสัญญา -->

                                <td class="money">

                                    <?= $procurement['proposed_contract_amount'] !== null

                                        ? number_format(
                                            (float)$procurement['proposed_contract_amount'],
                                            2
                                        )

                                        : '-' ?>

                                </td>


                                <!-- วันยื่นข้อเสนอ -->

                                <td>
                                    <?= $formatDate($procurement['submission_date']) ?>
                                </td>


                                <!-- จัดการ -->

                                <td>


                                    <!-- ดูรายละเอียด -->

                                    <button
                                        type="button"
                                        class="btn-view"
                                        onclick="openProcurementModal('<?= $modalId ?>')">
                                        ดูรายละเอียด
                                    </button>


                                    <!-- แก้ไข -->

                                    <a
                                        href="index.php?page=editprocurement&id=<?= urlencode(
                                                                                    $procurement['procurement_id']
                                                                                ) ?>"
                                        class="btn-edit">
                                        แก้ไข
                                    </a>


                                    <!-- ลบ -->

                                    <form
                                        action="actions/procurement-plan/delete.php"
                                        method="POST"
                                        onsubmit="return confirmDelete(event)">

                                        <input
                                            type="hidden"
                                            name="procurement_id"
                                            value="<?= $e($procurement['procurement_id']) ?>">

                                        <button
                                            type="submit"
                                            class="btn-delete">
                                            ลบ
                                        </button>

                                    </form>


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

                                    ยังไม่มีข้อมูลจัดซื้อจัดจ้าง

                                <?php endif; ?>

                            </td>

                        </tr>


                    <?php endif; ?>


                </tbody>

            </table>

        </div>


        <!-- ========================================
             11. Procurement Detail Popup
        ======================================== -->

        <?php foreach ($procurements as $procurement): ?>


            <?php

            $modalId = 'procurementModal_'
                . (int)$procurement['procurement_id'];

            ?>


            <div
                class="procurement-modal"
                id="<?= $modalId ?>"
                onclick="closeProcurementModal(event, '<?= $modalId ?>')">

                <div
                    class="procurement-modal-content"
                    onclick="event.stopPropagation()">


                    <!-- Modal Header -->

                    <div class="procurement-modal-header">

                        <div>

                            <h3>รายละเอียดจัดซื้อจัดจ้าง</h3>

                            <small>
                                รหัสรายการ: <?= $e($procurement['procurement_id']) ?>
                            </small>

                        </div>


                        <button
                            type="button"
                            class="procurement-modal-close"
                            onclick="closeProcurementModal(null, '<?= $modalId ?>')">
                            &times;
                        </button>

                    </div>


                    <!-- ========================================
                         11.1 ข้อมูลทั่วไป
                    ======================================== -->

                    <div class="procurement-detail-section">

                        <h4>1. ข้อมูลทั่วไป</h4>

                        <div class="procurement-detail-grid">


                            <div class="procurement-detail-item">

                                <span class="procurement-detail-label">
                                    รหัสโครงการ
                                </span>

                                <span class="procurement-detail-value">
                                    <?= $e($procurement['project_id']) ?>
                                </span>

                            </div>


                            <div class="procurement-detail-item">

                                <span class="procurement-detail-label">
                                    ชื่อโครงการ
                                </span>

                                <span class="procurement-detail-value">
                                    <?= $e($procurement['project_name'] ?? '-') ?>
                                </span>

                            </div>


                            <div class="procurement-detail-item">

                                <span class="procurement-detail-label">
                                    ปีงบประมาณคณะกรรมการ
                                </span>

                                <span class="procurement-detail-value">
                                    <?= $e($procurement['fiscal_year_committee'] ?? '-') ?>
                                </span>

                            </div>


                            <div class="procurement-detail-item">

                                <span class="procurement-detail-label">
                                    วงเงินที่จะลงนามในสัญญา
                                </span>

                                <span class="procurement-detail-value">

                                    <?= $procurement['proposed_contract_amount'] !== null

                                        ? number_format(
                                            (float)$procurement['proposed_contract_amount'],
                                            2
                                        ) . ' บาท'

                                        : '-' ?>

                                </span>

                            </div>


                            <div class="procurement-detail-item">

                                <span class="procurement-detail-label">
                                    วันยื่นข้อเสนอ
                                </span>

                                <span class="procurement-detail-value">
                                    <?= $formatDate($procurement['submission_date']) ?>
                                </span>

                            </div>


                        </div>

                    </div>


                    <!-- ========================================
                         11.2 เอกสารจัดซื้อจัดจ้าง
                    ======================================== -->

                    <div class="procurement-detail-section">

                        <h4>2. เอกสารจัดซื้อจัดจ้าง</h4>

                        <div class="procurement-detail-grid">


                            <div class="procurement-detail-item">

                                <span class="procurement-detail-label">
                                    เลขที่หนังสืออนุมัติหลักการ
                                </span>

                                <span class="procurement-detail-value">
                                    <?= $e($procurement['approval_in_principle_letter'] ?: '-') ?>
                                </span>

                            </div>


                            <div class="procurement-detail-item">

                                <span class="procurement-detail-label">
                                    หนังสืออนุมัติหลักการ + แต่งตั้ง คกก. (ร่าง)
                                </span>

                                <span class="procurement-detail-value">
                                    <?= $e($procurement['draft_approval_and_committee_letter'] ?: '-') ?>
                                </span>

                            </div>


                            <div class="procurement-detail-item">

                                <span class="procurement-detail-label">
                                    หนังสือเห็นชอบ (ร่าง)
                                </span>

                                <span class="procurement-detail-value">
                                    <?= $e($procurement['draft_approval_letter'] ?: '-') ?>
                                </span>

                            </div>


                            <div class="procurement-detail-item">

                                <span class="procurement-detail-label">
                                    หนังสืออนุมัติจ้าง
                                </span>

                                <span class="procurement-detail-value">
                                    <?= $e($procurement['procurement_approval_letter'] ?: '-') ?>
                                </span>

                            </div>


                            <div class="procurement-detail-item">

                                <span class="procurement-detail-label">
                                    วันเริ่มเผยแพร่ร่างประกาศ
                                </span>

                                <span class="procurement-detail-value">
                                    <?= $formatDate($procurement['draft_announcement_start_date']) ?>
                                </span>

                            </div>


                            <div class="procurement-detail-item">

                                <span class="procurement-detail-label">
                                    วันสิ้นสุดเผยแพร่ร่างประกาศ
                                </span>

                                <span class="procurement-detail-value">
                                    <?= $formatDate($procurement['draft_announcement_end_date']) ?>
                                </span>

                            </div>


                        </div>

                    </div>


                    <!-- ========================================
                         11.3 ความคิดเห็นและการอุทธรณ์
                    ======================================== -->

                    <div class="procurement-detail-section">

                        <h4>3. ความคิดเห็นและการอุทธรณ์</h4>

                        <div class="procurement-detail-grid">


                            <div class="procurement-detail-item full">

                                <span class="procurement-detail-label">
                                    ผู้แสดงความคิดเห็น
                                </span>

                                <span class="procurement-detail-value">
                                    <?= nl2br($e($procurement['commenter'] ?: '-')) ?>
                                </span>

                            </div>


                            <div class="procurement-detail-item full">

                                <span class="procurement-detail-label">
                                    รายงานผลแสดงความคิดเห็น
                                </span>

                                <span class="procurement-detail-value">
                                    <?= nl2br($e($procurement['feedback_report'] ?: '-')) ?>
                                </span>

                            </div>


                            <div class="procurement-detail-item full">

                                <span class="procurement-detail-label">
                                    ผู้ยื่นอุทธรณ์
                                </span>

                                <span class="procurement-detail-value">
                                    <?= nl2br($e($procurement['appellant'] ?: '-')) ?>
                                </span>

                            </div>


                        </div>

                    </div>


                    <!-- ========================================
                         11.4 เอกสารอ้างอิงคณะกรรมการ
                    ======================================== -->

                    <div class="procurement-detail-section">

                        <h4>4. เอกสารอ้างอิงคำสั่งแต่งตั้งคณะกรรมการ</h4>

                        <div class="procurement-detail-grid">


                            <div class="procurement-detail-item full">

                                <span class="procurement-detail-label">
                                    คณะกรรมการร่าง TOR
                                </span>

                                <span class="procurement-detail-value">
                                    <?= $e($procurement['tor_drafting_committee_ref'] ?: '-') ?>
                                </span>

                            </div>


                            <div class="procurement-detail-item full">

                                <span class="procurement-detail-label">
                                    คณะกรรมการพิจารณาผล
                                </span>

                                <span class="procurement-detail-value">
                                    <?= $e($procurement['evaluation_committee_ref'] ?: '-') ?>
                                </span>

                            </div>


                            <div class="procurement-detail-item full">

                                <span class="procurement-detail-label">
                                    คณะกรรมการตรวจรับ
                                </span>

                                <span class="procurement-detail-value">
                                    <?= $e($procurement['inspection_committee_ref'] ?: '-') ?>
                                </span>

                            </div>


                        </div>

                    </div>


                </div>

            </div>


        <?php endforeach; ?>


    </div>

</section>


<!-- ========================================
     12. JavaScript: Procurement Popup
======================================== -->

<script>
    // เปิด Popup
    function openProcurementModal(id) {

        const modal = document.getElementById(id);

        if (modal) {

            modal.classList.add('show');

            document.body.style.overflow = 'hidden';

        }

    }


    // ปิด Popup
    function closeProcurementModal(event, id) {

        if (event && event.target !== event.currentTarget) {

            return;

        }

        const modal = document.getElementById(id);

        if (modal) {

            modal.classList.remove('show');

            document.body.style.overflow = '';

        }

    }


    // กด ESC เพื่อปิด Popup
    document.addEventListener('keydown', function(event) {

        if (event.key === 'Escape') {

            document.querySelectorAll('.procurement-modal.show')
                .forEach(function(modal) {

                    modal.classList.remove('show');

                });

            document.body.style.overflow = '';

        }

    });
</script>