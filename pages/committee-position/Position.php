<?php

/**
 * Committee Position List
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
            committee_id LIKE :committee_id

            OR committee_name LIKE :committee_name
    ";

    $keyword = '%' . $search . '%';

    $params = [
        ':committee_id'   => $keyword,
        ':committee_name' => $keyword
    ];
}


// ========================================
// 03. นับจำนวนตำแหน่งกรรมการ
// ========================================

$countStmt = $conn->prepare("

    SELECT COUNT(*)

    FROM committee_positions

    $whereSQL

");

foreach ($params as $key => $value) {

    $countStmt->bindValue(
        $key,
        $value,
        PDO::PARAM_STR
    );
}

$countStmt->execute();

$totalItems = (int) $countStmt->fetchColumn();

$totalCommittees = $totalItems;


// ========================================
// 04. Pagination
// ========================================

// จำนวนรายการต่อหน้า จาก layout.php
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
// 05. ดึงข้อมูลตำแหน่งกรรมการ
// ========================================

$stmt = $conn->prepare("

    SELECT

        committee_id,

        committee_name

    FROM committee_positions

    $whereSQL

    ORDER BY committee_id ASC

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

$committees = $stmt->fetchAll(PDO::FETCH_ASSOC);


// ========================================
// 06. กำหนด Route ปัจจุบัน
// ========================================

$currentRoute = $_GET['page'] ?? '';

?>

<section class="group-page" id="committee-position">


    <!-- ========================================
         07. Page Header
    ======================================== -->

    <div class="page-header">

        <div>

            <h2>จัดการตำแหน่งกรรมการ</h2>

            <p>
                จัดการข้อมูลพื้นฐานของตำแหน่งกรรมการในระบบ
            </p>

        </div>

        <div class="page-breadcrumb">
            ข้อมูลพื้นฐาน / ตำแหน่งกรรมการ
        </div>

    </div>


    <!-- ========================================
         08. Add Committee Form
    ======================================== -->

    <div class="card group-form-card">

        <div class="section-heading">

            <div>

                <h3>เพิ่มตำแหน่งกรรมการ</h3>

                <p>
                    กรอกรหัสและชื่อตำแหน่งกรรมการเพื่อเพิ่มข้อมูล
                </p>

            </div>

        </div>


        <form
            action="actions/committee-position/insert.php"
            method="POST">

            <div class="form-grid">


                <!-- รหัสตำแหน่งกรรมการ -->

                <div class="form-group">

                    <label>รหัสตำแหน่งกรรมการ</label>

                    <input
                        type="text"
                        name="committee_id"
                        maxlength="50"
                        placeholder="เช่น COM001"
                        required>

                </div>


                <!-- ชื่อตำแหน่งกรรมการ -->

                <div class="form-group">

                    <label>ชื่อตำแหน่งกรรมการ</label>

                    <input
                        type="text"
                        name="committee_name"
                        maxlength="100"
                        placeholder="เช่น ประธานกรรมการ"
                        required>

                </div>


            </div>


            <!-- ปุ่มดำเนินการ -->

            <div class="form-actions">

                <button
                    type="reset"
                    class="btn-reset">
                    ล้างข้อมูล
                </button>

                <button
                    type="submit"
                    name="save_committee"
                    class="btn-save">
                    + เพิ่มตำแหน่งกรรมการ
                </button>

            </div>

        </form>

    </div>


    <!-- ========================================
         09. Committee Table Panel
    ======================================== -->

    <div class="card table-panel group-page">


        <!-- Panel Header -->

        <div class="panel-head">

            <div>

                <div class="panel-title">
                    รายการตำแหน่งกรรมการ
                </div>

                <div class="panel-sub">
                    ข้อมูลตำแหน่งกรรมการที่บันทึกไว้ในระบบ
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
                        placeholder="ค้นหารหัสหรือชื่อตำแหน่งกรรมการ...">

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


                <!-- Total Committees -->

                <span class="group-count">

                    <?= number_format($totalCommittees) ?> รายการ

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

                พบ <?= number_format($totalCommittees) ?> รายการ

            </div>

        <?php endif; ?>


        <!-- ========================================
             10. Committee Table
        ======================================== -->

        <div class="table-wrap">

            <table>

                <thead>

                    <tr>

                        <th>ลำดับ</th>

                        <th>รหัสตำแหน่งกรรมการ</th>

                        <th>ชื่อตำแหน่งกรรมการ</th>

                        <th>จัดการ</th>

                    </tr>

                </thead>


                <tbody id="committeeRows">


                    <?php if (!empty($committees)): ?>


                        <?php foreach ($committees as $index => $committee): ?>


                            <tr>


                                <!-- ลำดับ -->

                                <td>

                                    <?= $offset + $index + 1 ?>

                                </td>


                                <!-- รหัสตำแหน่งกรรมการ -->

                                <td>

                                    <span class="group-id">

                                        <?= htmlspecialchars(
                                            $committee['committee_id'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </span>

                                </td>


                                <!-- ชื่อตำแหน่งกรรมการ -->

                                <td class="project-name">

                                    <?= htmlspecialchars(
                                        $committee['committee_name'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </td>


                                <!-- จัดการข้อมูล -->

                                <td>


                                    <!-- ปุ่มแก้ไข -->

                                    <a
                                        href="index.php?page=editposition&id=<?= urlencode(
                                                                                    $committee['committee_id']
                                                                                ) ?>"
                                        class="btn-edit">
                                        แก้ไข
                                    </a>


                                    <!-- ปุ่มลบ -->

                                    <form
                                        action="actions/committee-position/delete.php"
                                        method="POST"
                                        onsubmit="return confirmDelete(event)">

                                        <input
                                            type="hidden"
                                            name="committee_id"
                                            value="<?= htmlspecialchars(
                                                        $committee['committee_id'],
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

                                    ยังไม่มีข้อมูลตำแหน่งกรรมการ

                                <?php endif; ?>

                            </td>

                        </tr>


                    <?php endif; ?>


                </tbody>

            </table>

        </div>


    </div>

</section>