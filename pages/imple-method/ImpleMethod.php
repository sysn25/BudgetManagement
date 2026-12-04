<?php

/**
 * Imple Method List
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
            imple_method_id LIKE :imple_method_id
            OR imple_method_name LIKE :imple_method_name
    ";

    $keyword = '%' . $search . '%';

    $params = [
        ':imple_method_id'   => $keyword,
        ':imple_method_name' => $keyword
    ];
}


// ========================================
// 03. นับจำนวนข้อมูลทั้งหมด
// ========================================

$countSQL = "
    SELECT COUNT(*)
    FROM imple_methods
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
// 05. ดึงข้อมูลวิธีดำเนินการ
// ========================================

$sql = "
    SELECT
        imple_method_id,
        imple_method_name
    FROM imple_methods
    $whereSQL
    ORDER BY imple_method_id ASC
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

$impleMethods = $stmt->fetchAll(PDO::FETCH_ASSOC);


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
            <h2>จัดการวิธีดำเนินการ</h2>
            <p>จัดการข้อมูลพื้นฐานของวิธีดำเนินการในระบบ</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลพื้นฐาน / วิธีดำเนินการ
        </div>

    </div>


    <!-- ========================================
         08. Add Imple Method Form
    ======================================== -->

    <div class="card group-form-card">

        <div class="section-heading">

            <div>
                <h3>เพิ่มวิธีดำเนินการ</h3>
                <p>กรอกรหัสและชื่อวิธีดำเนินการเพื่อเพิ่มข้อมูล</p>
            </div>

        </div>

        <form action="actions/imple-method/insert.php" method="POST">

            <div class="form-grid">

                <div class="form-group">

                    <label>รหัสวิธีดำเนินการ</label>

                    <input
                        type="text"
                        name="imple_method_id"
                        maxlength="50"
                        placeholder="เช่น GP001"
                        required>

                </div>

                <div class="form-group">

                    <label>ชื่อวิธีดำเนินการ</label>

                    <input
                        type="text"
                        name="imple_method_name"
                        maxlength="255"
                        placeholder="กรอกชื่อวิธีดำเนินการ"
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
                    name="save_imple"
                    class="btn-save">
                    + เพิ่มวิธีดำเนินการ
                </button>

            </div>

        </form>

    </div>


    <!-- ========================================
         09. Imple Method Table
    ======================================== -->

    <div class="card table-panel group-page">

        <!-- Panel Header -->

        <div class="panel-head">

            <div>
                <div class="panel-title">
                    รายการวิธีดำเนินการ
                </div>

                <div class="panel-sub">
                    ข้อมูลวิธีดำเนินการที่บันทึกไว้ในระบบ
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
                        value="<?= $e($_GET['page'] ?? 'implemethod') ?>">

                    <input
                        type="text"
                        name="search"
                        class="search"
                        placeholder="ค้นหารหัสหรือชื่อวิธีดำเนินการ..."
                        value="<?= $e($search) ?>">

                    <button
                        type="submit"
                        class="btn-view">
                        ค้นหา
                    </button>

                </form>


                <?php if ($search !== ''): ?>

                    <a
                        href="index.php?page=<?= urlencode($_GET['page'] ?? 'implemethod') ?>"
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
                        <th>รหัสวิธีดำเนินการ</th>
                        <th>ชื่อวิธีดำเนินการ</th>
                        <th width="150">จัดการ</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if (!empty($impleMethods)): ?>

                        <?php foreach ($impleMethods as $index => $impleMethod): ?>

                            <tr>

                                <!-- ลำดับ -->

                                <td>
                                    <?= $offset + $index + 1 ?>
                                </td>


                                <!-- รหัสวิธีดำเนินการ -->

                                <td>
                                    <span class="group-id">
                                        <?= $e($impleMethod['imple_method_id']) ?>
                                    </span>
                                </td>


                                <!-- ชื่อวิธีดำเนินการ -->

                                <td>
                                    <?= $e($impleMethod['imple_method_name']) ?>
                                </td>


                                <!-- จัดการข้อมูล -->

                                <td>

                                    <a
                                        href="index.php?page=editimple&id=<?= urlencode($impleMethod['imple_method_id']) ?>"
                                        class="btn-edit">
                                        แก้ไข
                                    </a>

                                    <form
                                        action="actions/imple-method/delete.php"
                                        method="POST"
                                        onsubmit="return confirmDelete(event)">

                                        <input
                                            type="hidden"
                                            name="imple_method_id"
                                            value="<?= $e($impleMethod['imple_method_id']) ?>">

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

                                    ไม่พบข้อมูลวิธีดำเนินการที่ค้นหา

                                <?php else: ?>

                                    ยังไม่มีข้อมูลวิธีดำเนินการ

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</section>