<?php

/**
 * Status Project List
 *
 * ตัวแปรจาก layout.php
 *
 * @var PDO $conn
 * @var int $perPage
 * @var int $currentPage
 * @var int $offset
 */


// ========================================
// 01. กำหนดค่าระบบค้นหา
// ========================================

$search = trim($_GET['search'] ?? '');


// ========================================
// 02. กำหนดเงื่อนไข SQL
// ========================================

$whereSQL = '';
$params = [];

if ($search !== '') {

    $whereSQL = "
        WHERE
            status_id LIKE :status_id
            OR project_status LIKE :project_status
            OR status_outcome LIKE :status_outcome
    ";

    $keyword = '%' . $search . '%';

    $params = [
        ':status_id'      => $keyword,
        ':project_status' => $keyword,
        ':status_outcome' => $keyword
    ];
}


// ========================================
// 03. นับจำนวนข้อมูลทั้งหมด
// ========================================

$countSQL = "
    SELECT COUNT(*)
    FROM status_projects
    $whereSQL
";

$countStmt = $conn->prepare($countSQL);

foreach ($params as $key => $value) {
    $countStmt->bindValue($key, $value, PDO::PARAM_STR);
}

$countStmt->execute();

$totalItems = (int) $countStmt->fetchColumn();


// ========================================
// 04. กำหนด Pagination
// ========================================

$perPage = max(1, (int)($perPage ?? 10));
$currentPage = max(1, (int)($currentPage ?? 1));
$offset = max(0, (int)($offset ?? 0));


// ========================================
// 05. ดึงข้อมูลสถานะโครงการ
// ========================================

$sql = "
    SELECT
        status_id,
        project_status,
        status_outcome
    FROM status_projects
    $whereSQL
    ORDER BY status_id ASC
    LIMIT :limit OFFSET :offset
";

$stmt = $conn->prepare($sql);

// Bind ค่าค้นหา
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value, PDO::PARAM_STR);
}

// Bind Pagination
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$statusProjects = $stmt->fetchAll(PDO::FETCH_ASSOC);


// ========================================
// 06. ฟังก์ชันป้องกัน HTML Injection
// ========================================

$e = static function ($value) {
    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};

?>

