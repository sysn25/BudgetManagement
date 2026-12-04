<?php

/**
 * Work Plan List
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
            plan_id LIKE :plan_id
            OR plan_name LIKE :plan_name
    ";

    $keyword = '%' . $search . '%';

    $params = [
        ':plan_id'   => $keyword,
        ':plan_name' => $keyword
    ];
}


// ========================================
// 03. นับจำนวนข้อมูลทั้งหมด
// ========================================

$countSQL = "
    SELECT COUNT(*)
    FROM work_plans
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

// ใช้ค่าจาก layout.php
$perPage = max(1, (int)($perPage ?? 10));
$currentPage = max(1, (int)($currentPage ?? 1));
$offset = max(0, (int)($offset ?? 0));


// ========================================
// 05. ดึงข้อมูลแผนงาน
// ========================================

$sql = "
    SELECT
        plan_id,
        plan_name
    FROM work_plans
    $whereSQL
    ORDER BY plan_id ASC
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

$workPlans = $stmt->fetchAll(PDO::FETCH_ASSOC);


// ========================================
// 06. เตรียมฟังก์ชันป้องกัน HTML Injection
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
            <h2>จัดการแผนงาน</h2>
            <p>จัดการข้อมูลพื้นฐานของแผนงานในระบบ</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลพื้นฐาน / แผนงาน
        </div>

    </div>


    <!-- ========================================
         08. Add Work Plan Form
    ======================================== -->

    <div class="card group-form-card">

        <div class="section-heading">

            <div>
                <h3>เพิ่มแผนงาน</h3>
                <p>กรอกรหัสและชื่อแผนงานเพื่อเพิ่มข้อมูล</p>
            </div>

        </div>

        <form action="actions/work-plan/insert.php" method="POST">

            <div class="form-grid">

                <div class="form-group">

                    <label>รหัสแผนงาน</label>

                    <input
                        type="text"
                        name="plan_id"
                        maxlength="50"
                        placeholder="เช่น GP001"
                        required>

                </div>

                <div class="form-group">

                    <label>ชื่อแผนงาน</label>

                    <input
                        type="text"
                        name="plan_name"
                        maxlength="255"
                        placeholder="กรอกชื่อแผนงาน"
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
                    name="save_plan"
                    class="btn-save">
                    + เพิ่มแผนงาน
                </button>

            </div>

        </form>

    </div>


    <!-- ========================================
         09. Work Plan Table
    ======================================== -->

    <div class="card table-panel group-page">

        <!-- Panel Header -->

        <div class="panel-head">

            <div>
                <div class="panel-title">
                    รายการแผนงาน
                </div>

                <div class="panel-sub">
                    ข้อมูลแผนงานที่บันทึกไว้ในระบบ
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
                        value="<?= $e($_GET['page'] ?? 'workplan') ?>">

                    <input
                        type="text"
                        name="search"
                        class="search"
                        placeholder="ค้นหารหัสหรือชื่อแผนงาน..."
                        value="<?= $e($search) ?>">

                    <button
                        type="submit"
                        class="btn-view">
                        ค้นหา
                    </button>

                </form>


                <?php if ($search !== ''): ?>

                    <a
                        href="index.php?page=<?= urlencode($_GET['page'] ?? 'workplan') ?>"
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
                        <th>รหัสแผนงาน</th>
                        <th>ชื่อแผนงาน</th>
                        <th width="150">จัดการ</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if (!empty($workPlans)): ?>

                        <?php foreach ($workPlans as $index => $workPlan): ?>

                            <tr>

                                <!-- ลำดับ -->

                                <td>
                                    <?= $offset + $index + 1 ?>
                                </td>


                                <!-- รหัสแผนงาน -->

                                <td>
                                    <span class="group-id">
                                        <?= $e($workPlan['plan_id']) ?>
                                    </span>
                                </td>


                                <!-- ชื่อแผนงาน -->

                                <td>
                                    <?= $e($workPlan['plan_name']) ?>
                                </td>


                                <!-- จัดการ -->

                                <td>

                                    <a
                                        href="index.php?page=editworkplan&id=<?= urlencode($workPlan['plan_id']) ?>"
                                        class="btn-edit">
                                        แก้ไข
                                    </a>

                                    <form
                                        action="actions/work-plan/delete.php"
                                        method="POST"
                                        onsubmit="return confirmDelete(event)">

                                        <input
                                            type="hidden"
                                            name="plan_id"
                                            value="<?= $e($workPlan['plan_id']) ?>">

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

                                    ไม่พบข้อมูลแผนงานที่ค้นหา

                                <?php else: ?>

                                    ยังไม่มีข้อมูลแผนงาน

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</section>