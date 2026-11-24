<?php

/**
 * @var int $perPage
 * @var int $currentPage
 * @var int $offset
 */

// ฟังก์ชันแปลงข้อความเพื่อป้องกัน HTML Injection
$e = static function ($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
};

// ฟังก์ชันแสดงวันที่
$formatDate = static function ($date) {
    return !empty($date)
        ? date('d/m/Y', strtotime($date))
        : '-';
};

// นับจำนวนสัญญาทั้งหมด
$countStmt = $conn->prepare("
    SELECT COUNT(*)
    FROM contracts
");

$countStmt->execute();

$totalItems = (int)$countStmt->fetchColumn();
$totalContracts = $totalItems;


// ดึงข้อมูลสัญญาตามหน้าปัจจุบัน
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

    ORDER BY c.contract_no ASC

    LIMIT :limit OFFSET :offset
");

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$contracts = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
.contract-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(0, 0, 0, 0.55);
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.contract-modal.show {
    display: flex;
}

.contract-modal-content {
    background: #fff;
    width: 100%;
    max-width: 850px;
    max-height: 85vh;
    overflow-y: auto;
    border-radius: 12px;
    padding: 24px;
    position: relative;
    box-shadow: 0 10px 35px rgba(0,0,0,0.2);
}

.contract-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #eee;
    padding-bottom: 15px;
    margin-bottom: 20px;
}

.contract-modal-header h3 {
    margin: 0;
    font-size: 20px;
}

.contract-modal-close {
    border: none;
    background: transparent;
    font-size: 28px;
    cursor: pointer;
    color: #666;
}

.contract-detail-section {
    margin-bottom: 22px;
}

.contract-detail-section h4 {
    font-size: 16px;
    color: #07575B;
    border-left: 4px solid #07575B;
    padding-left: 10px;
    margin-bottom: 12px;
}

.contract-detail-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}

.contract-detail-item {
    background: #f8fafc;
    border-radius: 7px;
    padding: 12px;
    overflow-wrap: anywhere;
}

.contract-detail-item.full {
    grid-column: 1 / -1;
}

.contract-detail-label {
    display: block;
    font-size: 12px;
    color: #777;
    margin-bottom: 5px;
}

.contract-detail-value {
    display: block;
    font-size: 14px;
    color: #222;
    white-space: normal;
}

@media (max-width: 600px) {
    .contract-detail-grid {
        grid-template-columns: 1fr;
    }

    .contract-modal-content {
        padding: 16px;
    }
}
</style>


<section class="card table-panel group-page" id="contracts">

    <!-- Page Header -->
    <div class="panel-head">

        <div>
            <div class="panel-title">
                รายการสัญญา
            </div>

            <div class="panel-sub">
                ข้อมูลสัญญาจ้างและรายละเอียดการทำสัญญาของโครงการ
            </div>
        </div>

        <div class="table-tools">

            <input
                class="search"
                id="searchInput"
                placeholder="ค้นหาเลขที่สัญญา รหัสโครงการ หรือชื่อโครงการ..."
                oninput="filterTable()">

            <span class="group-count">
                <?= number_format($totalContracts) ?> รายการ
            </span>

            <a href="index.php?page=insertcontract" class="btn-save">
                + เพิ่มข้อมูลสัญญา
            </a>

        </div>
    </div>


    <!-- Contract Table -->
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

                <?php if ($contracts): ?>

                    <?php foreach ($contracts as $contract): ?>

                        <?php
                        $modalId = 'contractModal_' . md5($contract['contract_no']);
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
                                <?= $e($contract['company_name'] ?? $contract['company_id']) ?>
                            </td>

                            <!-- วงเงินตามสัญญา -->
                            <td class="money">
                                <?= number_format((float)$contract['contract_amount'], 2) ?>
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
                                    href="index.php?page=editcontract&id=<?= urlencode($contract['contract_no']) ?>"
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

                                    <button type="submit" class="btn-delete">
                                        ลบ
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7" style="text-align: center;">
                            ยังไม่มีข้อมูลสัญญา
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>


    <!-- Popup รายละเอียดสัญญา -->

    <?php foreach ($contracts as $contract): ?>

        <?php
        $modalId = 'contractModal_' . md5($contract['contract_no']);
        ?>

        <div
            class="contract-modal"
            id="<?= $modalId ?>"
            onclick="closeContractModal(event, '<?= $modalId ?>')">

            <div
                class="contract-modal-content"
                onclick="event.stopPropagation()">

                <!-- Header -->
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


                <!-- 1. ข้อมูลทั่วไป -->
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
                                <?= $e($contract['company_name'] ?? $contract['company_id']) ?>
                            </span>
                        </div>

                    </div>

                </div>


                <!-- 2. ข้อมูลวงเงินและระยะเวลา -->
                <div class="contract-detail-section">

                    <h4>2. ข้อมูลวงเงินและระยะเวลาสัญญา</h4>

                    <div class="contract-detail-grid">

                        <div class="contract-detail-item">
                            <span class="contract-detail-label">
                                วงเงินตามสัญญา
                            </span>
                            <span class="contract-detail-value">
                                <?= number_format((float)$contract['contract_amount'], 2) ?> บาท
                            </span>
                        </div>

                        <div class="contract-detail-item">
                            <span class="contract-detail-label">
                                งบคงเหลือหลังลงนามสัญญา
                            </span>
                            <span class="contract-detail-value">
                                <?= $contract['remaining_budget'] !== null
                                    ? number_format((float)$contract['remaining_budget'], 2) . ' บาท'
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


                <!-- 3. ข้อมูลการส่งมอบและหมายเหตุ -->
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

</section>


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
