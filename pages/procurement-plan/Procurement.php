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


// ========================================
// 01. ฟังก์ชันจัดการข้อมูล
// ========================================

// Escape ข้อมูลก่อนแสดงผล
$e = static function ($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
};

// ฟังก์ชันแสดงวันที่
$formatDate = static function ($date) {
    return !empty($date)
        ? date('d/m/Y', strtotime($date))
        : '-';
};


// ========================================
// 02. นับจำนวนรายการจัดซื้อจัดจ้าง
// ========================================

$countStmt = $conn->prepare("
    SELECT COUNT(*)
    FROM procurement_plans
");

$countStmt->execute();

$totalItems = (int)$countStmt->fetchColumn();
$totalProcurement = $totalItems;


// ========================================
// 03. ดึงข้อมูลจัดซื้อจัดจ้าง
// ========================================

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
    ORDER BY pr.procurement_id ASC
    LIMIT :limit OFFSET :offset
");

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$procurements = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!-- ========================================
     04. Procurement Page
======================================== -->

<section class="group-page" id="procurement">

    <!-- Page Header -->
    <div class="page-header">

        <div>
            <h2>จัดการข้อมูลจัดซื้อจัดจ้าง</h2>
            <p> ข้อมูลการจัดซื้อจัดจ้างและเอกสารที่เกี่ยวข้องกับโครงการ</p>
        </div>

        <div class="page-breadcrumb">
            การดำเนินงาน / จัดซื้อจัดจ้าง
        </div>

    </div>


    <!-- ========================================
         05. Procurement Table Card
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

                <input
                    class="search"
                    id="searchInput"
                    placeholder="ค้นหารหัสโครงการหรือชื่อโครงการ..."
                    oninput="filterTable()">

                <span class="group-count">
                    <?= number_format($totalProcurement) ?> รายการ
                </span>

                <a href="index.php?page=insertprocurement" class="btn-save">
                    + เพิ่มข้อมูลจัดซื้อจัดจ้าง
                </a>

            </div>

        </div>


        <!-- ========================================
             06. Procurement Table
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

                    <?php if ($procurements): ?>

                        <?php foreach ($procurements as $procurement): ?>

                            <?php
                            $modalId = 'procurementModal_' . (int)$procurement['procurement_id'];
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
                                        href="index.php?page=editprocurement&id=<?= urlencode($procurement['procurement_id']) ?>"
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
                                ยังไม่มีข้อมูลจัดซื้อจัดจ้าง
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>


        <!-- ========================================
             07. Procurement Detail Popup
        ======================================== -->

        <?php foreach ($procurements as $procurement): ?>

            <?php
            $modalId = 'procurementModal_' . (int)$procurement['procurement_id'];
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
                         07.1 ข้อมูลทั่วไป
                    ======================================== -->

                    <div class="procurement-detail-section">

                        <h4>1. ข้อมูลทั่วไป</h4>

                        <div class="procurement-detail-grid">

                            <div class="procurement-detail-item">
                                <span class="procurement-detail-label">รหัสโครงการ</span>

                                <span class="procurement-detail-value">
                                    <?= $e($procurement['project_id']) ?>
                                </span>
                            </div>


                            <div class="procurement-detail-item">
                                <span class="procurement-detail-label">ชื่อโครงการ</span>

                                <span class="procurement-detail-value">
                                    <?= $e($procurement['project_name'] ?? '-') ?>
                                </span>
                            </div>


                            <div class="procurement-detail-item">
                                <span class="procurement-detail-label">ปีงบประมาณคณะกรรมการ</span>

                                <span class="procurement-detail-value">
                                    <?= $e($procurement['fiscal_year_committee'] ?? '-') ?>
                                </span>
                            </div>


                            <div class="procurement-detail-item">
                                <span class="procurement-detail-label">วงเงินที่จะลงนามในสัญญา</span>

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
                                <span class="procurement-detail-label">วันยื่นข้อเสนอ</span>

                                <span class="procurement-detail-value">
                                    <?= $formatDate($procurement['submission_date']) ?>
                                </span>
                            </div>

                        </div>

                    </div>


                    <!-- ========================================
                         07.2 เอกสารจัดซื้อจัดจ้าง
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
                         07.3 ความคิดเห็นและการอุทธรณ์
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
                         07.4 เอกสารอ้างอิงคณะกรรมการ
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
     08. JavaScript: Procurement Popup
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