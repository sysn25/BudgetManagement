<?php

/**
 * DisbursementList.php
 *
 * ตัวแปรจาก layout.php
 *
 * @var PDO $conn
 * @var int $perPage
 * @var int $currentPage
 * @var int $offset
 */


// ========================================
// 01. ฟังก์ชันจัดการข้อมูล
// ========================================

// ป้องกัน HTML Injection
$e = static function ($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
};


// แสดงวันที่
$formatDate = static function ($date) {
    return !empty($date)
        ? date('d/m/Y', strtotime($date))
        : '-';
};


// แปลงสถานะงวดงาน
$getScheduleStatus = static function ($status) {

    switch ($status) {

        case 'ON_TRACK':
            return [
                'text' => 'เป็นไปตามงวดงาน',
                'class' => 'status-success'
            ];

        case 'DELAYED':
            return [
                'text' => 'ไม่เป็นไปตามงวดงาน',
                'class' => 'status-danger'
            ];

        case 'OVERDUE':
            return [
                'text' => 'เกินกำหนดส่งมอบ',
                'class' => 'status-danger'
            ];

        default:
            return [
                'text' => 'อยู่ระหว่างดำเนินการ',
                'class' => 'status-warning'
            ];
    }
};


// ========================================
// 02. กำหนดค่า Pagination
// ========================================

// จำนวนรายการต่อหน้า
$perPage = 10;

// หน้าปัจจุบัน
$currentPage = max(1, (int)($_GET['p'] ?? 1));


// ========================================
// 03. รับค่าค้นหา
// ========================================

$search = trim($_GET['search'] ?? '');
$search = mb_substr($search, 0, 100);


// ========================================
// 04. สร้างเงื่อนไข SQL
// ========================================

$whereSQL = '';
$params = [];

if ($search !== '') {

    $whereSQL = "
        WHERE
            CAST(d.disbursement_id AS CHAR) LIKE :disbursement_id
            OR d.contract_no LIKE :contract_no
            OR d.project_id LIKE :project_id
            OR p.project_name LIKE :project_name
            OR CAST(d.payout_year AS CHAR) LIKE :payout_year
            OR CAST(d.annual_expense_round AS CHAR) LIKE :annual_expense_round
            OR CAST(d.period_no AS CHAR) LIKE :period_no
            OR CAST(d.month AS CHAR) LIKE :month
            OR CAST(d.year AS CHAR) LIKE :year
            OR CAST(d.quarter_id AS CHAR) LIKE :quarter_id
            OR CAST(d.plan_amount AS CHAR) LIKE :plan_amount
            OR CAST(d.actual_amount AS CHAR) LIKE :actual_amount
            OR CAST(d.yearly_budget AS CHAR) LIKE :yearly_budget
            OR CAST(d.contract_disbursement_date AS CHAR) LIKE :contract_date
            OR CAST(d.payment_submission_date AS CHAR) LIKE :submission_date
            OR d.inspection_status LIKE :inspection_status
            OR d.notes LIKE :notes
    ";

    $keyword = '%' . $search . '%';

    $params = [
        ':disbursement_id' => $keyword,
        ':contract_no' => $keyword,
        ':project_id' => $keyword,
        ':project_name' => $keyword,
        ':payout_year' => $keyword,
        ':annual_expense_round' => $keyword,
        ':period_no' => $keyword,
        ':month' => $keyword,
        ':year' => $keyword,
        ':quarter_id' => $keyword,
        ':plan_amount' => $keyword,
        ':actual_amount' => $keyword,
        ':yearly_budget' => $keyword,
        ':contract_date' => $keyword,
        ':submission_date' => $keyword,
        ':inspection_status' => $keyword,
        ':notes' => $keyword
    ];
}


// ========================================
// 05. นับจำนวนรายการเบิกจ่าย
// ========================================

