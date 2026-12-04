<?php

/**
 * Project Group List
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
            project_group_id LIKE :project_group_id
            OR project_group_name LIKE :project_group_name
    ";

    $keyword = '%' . $search . '%';

    $params = [
        ':project_group_id'   => $keyword,
        ':project_group_name' => $keyword
    ];
}


// ========================================
// 03. นับจำนวนกลุ่มโครงการ
// ========================================

$countSQL = "
    SELECT COUNT(*)
    FROM group_project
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

// ตรวจสอบหน้าปัจจุบันไม่ให้เกินจำนวนหน้าที่มี
$totalPages = (int) ceil($totalItems / $perPage);

if ($totalPages > 0 && $currentPage > $totalPages) {
    $currentPage = $totalPages;
}

if ($totalPages === 0) {
    $currentPage = 1;
}

$offset = ($currentPage - 1) * $perPage;


// ========================================
// 05. ดึงข้อมูลกลุ่มโครงการ
// ========================================

$sql = "
    SELECT
        project_group_id,
        project_group_name
    FROM group_project
    $whereSQL
    ORDER BY project_group_id ASC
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

$groups = $stmt->fetchAll(PDO::FETCH_ASSOC);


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
            <h2>จัดการกลุ่มโครงการ</h2>
            <p>จัดการข้อมูลพื้นฐานของกลุ่มโครงการในระบบ</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลพื้นฐาน / กลุ่มโครงการ
        </div>

    </div>


    <!-- ========================================
         08. สรุปจำนวนกลุ่มโครงการ
    ======================================== -->

    <div class="card group-summary">

        <div>

            <div class="summary-label">
                กลุ่มโครงการทั้งหมด
            </div>

            <div class="summary-value">
                <?= number_format($totalItems) ?>
                <small>กลุ่ม</small>
            </div>

            <div class="summary-foot">
                จำนวนข้อมูลกลุ่มโครงการในระบบ
            </div>

        </div>

    </div>


    <!-- ========================================
         09. ฟอร์มเพิ่มกลุ่มโครงการ
    ======================================== -->

    <div class="card group-form-card">

        <div class="section-heading">

            <div>
                <h3>เพิ่มกลุ่มโครงการ</h3>
                <p>กรอกรหัสและชื่อกลุ่มโครงการเพื่อเพิ่มข้อมูล</p>
            </div>

        </div>

        <form action="actions/project-group/insert.php" method="POST">

            <div class="form-grid">

                <div class="form-group">

                    <label>รหัสกลุ่มโครงการ</label>

                    <input
                        type="text"
                        name="project_group_id"
                        maxlength="50"
                        placeholder="เช่น GP001"
                        required>

                </div>

                <div class="form-group">

                    <label>ชื่อกลุ่มโครงการ</label>

                    <input
                        type="text"
                        name="project_group_name"
                        maxlength="255"
                        placeholder="กรอกชื่อกลุ่มโครงการ"
                        required>

                </div>

            </div>

            <div class="form-actions">

                <button
                    type="reset"
                    class="btn-reset">
                    ล้างข้อมูล
                </button>

                <button
                    type="submit"
                    name="save_group"
                    class="btn-save">
                    + เพิ่มกลุ่มโครงการ
                </button>

            </div>

        </form>

    </div>


    <!-- ========================================
         10. ตารางรายการกลุ่มโครงการ
    ======================================== -->

    <div class="card table-panel group-page">

        <!-- Panel Header -->

        <div class="panel-head">

            <div>
                <div class="panel-title">
                    รายการกลุ่มโครงการ
                </div>

                <div class="panel-sub">
                    ข้อมูลกลุ่มโครงการที่บันทึกไว้ในระบบ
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
                        value="<?= $e($_GET['page'] ?? 'projectgroup') ?>">

                    <input
                        type="text"
                        name="search"
                        class="search"
                        placeholder="ค้นหารหัสหรือชื่อกลุ่มโครงการ..."
                        value="<?= $e($search) ?>">

                    <button
                        type="submit"
                        class="btn-view">
                        ค้นหา
                    </button>

                </form>


                <?php if ($search !== ''): ?>

                    <a
                        href="index.php?page=<?= urlencode($_GET['page'] ?? 'projectgroup') ?>"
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
                        <th>รหัสกลุ่มโครงการ</th>
                        <th>ชื่อกลุ่มโครงการ</th>
                        <th width="150">จัดการ</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if (!empty($groups)): ?>

                        <?php foreach ($groups as $index => $group): ?>

                            <tr>

                                <!-- ลำดับ -->

                                <td>
                                    <?= $offset + $index + 1 ?>
                                </td>


                                <!-- รหัสกลุ่มโครงการ -->

                                <td>
                                    <span class="group-id">
                                        <?= $e($group['project_group_id']) ?>
                                    </span>
                                </td>


                                <!-- ชื่อกลุ่มโครงการ -->

                                <td>
                                    <?= $e($group['project_group_name']) ?>
                                </td>


                                <!-- จัดการข้อมูล -->

                                <td>

                                    <a
                                        href="index.php?page=editprojectgroup&id=<?= urlencode($group['project_group_id']) ?>"
                                        class="btn-edit">
                                        แก้ไข
                                    </a>

                                    <form
                                        action="actions/project-group/delete.php"
                                        method="POST"
                                        onsubmit="return confirmDelete(event)">

                                        <input
                                            type="hidden"
                                            name="project_group_id"
                                            value="<?= $e($group['project_group_id']) ?>">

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

                            <td colspan="4" class="empty-data">

                                <?php if ($search !== ''): ?>

                                    ไม่พบข้อมูลกลุ่มโครงการที่ค้นหา

                                <?php else: ?>

                                    ยังไม่มีข้อมูลกลุ่มโครงการ

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</section>