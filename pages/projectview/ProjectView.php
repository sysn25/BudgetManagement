
<?php

/**
 * @var int $perPage
 * @var int $currentPage
 * @var int $offset
 */

// ==========================================
// 1. ฟังก์ชันช่วยจัดการข้อมูล
// ==========================================

// ป้องกัน HTML Injection
$e = static function ($value) {
    return htmlspecialchars((string)($value ?? '-'), ENT_QUOTES, 'UTF-8');
};

// แสดงวันที่
$formatDate = static function ($date) {
    return !empty($date)
        ? date('d/m/Y', strtotime($date))
        : '-';
};


// ==========================================
// 2. รับตัวกรองสถานะการจัดสรร
// ==========================================

$allocationStatus = $_GET['allocation_status'] ?? 'all';

// ตรวจสอบค่าที่อนุญาต
$allowedStatuses = ['all', 'allocated', 'not_allocated'];

if (!in_array($allocationStatus, $allowedStatuses, true)) {
    $allocationStatus = 'all';
}


// กำหนดเงื่อนไข SQL
$whereSQL = '';

if ($allocationStatus === 'allocated') {

    $whereSQL = 'WHERE p.allocated_budget > 0';

} elseif ($allocationStatus === 'not_allocated') {

    $whereSQL = 'WHERE p.allocated_budget IS NULL OR p.allocated_budget <= 0';

}


// ==========================================
// 3. นับจำนวนโครงการตามตัวกรอง
// ==========================================

$countStmt = $conn->prepare("
    SELECT COUNT(*)
    FROM projects p
    $whereSQL
");

$countStmt->execute();

$totalItems = (int)$countStmt->fetchColumn();

$totalProjects = $totalItems;


// ==========================================
// 4. คำนวณ Pagination
// ==========================================

$totalPages = (int)ceil($totalItems / $perPage);

// ป้องกันเลขหน้าเกินจำนวนหน้าที่มี
if ($totalPages > 0 && $currentPage > $totalPages) {
    $currentPage = $totalPages;
}

// กรณีไม่มีข้อมูล
if ($totalPages === 0) {
    $currentPage = 1;
}

// คำนวณ OFFSET ใหม่
$offset = ($currentPage - 1) * $perPage;


// ==========================================
// 5. ดึงข้อมูลโครงการ
// ==========================================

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

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);


// ==========================================
// 6. ข้อความสถานะการจัดสรร
// ==========================================

$getAllocationStatus = static function ($budget) {

    if ((float)$budget > 0) {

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

<!-- ==========================================
     ส่วนแสดงโครงการที่ได้รับจัดสรร
========================================== -->

<section class="group-page" id="projects">

    <div class="page-header">

        <div>
            <h2>โครงการที่ได้รับจัดสรรงบประมาณ</h2>
            <p>แสดงรายละเอียดโครงการและงบประมาณที่ได้รับจัดสรร</p>
        </div>

        <div class="page-breadcrumb">
            การบริหารโครงการ / โครงการที่ได้รับจัดสรร
        </div>

    </div>


    <div class="card table-panel group-page">

        <!-- Page Header -->

        <div class="panel-head">

            <div>

                <div class="panel-title">
                    รายการโครงการ
                </div>

                <div class="panel-sub">
                    ข้อมูลโครงการและสถานะการได้รับจัดสรรงบประมาณ
                </div>

            </div>


            <div class="table-tools">

                <!-- ค้นหาโครงการ -->

                <input
                    class="search"
                    id="searchInput"
                    placeholder="ค้นหาชื่อหรือรหัสโครงการ..."
                    oninput="filterTable()">


                <!-- ตัวกรองการจัดสรร -->

                <form method="GET" action="index.php">

                    <input
                        type="hidden"
                        name="page"
                        value="projectdetail">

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

                </form>


                <!-- จำนวนรายการ -->

                <span class="group-count">
                    <?= number_format($totalProjects) ?> รายการ
                </span>

            </div>

        </div>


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

                            $modalId = 'projectModal_' . md5($project['project_id']);

                            $allocation = $getAllocationStatus(
                                $project['allocated_budget']
                            );

                            ?>

                            <tr>

                                <!-- รหัสโครงการ -->

                                <td>
                                    <?= $e($project['project_id']) ?>
                                </td>


                                <!-- ชื่อโครงการ -->

                                <td class="project-name">
                                    <?= $e($project['project_name']) ?>
                                </td>


                                <!-- ปีงบประมาณ -->

                                <td>
                                    <?= $e($project['fiscal_year']) ?>
                                </td>


                                <!-- กลุ่มโครงการ -->

                                <td>
                                    <?= $e($project['project_group_name']) ?>
                                </td>


                                <!-- งบประมาณจัดสรร -->

                                <td class="money">
                                    <?= number_format((float)$project['allocated_budget'], 2) ?>
                                </td>


                                <!-- สถานะการจัดสรร -->

                                <td>

                                    <span class="schedule-status <?= $allocation['class'] ?>">
                                        <?= $e($allocation['text']) ?>
                                    </span>

                                </td>


                                <!-- ดูรายละเอียด -->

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
                            <td colspan="7" style="text-align: center;">
                                ไม่พบข้อมูลโครงการตามเงื่อนไขที่เลือก
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>


        <!-- ==========================================
             Popup รายละเอียดโครงการ
        ========================================== -->

        <?php foreach ($projects as $project): ?>

            <?php

            $modalId = 'projectModal_' . md5($project['project_id']);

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


                    <!-- Header -->

                    <div class="disbursement-modal-header">

                        <div>

                            <h3>รายละเอียดโครงการ</h3>

                            <small>
                                รหัสโครงการ: <?= $e($project['project_id']) ?>
                            </small>

                        </div>


                        <button
                            type="button"
                            class="disbursement-modal-close"
                            onclick="closeProjectModal(null, '<?= $modalId ?>')">

                            &times;

                        </button>

                    </div>


                    <!-- 1. ข้อมูลทั่วไป -->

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


                    <!-- 2. ข้อมูลงบประมาณ -->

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
                                    <?= number_format((float)$project['budget_request'], 2) ?> บาท
                                </span>

                            </div>


                            <div class="disbursement-detail-item">

                                <span class="disbursement-detail-label">
                                    งบประมาณที่ได้รับจัดสรร
                                </span>

                                <span class="disbursement-detail-value">
                                    <?= number_format((float)$project['allocated_budget'], 2) ?> บาท
                                </span>

                            </div>

                        </div>

                    </div>


                    <!-- 3. ข้อมูลแผนงานและวิธีดำเนินการ -->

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


                    <!-- 4. ข้อมูลเพิ่มเติม -->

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

</section>


<!-- ==========================================
     JavaScript Popup
========================================== -->

<script>

// เปิด Popup
function openProjectModal(id) {

    const modal = document.getElementById(id);

    if (modal) {
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }

}


// ปิด Popup
function closeProjectModal(event, id) {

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
