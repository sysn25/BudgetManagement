<?php

/**
 * ContractList.php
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

// Escape ข้อมูลเพื่อป้องกัน HTML Injection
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

            CAST(c.contract_no AS CHAR)
                LIKE :contract_no

            OR c.project_id LIKE :project_id

            OR p.project_name LIKE :project_name

            OR CAST(c.contract_round AS CHAR) LIKE :contract_round

            OR co.company_name LIKE :company_name

            OR CAST(c.company_id AS CHAR) LIKE :company_id

            OR CAST(c.contract_amount AS CHAR) LIKE :contract_amount

            OR CAST(c.remaining_budget AS CHAR) LIKE :remaining_budget

            OR CAST(c.signed_date AS CHAR) LIKE :signed_date

            OR CAST(c.start_date AS CHAR) LIKE :start_date

            OR CAST(c.end_date AS CHAR) LIKE :end_date

            OR CAST(c.contract_duration AS CHAR) LIKE :contract_duration

            OR CAST(c.warranty_period AS CHAR) LIKE :warranty_period

            OR CAST(c.payment_phases AS CHAR) LIKE :payment_phases

            OR c.notes LIKE :notes
    ";

    $keyword = '%' . $search . '%';

    $params = [

        ':contract_no' => $keyword,

        ':project_id' => $keyword,

        ':project_name' => $keyword,

        ':contract_round' => $keyword,

        ':company_name' => $keyword,

        ':company_id' => $keyword,

        ':contract_amount' => $keyword,

        ':remaining_budget' => $keyword,

        ':signed_date' => $keyword,

        ':start_date' => $keyword,

        ':end_date' => $keyword,

        ':contract_duration' => $keyword,

        ':warranty_period' => $keyword,

        ':payment_phases' => $keyword,

        ':notes' => $keyword

    ];
}


/* ========================================
   05. นับจำนวนสัญญาทั้งหมด
======================================== */

