<?php

/**
 * Budget Type List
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
            budget_type LIKE :budget_type
            OR budget_name LIKE :budget_name
    ";

    $keyword = '%' . $search . '%';

    $params = [
        ':budget_type' => $keyword,
        ':budget_name' => $keyword
    ];
}


// ========================================
// 03. นับจำนวนข้อมูลทั้งหมด
// ========================================

$countSQL = "
    SELECT COUNT(*)
    FROM budget_types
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
// 05. ดึงข้อมูลประเภทงบประมาณ
// ========================================

$sql = "
    SELECT
        budget_type,
        budget_name
    FROM budget_types
    $whereSQL
    ORDER BY budget_type ASC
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

$budgetTypes = $stmt->fetchAll(PDO::FETCH_ASSOC);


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
            <h2>จัดการประเภทงบประมาณ</h2>
            <p>จัดการข้อมูลพื้นฐานของประเภทงบประมาณในระบบ</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลพื้นฐาน / ประเภทงบประมาณ
        </div>

    </div>


    <!-- ========================================
         08. Add Budget Type Form
    ======================================== -->

    <div class="card group-form-card">

        <div class="section-heading">

            <div>
                <h3>เพิ่มประเภทงบประมาณ</h3>
                <p>กรอกรหัสและประเภทงบประมาณเพื่อเพิ่มข้อมูล</p>
            </div>

        </div>

        <form action="actions/budget-type/insert.php" method="POST">

            <div class="form-grid">

                <div class="form-group">

                    <label>รหัสประเภทงบประมาณ</label>

                    <input
                        type="text"
                        name="budget_type"
                        maxlength="50"
                        placeholder="เช่น GP001"
                        required>

                </div>

                <div class="form-group">

                    <label>ชื่อประเภทงบประมาณ</label>

                    <input
                        type="text"
                        name="budget_name"
                        maxlength="255"
                        placeholder="กรอกชื่อประเภทงบประมาณ"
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
                    name="save_budgettype"
                    class="btn-save">
                    + เพิ่มประเภทงบประมาณ
                </button>

            </div>

        </form>

    </div>


    <!-- ========================================
         09. Budget Type Table
    ======================================== -->

    <div class="card table-panel group-page">

        <!-- Panel Header -->

        <div class="panel-head">

            <div>
                <div class="panel-title">
                    รายการประเภทงบประมาณ
                </div>

                <div class="panel-sub">
                    ข้อมูลประเภทงบประมาณที่บันทึกไว้ในระบบ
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
                        value="<?= $e($_GET['page'] ?? 'budgettype') ?>">

                    <input
                        type="text"
                        name="search"
                        class="search"
                        placeholder="ค้นหารหัสหรือชื่อประเภทงบประมาณ..."
                        value="<?= $e($search) ?>">

                    <button
                        type="submit"
                        class="btn-view">
                        ค้นหา
                    </button>

                </form>


                <?php if ($search !== ''): ?>

                    <a
                        href="index.php?page=<?= urlencode($_GET['page'] ?? 'budgettype') ?>"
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
                        <th>รหัสประเภทงบประมาณ</th>
                        <th>ชื่อประเภทงบประมาณ</th>
                        <th width="150">จัดการ</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if (!empty($budgetTypes)): ?>

                        <?php foreach ($budgetTypes as $index => $budgetType): ?>

                            <tr>

                                <!-- ลำดับ -->

                                <td>
                                    <?= $offset + $index + 1 ?>
                                </td>


                                <!-- รหัสประเภทงบประมาณ -->

                                <td>
                                    <span class="group-id">
                                        <?= $e($budgetType['budget_type']) ?>
                                    </span>
                                </td>


                                <!-- ชื่อประเภทงบประมาณ -->

                                <td>
                                    <?= $e($budgetType['budget_name']) ?>
                                </td>


                                <!-- จัดการข้อมูล -->

                                <td>

                                    <a
                                        href="index.php?page=editbudgettype&id=<?= urlencode($budgetType['budget_type']) ?>"
                                        class="btn-edit">
                                        แก้ไข
                                    </a>

                                    <form
                                        action="actions/budget-type/delete.php"
                                        method="POST"
                                        onsubmit="return confirmDelete(event)">

                                        <input
                                            type="hidden"
                                            name="budget_type"
                                            value="<?= $e($budgetType['budget_type']) ?>">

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

                                    ไม่พบข้อมูลประเภทงบประมาณที่ค้นหา

                                <?php else: ?>

                                    ยังไม่มีข้อมูลประเภทงบประมาณ

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</section>