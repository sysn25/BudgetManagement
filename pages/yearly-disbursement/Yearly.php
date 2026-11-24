<?php

/**
 * @var int $perPage
 * @var int $currentPage
 * @var int $offset
 */

// ฟังก์ชันป้องกัน HTML Injection
$e = static function ($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
};

// ฟังก์ชันแสดงวันที่
$formatDate = static function ($date) {
    return !empty($date)
        ? date('d/m/Y', strtotime($date))
        : '-';
};

// นับจำนวนรายการเบิกจ่ายทั้งหมด
$countStmt = $conn->prepare("
    SELECT COUNT(*)
    FROM yearly_disbursements
");

$countStmt->execute();

$totalItems = (int)$countStmt->fetchColumn();
$totalDisbursements = $totalItems;


// ดึงข้อมูลรายการเบิกจ่าย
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
        d.is_on_schedule,
        d.inspection_status,
        d.notes

    FROM yearly_disbursements d

    LEFT JOIN contracts c
        ON d.contract_no = c.contract_no

    LEFT JOIN projects p
        ON d.project_id = p.project_id

    ORDER BY d.disbursement_id DESC

    LIMIT :limit OFFSET :offset
");

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$disbursements = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<style>
    /* ปุ่มดูรายละเอียด */
    .btn-view {
        display: inline-block;
        padding: 7px 12px;
        border: none;
        border-radius: 6px;
        background: #e8f1ff;
        color: #2563a6;
        cursor: pointer;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .btn-view:hover {
        background: #d5e6ff;
    }

    /* Popup */
    .disbursement-modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(0, 0, 0, 0.55);
        justify-content: center;
        align-items: center;
        padding: 20px;
    }

    .disbursement-modal.show {
        display: flex;
    }

    .disbursement-modal-content {
        background: #fff;
        width: 100%;
        max-width: 900px;
        max-height: 85vh;
        overflow-y: auto;
        border-radius: 12px;
        padding: 24px;
        position: relative;
        box-shadow: 0 10px 35px rgba(0, 0, 0, 0.2);
    }

    .disbursement-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #eee;
        padding-bottom: 15px;
        margin-bottom: 20px;
    }

    .disbursement-modal-header h3 {
        margin: 0;
        font-size: 20px;
    }

    .disbursement-modal-close {
        border: none;
        background: transparent;
        font-size: 28px;
        cursor: pointer;
        color: #666;
    }

    .disbursement-detail-section {
        margin-bottom: 22px;
    }

    .disbursement-detail-section h4 {
        font-size: 16px;
        color: #07575B;
        border-left: 4px solid #07575B;
        padding-left: 10px;
        margin-bottom: 12px;
    }

    .disbursement-detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .disbursement-detail-item {
        background: #f8fafc;
        border-radius: 7px;
        padding: 12px;
        overflow-wrap: anywhere;
    }

    .disbursement-detail-item.full {
        grid-column: 1 / -1;
    }

    .disbursement-detail-label {
        display: block;
        font-size: 12px;
        color: #777;
        margin-bottom: 5px;
    }

    .disbursement-detail-value {
        display: block;
        font-size: 14px;
        color: #222;
        white-space: normal;
    }

    @media (max-width: 600px) {
        .disbursement-detail-grid {
            grid-template-columns: 1fr;
        }

        .disbursement-modal-content {
            padding: 16px;
        }
    }
</style>