<section class="group-page">

    <!-- ========================================
         07. Page Header
    ======================================== -->

    <div class="page-header">

        <div>
            <h2>จัดการสถานะโครงการ</h2>
            <p>จัดการข้อมูลพื้นฐานของสถานะโครงการในระบบ</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลพื้นฐาน / สถานะโครงการ
        </div>

    </div>


    <!-- ========================================
         08. Add Status Form
    ======================================== -->

    <div class="card group-form-card">

        <div class="section-heading">

            <div>
                <h3>เพิ่มสถานะโครงการ</h3>
                <p>กรอกรหัสและสถานะโครงการเพื่อเพิ่มข้อมูล</p>
            </div>

        </div>

        <form action="actions/status-project/insert.php" method="POST">

            <div class="form-grid">

                <div class="form-group">

                    <label>รหัสสถานะโครงการ</label>

                    <input
                        type="text"
                        name="status_id"
                        maxlength="50"
                        placeholder="เช่น GP001"
                        required>

                </div>

                <div class="form-group">

                    <label>ชื่อสถานะโครงการ</label>

                    <input
                        type="text"
                        name="project_status"
                        maxlength="255"
                        placeholder="กรอกชื่อสถานะโครงการ"
                        required>

                </div>

            </div>


            <!-- ผลการติดตามสถานะโครงการ -->

            <div class="form-group mt-4">

                <label>ผลการติดตามสถานะโครงการ</label>

                <input
                    type="text"
                    name="status_outcome"
                    maxlength="255"
                    placeholder="กรอกชื่อผลการติดตามสถานะโครงการ">

            </div>


            <!-- Form Actions -->

            <div class="form-actions mt-4">

                <button
                    type="reset"
                    class="btn-reset">
                    ล้างข้อมูล
                </button>

                <button
                    type="submit"
                    name="save_status"
                    class="btn-save">
                    + เพิ่มสถานะโครงการ
                </button>

            </div>

        </form>

    </div>


    <!-- ========================================
         09. Status Project Table
    ======================================== -->

    <div class="card table-panel group-page">

        <!-- Panel Header -->

        <div class="panel-head">

            <div>
                <div class="panel-title">
                    รายการสถานะโครงการ
                </div>

                <div class="panel-sub">
                    ข้อมูลสถานะโครงการที่บันทึกไว้ในระบบ
                </div>
            </div>


            <!-- Search -->

            <div class="table-tools">

                <form
                    action="index.php"
                    method="GET"
                    class="search-box">

                    <input
                        type="hidden"
                        name="page"
                        value="<?= $e($_GET['page'] ?? 'status') ?>">

                    <input
                        type="text"
                        name="search"
                        class="search"
                        placeholder="ค้นหารหัส ชื่อ หรือผลการติดตาม..."
                        value="<?= $e($search) ?>">

                    <button
                        type="submit"
                        class="btn-view">
                        ค้นหา
                    </button>

                </form>


                <?php if ($search !== ''): ?>

                    <a
                        href="index.php?page=<?= urlencode($_GET['page'] ?? 'status') ?>"
                        class="btn-view" style="text-decoration:none;">
                        ล้างค้นหา
                    </a>

                <?php endif; ?>


                <span class="group-count">
                    <?= number_format($totalItems) ?> รายการ
                </span>

            </div>

        </div>


        <!-- Search Result -->

        <?php if ($search !== ''): ?>

            <div class="panel-sub" style="margin-bottom: 12px;">

                ผลการค้นหา:
                <strong><?= $e($search) ?></strong>

                พบ <?= number_format($totalItems) ?> รายการ

            </div>

        <?php endif; ?>


        <!-- Data Table -->

        <div class="table-wrap">

            <table class="group-table">

                <thead>

                    <tr>
                        <th width="70">ลำดับ</th>
                        <th>รหัสสถานะโครงการ</th>
                        <th>ชื่อสถานะโครงการ</th>
                        <th>ผลการติดตามสถานะโครงการ</th>
                        <th width="150">จัดการ</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if (!empty($statusProjects)): ?>

                        <?php foreach ($statusProjects as $index => $statusProject): ?>

                            <tr>

                                <!-- ลำดับ -->

                                <td>
                                    <?= $offset + $index + 1 ?>
                                </td>


                                <!-- รหัสสถานะโครงการ -->

                                <td>
                                    <span class="group-id">
                                        <?= $e($statusProject['status_id']) ?>
                                    </span>
                                </td>


                                <!-- ชื่อสถานะโครงการ -->

                                <td>
                                    <?= $e($statusProject['project_status']) ?>
                                </td>


                                <!-- ผลการติดตามสถานะโครงการ -->

                                <td>
                                    <?= $e($statusProject['status_outcome']) ?>
                                </td>


                                <!-- จัดการข้อมูล -->

                                <td>

                                    <a
                                        href="index.php?page=editstatus&id=<?= urlencode($statusProject['status_id']) ?>"
                                        class="btn-edit">
                                        แก้ไข
                                    </a>

                                    <form
                                        action="actions/status-project/delete.php"
                                        method="POST"
                                        onsubmit="return confirmDelete(event)">

                                        <input
                                            type="hidden"
                                            name="status_id"
                                            value="<?= $e($statusProject['status_id']) ?>">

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

                            <td colspan="5" class="empty-data">

                                <?php if ($search !== ''): ?>

                                    ไม่พบข้อมูลสถานะโครงการที่ค้นหา

                                <?php else: ?>

                                    ยังไม่มีข้อมูลสถานะโครงการ

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</section>