$countStmt = $conn->prepare("

    SELECT COUNT(*)

    FROM contracts c

    LEFT JOIN projects p
        ON c.project_id = p.project_id

    LEFT JOIN companies co
        ON c.company_id = co.company_id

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

$totalContracts = $totalItems;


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
   07. ดึงข้อมูลสัญญา
======================================== */

$stmt = $conn->prepare("

    SELECT

        c.contract_no,

        c.project_id,

        p.project_name,

        c.contract_round,

        c.company_id,

        co.company_name,

        c.contract_amount,

        c.signed_date,

        c.start_date,

        c.end_date,

        c.contract_duration,

        c.warranty_period,

        c.payment_phases,

        c.remaining_budget,

        c.notes

    FROM contracts c

    LEFT JOIN projects p
        ON c.project_id = p.project_id

    LEFT JOIN companies co
        ON c.company_id = co.company_id

    $whereSQL

    ORDER BY c.contract_no ASC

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

$contracts = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>


<!-- ========================================
     08. Contract Page
======================================== -->

<section class="group-page" id="contracts">


    <!-- Page Header -->

    <div class="page-header">

        <div>

            <h2>จัดการข้อมูลสัญญา</h2>

            <p>ข้อมูลสัญญาและเอกสารสัญญา</p>

        </div>


        <div class="page-breadcrumb">
            การดำเนินงาน / เอกสารสัญญา
        </div>

    </div>


    <!-- ========================================
         09. Contract Table Card
    ======================================== -->

    <div class="card table-panel group-page">


        <!-- Panel Header -->

        <div class="panel-head">

            <div>

                <div class="panel-title">
                    รายการสัญญา
                </div>

                <div class="panel-sub">
                    ข้อมูลสัญญาจ้างและรายละเอียดการทำสัญญาของโครงการ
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
                        value="contract">


                    <!-- Search Input -->

                    <input
                        class="search"
                        type="text"
                        id="searchInput"
                        name="search"
                        value="<?= $e($search) ?>"
                        placeholder="ค้นหาเลขที่สัญญา รหัสโครงการ หรือชื่อโครงการ...">


                    <!-- Search Button -->

                    <button
                        type="submit"
                        class="btn-view">
                        ค้นหา
                    </button>


                    <!-- Clear Search -->

                    <?php if ($search !== ''): ?>

                        <a
                            href="index.php?page=contract"
                            class="btn-view"
                            style="text-decoration:none;">
                            ล้างค้นหา
                        </a>

                    <?php endif; ?>


                </form>


                <!-- Total Items -->

                <span class="group-count">

                    <?= number_format($totalContracts) ?> รายการ

                </span>


                <!-- Add Contract -->

                <a
                    href="index.php?page=insertcontract"
                    class="btn-save">
                    + เพิ่มข้อมูลสัญญา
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

                พบ <?= number_format($totalContracts) ?> รายการ

            </div>

        <?php endif; ?>


        <!-- ========================================
             10. Contract Table
        ======================================== -->

        <div class="table-wrap">

            <table>

                <thead>

                    <tr>

                        <th>เลขที่สัญญา</th>

                        <th>รหัสโครงการ</th>

                        <th>ชื่อโครงการ</th>

                        <th>ผู้รับจ้าง / คู่สัญญา</th>

                        <th>วงเงินตามสัญญา</th>

                        <th>วันลงนามสัญญา</th>

                        <th>จัดการ</th>

                    </tr>

                </thead>


                <tbody id="projectRows">


                    <?php if (!empty($contracts)): ?>


                        <?php foreach ($contracts as $contract): ?>


                            <?php

                            $modalId = 'contractModal_'
                                . md5($contract['contract_no']);

                            ?>


                            <tr>


                                <!-- เลขที่สัญญา -->

                                <td>
                                    <?= $e($contract['contract_no']) ?>
                                </td>


                                <!-- รหัสโครงการ -->

                                <td>
                                    <?= $e($contract['project_id']) ?>
                                </td>


                                <!-- ชื่อโครงการ -->

                                <td class="project-name">
                                    <?= $e($contract['project_name'] ?? '-') ?>
                                </td>


                                <!-- ผู้รับจ้าง -->

                                <td>

                                    <?= $e(
                                        $contract['company_name']
                                            ?? $contract['company_id']
                                            ?? '-'
                                    ) ?>

                                </td>


                                <!-- วงเงินตามสัญญา -->

                                <td class="money">

                                    <?= number_format(
                                        (float)$contract['contract_amount'],
                                        2
                                    ) ?>

                                </td>


                                <!-- วันลงนามสัญญา -->

                                <td>
                                    <?= $formatDate($contract['signed_date']) ?>
                                </td>


                                <!-- จัดการ -->

                                <td>


                                    <!-- ดูรายละเอียด -->

                                    <button
                                        type="button"
                                        class="btn-view"
                                        onclick="openContractModal('<?= $modalId ?>')">
                                        ดูรายละเอียด
                                    </button>


                                    <!-- แก้ไข -->

                                    <a
                                        href="index.php?page=editcontract&id=<?= urlencode(
                                                                                    $contract['contract_no']
                                                                                ) ?>"
                                        class="btn-edit">
                                        แก้ไข
                                    </a>


                                    <!-- ลบ -->

                                    <form
                                        action="actions/contract/delete.php"
                                        method="POST"
                                        onsubmit="return confirmDelete(event)">

                                        <input
                                            type="hidden"
                                            name="contract_no"
                                            value="<?= $e($contract['contract_no']) ?>">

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

                                    ยังไม่มีข้อมูลสัญญา

                                <?php endif; ?>

                            </td>

                        </tr>


                    <?php endif; ?>


                </tbody>

            </table>

        </div>


        <!-- ========================================
             11. Contract Detail Popup
        ======================================== -->

        <?php foreach ($contracts as $contract): ?>


            <?php

            $modalId = 'contractModal_'
                . md5($contract['contract_no']);

            ?>


            <div
                class="contract-modal"
                id="<?= $modalId ?>"
                onclick="closeContractModal(event, '<?= $modalId ?>')">

                <div
                    class="contract-modal-content"
                    onclick="event.stopPropagation()">


                    <!-- Modal Header -->

                    <div class="contract-modal-header">

                        <div>

                            <h3>รายละเอียดสัญญา</h3>

                            <small>
                                เลขที่สัญญา: <?= $e($contract['contract_no']) ?>
                            </small>

                        </div>


                        <button
                            type="button"
                            class="contract-modal-close"
                            onclick="closeContractModal(null, '<?= $modalId ?>')">
                            &times;
                        </button>

                    </div>


                    <!-- ========================================
                         11.1 ข้อมูลทั่วไป
                    ======================================== -->

                    <div class="contract-detail-section">

                        <h4>1. ข้อมูลทั่วไป</h4>

                        <div class="contract-detail-grid">


                            <div class="contract-detail-item">

                                <span class="contract-detail-label">
                                    เลขที่สัญญา
                                </span>

                                <span class="contract-detail-value">
                                    <?= $e($contract['contract_no']) ?>
                                </span>

                            </div>


                            <div class="contract-detail-item">

                                <span class="contract-detail-label">
                                    ทำสัญญารอบที่
                                </span>

                                <span class="contract-detail-value">
                                    <?= $e($contract['contract_round']) ?>
                                </span>

                            </div>


                            <div class="contract-detail-item">

                                <span class="contract-detail-label">
                                    รหัสโครงการ
                                </span>

                                <span class="contract-detail-value">
                                    <?= $e($contract['project_id']) ?>
                                </span>

                            </div>


                            <div class="contract-detail-item">

                                <span class="contract-detail-label">
                                    ชื่อโครงการ
                                </span>

                                <span class="contract-detail-value">
                                    <?= $e($contract['project_name'] ?? '-') ?>
                                </span>

                            </div>


                            <div class="contract-detail-item full">

                                <span class="contract-detail-label">
                                    ผู้รับจ้าง / คู่สัญญา
                                </span>

                                <span class="contract-detail-value">

                                    <?= $e(
                                        $contract['company_name']
                                            ?? $contract['company_id']
                                            ?? '-'
                                    ) ?>

                                </span>

                            </div>


                        </div>

                    </div>


                    <!-- ========================================
                         11.2 ข้อมูลวงเงินและระยะเวลา
                    ======================================== -->

                    <div class="contract-detail-section">

                        <h4>2. ข้อมูลวงเงินและระยะเวลาสัญญา</h4>

                        <div class="contract-detail-grid">


                            <div class="contract-detail-item">

                                <span class="contract-detail-label">
                                    วงเงินตามสัญญา
                                </span>

                                <span class="contract-detail-value">

                                    <?= number_format(
                                        (float)$contract['contract_amount'],
                                        2
                                    ) ?> บาท

                                </span>

                            </div>


                            <div class="contract-detail-item">

                                <span class="contract-detail-label">
                                    งบคงเหลือหลังลงนามสัญญา
                                </span>

                                <span class="contract-detail-value">

                                    <?= $contract['remaining_budget'] !== null

                                        ? number_format(
                                            (float)$contract['remaining_budget'],
                                            2
                                        ) . ' บาท'

                                        : '-' ?>

                                </span>

                            </div>


                            <div class="contract-detail-item">

                                <span class="contract-detail-label">
                                    วันลงนามสัญญา
                                </span>

                                <span class="contract-detail-value">
                                    <?= $formatDate($contract['signed_date']) ?>
                                </span>

                            </div>


                            <div class="contract-detail-item">

                                <span class="contract-detail-label">
                                    วันที่เริ่มต้นสัญญา
                                </span>

                                <span class="contract-detail-value">
                                    <?= $formatDate($contract['start_date']) ?>
                                </span>

                            </div>


                            <div class="contract-detail-item">

                                <span class="contract-detail-label">
                                    วันที่สิ้นสุดสัญญา
                                </span>

                                <span class="contract-detail-value">
                                    <?= $formatDate($contract['end_date']) ?>
                                </span>

                            </div>


                            <div class="contract-detail-item">

                                <span class="contract-detail-label">
                                    ระยะเวลาตามสัญญา
                                </span>

                                <span class="contract-detail-value">
                                    <?= $e($contract['contract_duration'] ?: '-') ?>
                                </span>

                            </div>


                            <div class="contract-detail-item">

                                <span class="contract-detail-label">
                                    ระยะเวลารับประกันผลงาน
                                </span>

                                <span class="contract-detail-value">
                                    <?= $e($contract['warranty_period'] ?: '-') ?>
                                </span>

                            </div>


                        </div>

                    </div>


                    <!-- ========================================
                         11.3 ข้อมูลการส่งมอบและหมายเหตุ
                    ======================================== -->

                    <div class="contract-detail-section">

                        <h4>3. ข้อมูลการส่งมอบและหมายเหตุ</h4>

                        <div class="contract-detail-grid">


                            <div class="contract-detail-item">

                                <span class="contract-detail-label">
                                    จำนวนงวดงาน / เงิน
                                </span>

                                <span class="contract-detail-value">
                                    <?= $e($contract['payment_phases']) ?> งวด
                                </span>

                            </div>


                            <div class="contract-detail-item full">

                                <span class="contract-detail-label">
                                    หมายเหตุ
                                </span>

                                <span class="contract-detail-value">
                                    <?= nl2br($e($contract['notes'] ?: '-')) ?>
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
     12. JavaScript: Contract Popup
======================================== -->

<script>
    // เปิด Popup
    function openContractModal(id) {

        const modal = document.getElementById(id);

        if (modal) {

            modal.classList.add('show');

            document.body.style.overflow = 'hidden';

        }

    }


    // ปิด Popup
    function closeContractModal(event, id) {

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

            document.querySelectorAll('.contract-modal.show')
                .forEach(function(modal) {

                    modal.classList.remove('show');

                });

            document.body.style.overflow = '';

        }

    });
</script>