<section class="card table-panel group-page" id="disbursements">

    <!-- Page Header -->
    <div class="panel-head">

        <div>
            <div class="panel-title">
                รายการเบิกจ่าย
            </div>

            <div class="panel-sub">
                ข้อมูลการเบิกจ่ายงบประมาณและรายละเอียดการส่งมอบงานตามสัญญา
            </div>
        </div>

        <div class="table-tools">

            <input
                class="search"
                id="searchInput"
                placeholder="ค้นหาเลขที่สัญญา รหัสโครงการ หรือชื่อโครงการ..."
                oninput="filterTable()">

            <span class="group-count">
                <?= number_format($totalDisbursements) ?> รายการ
            </span>

            <a href="index.php?page=insertyearly" class="btn-save">
                + เพิ่มข้อมูลเบิกจ่าย
            </a>

        </div>
    </div>


    <!-- Disbursement Table -->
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
                    <th>จัดการ</th>
                </tr>
            </thead>

            <tbody id="projectRows">

                <?php if ($disbursements): ?>

                    <?php foreach ($disbursements as $disbursement): ?>

                        <?php
                        $modalId = 'disbursementModal_' . md5($disbursement['disbursement_id']);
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
                        <td colspan="9" style="text-align: center;">
                            ยังไม่มีข้อมูลการเบิกจ่าย
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>


    <!-- Popup รายละเอียดการเบิกจ่าย -->

    <?php foreach ($disbursements as $disbursement): ?>

        <?php
        $modalId = 'disbursementModal_' . md5($disbursement['disbursement_id']);
        ?>

        <div
            class="disbursement-modal"
            id="<?= $modalId ?>"
            onclick="closeDisbursementModal(event, '<?= $modalId ?>')">

            <div
                class="disbursement-modal-content"
                onclick="event.stopPropagation()">

                <!-- Header -->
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
                            <span class="disbursement-detail-label">เลขที่สัญญา</span>
                            <span class="disbursement-detail-value">
                                <?= $e($disbursement['contract_no']) ?>
                            </span>
                        </div>

                        <div class="disbursement-detail-item">
                            <span class="disbursement-detail-label">รหัสโครงการ</span>
                            <span class="disbursement-detail-value">
                                <?= $e($disbursement['project_id']) ?>
                            </span>
                        </div>

                        <div class="disbursement-detail-item full">
                            <span class="disbursement-detail-label">ชื่อโครงการ</span>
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
                            <span class="disbursement-detail-label">ปีงบประมาณที่เบิกจ่าย</span>
                            <span class="disbursement-detail-value">
                                <?= $e($disbursement['payout_year']) ?>
                            </span>
                        </div>

                        <div class="disbursement-detail-item">
                            <span class="disbursement-detail-label">รอบรายจ่ายงบประจำปี</span>
                            <span class="disbursement-detail-value">
                                <?= $e($disbursement['annual_expense_round']) ?>
                            </span>
                        </div>

                        <div class="disbursement-detail-item">
                            <span class="disbursement-detail-label">งวดที่</span>
                            <span class="disbursement-detail-value">
                                <?= $e($disbursement['period_no']) ?>
                            </span>
                        </div>

                        <div class="disbursement-detail-item">
                            <span class="disbursement-detail-label">เดือนที่เบิกจ่าย</span>
                            <span class="disbursement-detail-value">
                                <?= $e($disbursement['month']) ?>
                            </span>
                        </div>

                        <div class="disbursement-detail-item">
                            <span class="disbursement-detail-label">ปี พ.ศ./ค.ศ.</span>
                            <span class="disbursement-detail-value">
                                <?= $e($disbursement['year']) ?>
                            </span>
                        </div>

                        <div class="disbursement-detail-item">
                            <span class="disbursement-detail-label">ไตรมาส</span>
                            <span class="disbursement-detail-value">
                                <?= $e($disbursement['quarter_id']) ?>
                            </span>
                        </div>

                    </div>

                </div>


                <!-- 3. ข้อมูลวงเงิน -->
                <div class="disbursement-detail-section">

                    <h4>3. ข้อมูลวงเงินและการเบิกจ่าย</h4>

                    <div class="disbursement-detail-grid">

                        <div class="disbursement-detail-item">
                            <span class="disbursement-detail-label">วงเงินตามแผนงวดงาน</span>
                            <span class="disbursement-detail-value">
                                <?= number_format((float)$disbursement['plan_amount'], 2) ?> บาท
                            </span>
                        </div>

                        <div class="disbursement-detail-item">
                            <span class="disbursement-detail-label">วงเงินที่เบิกจ่ายจริงตามผลงาน</span>
                            <span class="disbursement-detail-value">
                                <?= number_format((float)$disbursement['actual_amount'], 2) ?> บาท
                            </span>
                        </div>

                        <div class="disbursement-detail-item full">
                            <span class="disbursement-detail-label">กรอบงบประมาณของปีนั้นๆ</span>
                            <span class="disbursement-detail-value">
                                <?= number_format((float)$disbursement['yearly_budget'], 2) ?> บาท
                            </span>
                        </div>

                    </div>

                </div>


                <!-- 4. ข้อมูลวันที่และสถานะ -->
                <div class="disbursement-detail-section">

                    <h4>4. ข้อมูลวันที่และสถานะการดำเนินงาน</h4>

                    <div class="disbursement-detail-grid">

                        <div class="disbursement-detail-item">
                            <span class="disbursement-detail-label">วันที่ต้องส่งมอบ/เบิกจ่ายตามสัญญา</span>
                            <span class="disbursement-detail-value">
                                <?= $formatDate($disbursement['contract_disbursement_date']) ?>
                            </span>
                        </div>

                        <div class="disbursement-detail-item">
                            <span class="disbursement-detail-label">วันส่งเอกสารขอเบิกเงินจริง</span>
                            <span class="disbursement-detail-value">
                                <?= $formatDate($disbursement['payment_submission_date']) ?>
                            </span>
                        </div>

                        <div class="disbursement-detail-item">
                            <span class="disbursement-detail-label">เป็นไปตามงวดงานหรือไม่</span>
                            <span class="disbursement-detail-value">
                                <?php
                                $scheduleStatus = $disbursement['is_on_schedule'] ?? 'PENDING';

                                echo match ($scheduleStatus) {
                                    'ON_TRACK' => 'เป็นไปตามงวดงาน',
                                    'DELAYED'  => 'ไม่เป็นไปตามงวดงาน',
                                    'PENDING'  => 'ยังไม่ระบุสถานะ',
                                    default    => 'ยังไม่ระบุสถานะ'
                                };
                                ?>
                            </span>
                        </div>

                        <div class="disbursement-detail-item">
                            <span class="disbursement-detail-label">สถานะการตรวจรับ</span>
                            <span class="disbursement-detail-value">
                                <?= $e($disbursement['inspection_status'] ?: '-') ?>
                            </span>
                        </div>

                        <div class="disbursement-detail-item full">
                            <span class="disbursement-detail-label">หมายเหตุ</span>
                            <span class="disbursement-detail-value">
                                <?= nl2br($e($disbursement['notes'] ?: '-')) ?>
                            </span>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    <?php endforeach; ?>

</section>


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