$countStmt = $conn->prepare("
    SELECT COUNT(*)
    FROM yearly_disbursements d
    LEFT JOIN projects p
        ON d.project_id = p.project_id
    $whereSQL
");

foreach ($params as $key => $value) {
    $countStmt->bindValue($key, $value, PDO::PARAM_STR);
}

$countStmt->execute();

$totalItems = (int)$countStmt->fetchColumn();
$totalDisbursements = $totalItems;


// ========================================
// 06. คำนวณ Pagination
// ========================================

$totalPages = (int)ceil($totalItems / $perPage);

if ($totalPages > 0 && $currentPage > $totalPages) {
    $currentPage = $totalPages;
}

if ($totalPages === 0) {
    $currentPage = 1;
}

$offset = ($currentPage - 1) * $perPage;

$startItem = $totalItems > 0 ? $offset + 1 : 0;
$endItem = min($offset + $perPage, $totalItems);


// ========================================
// 07. ดึงข้อมูลรายการเบิกจ่าย
// ========================================

$stmt = $conn->prepare("
    SELECT
        d.disbursement_id,
        d.contract_no,
        d.project_id,
        p.project_name,
        d.payout_year,
        d.annual_expense_round,
        d.period_no,
        d.month,
        d.year,
        d.quarter_id,
        d.plan_amount,
        d.actual_amount,
        d.yearly_budget,
        d.contract_disbursement_date,
        d.payment_submission_date,

        CASE
            WHEN d.contract_disbursement_date IS NULL
                THEN 'PENDING'
            WHEN d.payment_submission_date IS NOT NULL
                 AND d.payment_submission_date <= d.contract_disbursement_date
                THEN 'ON_TRACK'
            WHEN d.payment_submission_date IS NOT NULL
                 AND d.payment_submission_date > d.contract_disbursement_date
                THEN 'DELAYED'
            WHEN d.payment_submission_date IS NULL
                 AND CURRENT_DATE > d.contract_disbursement_date
                THEN 'OVERDUE'
            ELSE 'PENDING'
        END AS schedule_status,

        d.inspection_status,
        d.notes

    FROM yearly_disbursements d
    LEFT JOIN projects p
        ON d.project_id = p.project_id

    $whereSQL

    ORDER BY d.disbursement_id DESC
    LIMIT :limit OFFSET :offset
");

foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value, PDO::PARAM_STR);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$disbursements = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>


<!-- ========================================
     04. ส่วนหัวหน้าเว็บ
======================================== -->

<section class="group-page" id="disbursements">

    <div class="page-header">

        <div>
            <h2>จัดรายการเบิกจ่าย</h2>
            <p>ข้อมูลการเบิกจ่ายและรายละเอียดการส่งมอบงานตามสัญญา</p>
        </div>

        <div class="page-breadcrumb">
            การดำเนินงาน / การเบิกจ่าย
        </div>

    </div>


    <!-- ========================================
         05. ส่วนรายการเบิกจ่าย
    ======================================== -->

    <div class="card table-panel group-page">

        <!-- ส่วนหัวตาราง -->
        <div class="panel-head">

            <div>
                <div class="panel-title">
                    รายการเบิกจ่าย
                </div>

                <div class="panel-sub">
                    ข้อมูลการเบิกจ่ายงบประมาณและรายละเอียดการส่งมอบงานตามสัญญา
                </div>
            </div>


            <!-- เครื่องมือค้นหาและเพิ่มข้อมูล -->
            <div class="table-tools">

                <form
                    method="GET"
                    action="index.php"
                    class="table-tools">

                    <input
                        type="hidden"
                        name="page"
                        value="yearly">

                    <input
                        class="search"
                        type="text"
                        id="searchInput"
                        name="search"
                        value="<?= $e($search) ?>"
                        placeholder="ค้นหาเลขที่สัญญา รหัสโครงการ หรือชื่อโครงการ...">

                    <button type="submit" class="btn-view">
                        ค้นหา
                    </button>

                    <?php if ($search !== ''): ?>
                        <a
                            href="index.php?page=yearly"
                            class="btn-view"
                            style="text-decoration:none;">
                            ล้างค้นหา
                        </a>
                    <?php endif; ?>

                </form>

                <span class="group-count">
                    <?= number_format($totalDisbursements) ?> รายการ
                </span>

                <a href="index.php?page=insertyearly" class="btn-save">
                    + เพิ่มข้อมูลเบิกจ่าย
                </a>

            </div>

        </div>

        <!-- Search Result Information -->
        <?php if ($search !== ''): ?>
            <div class="panel-sub" style="padding: 0 20px 12px;">
                ผลการค้นหา:
                <strong><?= $e($search) ?></strong>
                พบ <?= number_format($totalDisbursements) ?> รายการ
            </div>
        <?php endif; ?>


        <!-- ========================================
             06. ตารางรายการเบิกจ่าย
        ======================================== -->

        <div class="table-wrap">

            <table>

                <thead>
                    <tr>
                        <th>เลขที่สัญญา</th>
                        <th>รหัสโครงการ</th>
                        <th>ชื่อโครงการ</th>
                        <th>ปีงบประมาณ</th>
                        <th>งวดที่</th>
                        <th>วงเงินตามแผน</th>
                        <th>เบิกจ่ายจริง</th>
                        <th>สถานะการตรวจรับ</th>
                        <th>เป็นไปตามงวดงานหรือไม่</th>
                        <th>จัดการ</th>
                    </tr>
                </thead>


                <tbody id="projectRows">

                    <?php if ($disbursements): ?>

                        <?php foreach ($disbursements as $disbursement): ?>

                            <?php
                            $modalId = 'disbursementModal_' . md5($disbursement['disbursement_id']);

                            $scheduleStatus = $getScheduleStatus(
                                $disbursement['schedule_status'] ?? 'PENDING'
                            );
                            ?>

                            <tr>

                                <!-- เลขที่สัญญา -->
                                <td>
                                    <?= $e($disbursement['contract_no']) ?>
                                </td>


                                <!-- รหัสโครงการ -->
                                <td>
                                    <?= $e($disbursement['project_id']) ?>
                                </td>


                                <!-- ชื่อโครงการ -->
                                <td class="project-name">
                                    <?= $e($disbursement['project_name'] ?? '-') ?>
                                </td>


                                <!-- ปีงบประมาณ -->
                                <td>
                                    <?= $e($disbursement['payout_year']) ?>
                                </td>


                                <!-- งวดที่ -->
                                <td>
                                    <?= $e($disbursement['period_no']) ?>
                                </td>


                                <!-- วงเงินตามแผน -->
                                <td class="money">
                                    <?= number_format((float)$disbursement['plan_amount'], 2) ?>
                                </td>


                                <!-- เบิกจ่ายจริง -->
                                <td class="money">
                                    <?= number_format((float)$disbursement['actual_amount'], 2) ?>
                                </td>


                                <!-- สถานะการตรวจรับ -->
                                <td>
                                    <?= $e($disbursement['inspection_status'] ?: '-') ?>
                                </td>


                                <!-- สถานะงวดงาน -->
                                <td>
                                    <span class="schedule-status <?= $scheduleStatus['class'] ?>">
                                        <?= $e($scheduleStatus['text']) ?>
                                    </span>
                                </td>


                                <!-- จัดการ -->
                                <td>

                                    <button
                                        type="button"
                                        class="btn-view"
                                        onclick="openDisbursementModal('<?= $modalId ?>')">
                                        ดูรายละเอียด
                                    </button>


                                    <a
                                        href="index.php?page=edityearly&id=<?= urlencode($disbursement['disbursement_id']) ?>"
                                        class="btn-edit">
                                        แก้ไข
                                    </a>


                                    <form
                                        action="actions/yearly-disbursement/delete.php"
                                        method="POST"
                                        onsubmit="return confirmDelete(event)">

                                        <input
                                            type="hidden"
                                            name="disbursement_id"
                                            value="<?= $e($disbursement['disbursement_id']) ?>">

                                        <button type="submit" class="btn-delete">
                                            ลบ
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="10" style="text-align: center;">
                                <?php if ($search !== ''): ?>
                                    ไม่พบข้อมูลที่ตรงกับคำค้นหา
                                <?php else: ?>
                                    ยังไม่มีข้อมูลการเบิกจ่าย
                                <?php endif; ?>
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>




        <!-- ========================================
             07. Popup รายละเอียดการเบิกจ่าย
        ======================================== -->

        <?php foreach ($disbursements as $disbursement): ?>

            <?php
            $modalId = 'disbursementModal_' . md5($disbursement['disbursement_id']);

            $scheduleStatus = $getScheduleStatus(
                $disbursement['schedule_status'] ?? 'PENDING'
            );
            ?>

            <div
                class="disbursement-modal"
                id="<?= $modalId ?>"
                onclick="closeDisbursementModal(event, '<?= $modalId ?>')">


                <div
                    class="disbursement-modal-content"
                    onclick="event.stopPropagation()">


                    <!-- ส่วนหัว Popup -->
                    <div class="disbursement-modal-header">

                        <div>
                            <h3>รายละเอียดการเบิกจ่าย</h3>

                            <small>
                                เลขที่รายการ: <?= $e($disbursement['disbursement_id']) ?>
                            </small>
                        </div>


                        <button
                            type="button"
                            class="disbursement-modal-close"
                            onclick="closeDisbursementModal(null, '<?= $modalId ?>')">
                            &times;
                        </button>

                    </div>


                    <!-- 1. ข้อมูลทั่วไป -->
                    <div class="disbursement-detail-section">

                        <h4>1. ข้อมูลทั่วไป</h4>

                        <div class="disbursement-detail-grid">

                            <div class="disbursement-detail-item">

                                <span class="disbursement-detail-label">
                                    เลขที่สัญญา
                                </span>

                                <span class="disbursement-detail-value">
                                    <?= $e($disbursement['contract_no']) ?>
                                </span>

                            </div>


                            <div class="disbursement-detail-item">

                                <span class="disbursement-detail-label">
                                    รหัสโครงการ
                                </span>

                                <span class="disbursement-detail-value">
                                    <?= $e($disbursement['project_id']) ?>
                                </span>

                            </div>


                            <div class="disbursement-detail-item full">

                                <span class="disbursement-detail-label">
                                    ชื่อโครงการ
                                </span>

                                <span class="disbursement-detail-value">
                                    <?= $e($disbursement['project_name'] ?? '-') ?>
                                </span>

                            </div>

                        </div>

                    </div>


                    <!-- 2. ข้อมูลปีงบประมาณและงวดงาน -->
                    <div class="disbursement-detail-section">

                        <h4>2. ข้อมูลปีงบประมาณและงวดงาน</h4>

                        <div class="disbursement-detail-grid">

                            <div class="disbursement-detail-item">

                                <span class="disbursement-detail-label">
                                    ปีงบประมาณที่เบิกจ่าย
                                </span>

                                <span class="disbursement-detail-value">
                                    <?= $e($disbursement['payout_year']) ?>
                                </span>

                            </div>


                            <div class="disbursement-detail-item">

                                <span class="disbursement-detail-label">
                                    รอบรายจ่ายงบประจำปี
                                </span>

                                <span class="disbursement-detail-value">
                                    <?= $e($disbursement['annual_expense_round']) ?>
                                </span>

                            </div>


                            <div class="disbursement-detail-item">

                                <span class="disbursement-detail-label">
                                    งวดที่
                                </span>

                                <span class="disbursement-detail-value">
                                    <?= $e($disbursement['period_no']) ?>
                                </span>

                            </div>


                            <div class="disbursement-detail-item">

                                <span class="disbursement-detail-label">
                                    เดือนที่เบิกจ่าย
                                </span>

                                <span class="disbursement-detail-value">
                                    <?= $e($disbursement['month']) ?>
                                </span>

                            </div>


                            <div class="disbursement-detail-item">

                                <span class="disbursement-detail-label">
                                    ปี พ.ศ./ค.ศ.
                                </span>

                                <span class="disbursement-detail-value">
                                    <?= $e($disbursement['year']) ?>
                                </span>

                            </div>


                            <div class="disbursement-detail-item">

                                <span class="disbursement-detail-label">
                                    ไตรมาส
                                </span>

                                <span class="disbursement-detail-value">
                                    <?= $e($disbursement['quarter_id']) ?>
                                </span>

                            </div>

                        </div>

                    </div>


                    <!-- 3. ข้อมูลวงเงินและการเบิกจ่าย -->
                    <div class="disbursement-detail-section">

                        <h4>3. ข้อมูลวงเงินและการเบิกจ่าย</h4>

                        <div class="disbursement-detail-grid">

                            <div class="disbursement-detail-item">

                                <span class="disbursement-detail-label">
                                    วงเงินตามแผนงวดงาน
                                </span>

                                <span class="disbursement-detail-value">
                                    <?= number_format((float)$disbursement['plan_amount'], 2) ?> บาท
                                </span>

                            </div>


                            <div class="disbursement-detail-item">

                                <span class="disbursement-detail-label">
                                    วงเงินที่เบิกจ่ายจริงตามผลงาน
                                </span>

                                <span class="disbursement-detail-value">
                                    <?= number_format((float)$disbursement['actual_amount'], 2) ?> บาท
                                </span>

                            </div>


                            <div class="disbursement-detail-item full">

                                <span class="disbursement-detail-label">
                                    กรอบงบประมาณของปีนั้นๆ
                                </span>

                                <span class="disbursement-detail-value">
                                    <?= number_format((float)$disbursement['yearly_budget'], 2) ?> บาท
                                </span>

                            </div>

                        </div>

                    </div>


                    <!-- 4. ข้อมูลวันที่และสถานะการดำเนินงาน -->
                    <div class="disbursement-detail-section">

                        <h4>4. ข้อมูลวันที่และสถานะการดำเนินงาน</h4>

                        <div class="disbursement-detail-grid">

                            <div class="disbursement-detail-item">

                                <span class="disbursement-detail-label">
                                    วันที่ต้องส่งมอบ/เบิกจ่ายตามสัญญา
                                </span>

                                <span class="disbursement-detail-value">
                                    <?= $formatDate($disbursement['contract_disbursement_date']) ?>
                                </span>

                            </div>


                            <div class="disbursement-detail-item">

                                <span class="disbursement-detail-label">
                                    วันส่งเอกสารขอเบิกเงินจริง
                                </span>

                                <span class="disbursement-detail-value">
                                    <?= $formatDate($disbursement['payment_submission_date']) ?>
                                </span>

                            </div>


                            <!-- สถานะงวดงาน -->
                            <div class="disbursement-detail-item">

                                <span class="disbursement-detail-label">
                                    เป็นไปตามงวดงานหรือไม่
                                </span>

                                <span class="disbursement-detail-value">

                                    <span class="schedule-status <?= $scheduleStatus['class'] ?>">
                                        <?= $e($scheduleStatus['text']) ?>
                                    </span>

                                </span>

                            </div>


                            <!-- สถานะการตรวจรับ -->
                            <div class="disbursement-detail-item">

                                <span class="disbursement-detail-label">
                                    สถานะการตรวจรับ
                                </span>

                                <span class="disbursement-detail-value">
                                    <?= $e($disbursement['inspection_status'] ?: '-') ?>
                                </span>

                            </div>


                            <div class="disbursement-detail-item full">

                                <span class="disbursement-detail-label">
                                    หมายเหตุ
                                </span>

                                <span class="disbursement-detail-value">
                                    <?= nl2br($e($disbursement['notes'] ?: '-')) ?>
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
     08. JavaScript จัดการ Popup
======================================== -->

<script>
    // เปิด Popup
    function openDisbursementModal(id) {

        const modal = document.getElementById(id);

        if (modal) {
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
        }

    }


    // ปิด Popup
    function closeDisbursementModal(event, id) {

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

            document.querySelectorAll('.disbursement-modal.show')
                .forEach(function(modal) {
                    modal.classList.remove('show');
                });

            document.body.style.overflow = '';

        }

    });
</script>