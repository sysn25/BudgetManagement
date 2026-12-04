<?php

/**
 * Responsible Group List
 *
 * ตัวแปรจาก layout.php
 *
 * @var PDO $conn
 * @var int $perPage
 * @var int $currentPage
 * @var int $offset
 */


// ========================================
// 01. รับค่าค้นหา
// ========================================

$search = trim($_GET['search'] ?? '');

$search = mb_substr($search, 0, 100);


// ========================================
// 02. สร้างเงื่อนไขค้นหา
// ========================================

$whereSQL = '';

$params = [];

if ($search !== '') {

    $whereSQL = "
        WHERE
            resp_group_id LIKE :resp_group_id

            OR resp_group_name LIKE :resp_group_name
    ";

    $keyword = '%' . $search . '%';

    $params = [
        ':resp_group_id'   => $keyword,
        ':resp_group_name' => $keyword
    ];
}


// ========================================
// 03. นับจำนวนกลุ่มผู้รับผิดชอบ
// ========================================

$countStmt = $conn->prepare("

    SELECT COUNT(*)

    FROM resp_groups

    $whereSQL

");


// Bind ค่าค้นหา
foreach ($params as $key => $value) {

    $countStmt->bindValue(
        $key,
        $value,
        PDO::PARAM_STR
    );
}

$countStmt->execute();

$totalItems = (int) $countStmt->fetchColumn();

$totalRespGroups = $totalItems;


// ========================================
// 04. Pagination
// ========================================

// จำนวนรายการต่อหน้า
$perPage = max(1, (int)($perPage ?? 10));

// คำนวณจำนวนหน้า
$totalPages = (int) ceil($totalItems / $perPage);

// ตรวจสอบหน้าปัจจุบัน
$currentPage = max(1, (int)($_GET['p'] ?? 1));

// ป้องกันหน้าที่เกินจำนวนหน้าทั้งหมด
if ($totalPages > 0 && $currentPage > $totalPages) {

    $currentPage = $totalPages;
}

// กรณีไม่มีข้อมูล
if ($totalPages === 0) {

    $currentPage = 1;
}

// คำนวณตำแหน่งข้อมูล
$offset = ($currentPage - 1) * $perPage;


// ========================================
// 05. ดึงข้อมูลกลุ่มผู้รับผิดชอบ
// ========================================

$stmt = $conn->prepare("

    SELECT

        resp_group_id,

        resp_group_name

    FROM resp_groups

    $whereSQL

    ORDER BY resp_group_id ASC

    LIMIT :limit OFFSET :offset

");


// Bind ค่าค้นหา
foreach ($params as $key => $value) {

    $stmt->bindValue(
        $key,
        $value,
        PDO::PARAM_STR
    );
}


// Bind Pagination
$stmt->bindValue(
    ':limit',
    (int)$perPage,
    PDO::PARAM_INT
);

$stmt->bindValue(
    ':offset',
    (int)$offset,
    PDO::PARAM_INT
);


$stmt->execute();

$respGroups = $stmt->fetchAll(PDO::FETCH_ASSOC);


// ========================================
// 06. กำหนด Route ปัจจุบัน
// ========================================

$currentRoute = $_GET['page'] ?? '';

?>

<section class="group-page" id="resp-groups">


    <!-- ========================================
         07. Page Header
    ======================================== -->

    <div class="page-header">

        <div>

            <h2>จัดการกลุ่มผู้รับผิดชอบโครงการ</h2>

            <p>
                จัดการข้อมูลพื้นฐานของกลุ่มผู้รับผิดชอบโครงการในระบบ
            </p>

        </div>

        <div class="page-breadcrumb">
            ข้อมูลพื้นฐาน / กลุ่มผู้รับผิดชอบโครงการ
        </div>

    </div>


    <!-- ========================================
         08. Add Responsible Group Form
    ======================================== -->

    <div class="card group-form-card">

        <div class="section-heading">

            <div>

                <h3>เพิ่มกลุ่มผู้รับผิดชอบโครงการ</h3>

                <p>
                    กรอกรหัสและชื่อกลุ่มผู้รับผิดชอบเพื่อเพิ่มข้อมูล
                </p>

            </div>

        </div>


        <form
            action="actions/resp-group/insert.php"
            method="POST">

            <div class="form-grid">


                <!-- รหัสกลุ่มผู้รับผิดชอบ -->

                <div class="form-group">

                    <label>รหัสกลุ่มผู้รับผิดชอบโครงการ</label>

                    <input
                        type="text"
                        name="resp_group_id"
                        maxlength="50"
                        placeholder="เช่น RG001"
                        required>

                </div>


                <!-- ชื่อกลุ่มผู้รับผิดชอบ -->

                <div class="form-group">

                    <label>ชื่อกลุ่มผู้รับผิดชอบโครงการ</label>

                    <input
                        type="text"
                        name="resp_group_name"
                        maxlength="255"
                        placeholder="กรอกชื่อกลุ่มงาน/สำนัก/กอง"
                        required>

                </div>


            </div>


            <!-- Form Actions -->

            <div class="form-actions">

                <button
                    type="reset"
                    class="btn-reset">
                    ล้างข้อมูล
                </button>

                <button
                    type="submit"
                    name="save_resp_group"
                    class="btn-save">
                    + เพิ่มกลุ่มผู้รับผิดชอบ
                </button>

            </div>

        </form>

    </div>


    <!-- ========================================
         09. Responsible Group Table Panel
    ======================================== -->

    <div class="card table-panel group-page">


        <!-- Panel Header -->

        <div class="panel-head">

            <div>

                <div class="panel-title">
                    รายการกลุ่มผู้รับผิดชอบโครงการ
                </div>

                <div class="panel-sub">
                    ข้อมูลกลุ่มผู้รับผิดชอบที่บันทึกไว้ในระบบ
                </div>

            </div>


            <!-- Table Tools -->

            <div class="table-tools">


                <!-- Search Form -->

                <form
                    method="GET"
                    action="index.php"
                    class="search-box">

                    <input
                        type="hidden"
                        name="page"
                        value="<?= htmlspecialchars(
                                    $currentRoute,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>">

                    <input
                        class="search"
                        type="text"
                        id="searchInput"
                        name="search"
                        value="<?= htmlspecialchars(
                                    $search,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                        placeholder="ค้นหารหัสหรือชื่อกลุ่มผู้รับผิดชอบ...">

                    <button
                        type="submit"
                        class="btn-view">
                        ค้นหา
                    </button>

                </form>


                <!-- Clear Search -->

                <?php if ($search !== ''): ?>

                    <a
                        href="index.php?page=<?= urlencode($currentRoute) ?>"
                        class="btn-view"
                        style="text-decoration:none;">
                        ล้างค้นหา
                    </a>

                <?php endif; ?>


                <!-- Total Responsible Groups -->

                <span class="group-count">

                    <?= number_format($totalRespGroups) ?> รายการ

                </span>


            </div>

        </div>


        <!-- Search Result Information -->

        <?php if ($search !== ''): ?>

            <div class="panel-sub" style="padding: 0 20px 12px;">

                ผลการค้นหา:

                <strong>
                    <?= htmlspecialchars(
                        $search,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </strong>

                พบ <?= number_format($totalRespGroups) ?> รายการ

            </div>

        <?php endif; ?>


        <!-- ========================================
             10. Responsible Group Table
        ======================================== -->

        <div class="table-wrap">

            <table>

                <thead>

                    <tr>

                        <th>ลำดับ</th>

                        <th>รหัสกลุ่มผู้รับผิดชอบ</th>

                        <th>ชื่อกลุ่มผู้รับผิดชอบ</th>

                        <th>จัดการ</th>

                    </tr>

                </thead>


                <tbody id="respGroupRows">


                    <?php if (!empty($respGroups)): ?>


                        <?php foreach ($respGroups as $index => $row): ?>


                            <tr>


                                <!-- ลำดับ -->

                                <td>

                                    <?= $offset + $index + 1 ?>

                                </td>


                                <!-- รหัสกลุ่มผู้รับผิดชอบ -->

                                <td>

                                    <span class="group-id">

                                        <?= htmlspecialchars(
                                            $row['resp_group_id'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </span>

                                </td>


                                <!-- ชื่อกลุ่มผู้รับผิดชอบ -->

                                <td class="project-name">

                                    <?= htmlspecialchars(
                                        $row['resp_group_name'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </td>


                                <!-- จัดการข้อมูล -->

                                <td>


                                    <!-- ปุ่มแก้ไข -->

                                    <a
                                        href="index.php?page=editrespgroup&id=<?= urlencode(
                                                                                    $row['resp_group_id']
                                                                                ) ?>"
                                        class="btn-edit">
                                        แก้ไข
                                    </a>


                                    <!-- ปุ่มลบ -->

                                    <form
                                        action="actions/resp-group/delete.php"
                                        method="POST"
                                        onsubmit="return confirmDelete(event)">

                                        <input
                                            type="hidden"
                                            name="resp_group_id"
                                            value="<?= htmlspecialchars(
                                                        $row['resp_group_id'],
                                                        ENT_QUOTES,
                                                        'UTF-8'
                                                    ) ?>">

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


                        <!-- กรณีไม่มีข้อมูล -->

                        <tr>

                            <td
                                colspan="4"
                                style="text-align:center; padding:30px;">

                                <?php if ($search !== ''): ?>

                                    ไม่พบข้อมูลที่ตรงกับคำค้นหา

                                <?php else: ?>

                                    ยังไม่มีข้อมูลกลุ่มผู้รับผิดชอบโครงการ

                                <?php endif; ?>

                            </td>

                        </tr>


                    <?php endif; ?>
                                    

                </tbody>

            </table>

        </div>


    </div>

</section>