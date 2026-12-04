<?php

/**
 * CompanyList.php
 *
 * ตัวแปรจาก layout.php
 *
 * @var PDO $conn
 * @var int $perPage
 * @var int $currentPage
 * @var int $offset
 */


/* ========================================
   01. ฟังก์ชันจัดการข้อมูล
======================================== */

// ป้องกัน HTML Injection
$e = static function ($value) {
    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};


/* ========================================
   02. กำหนดค่า Pagination
======================================== */

// ใช้ค่าจาก layout.php
$perPage = $perPage ?? 10;

$currentPage = max(
    1,
    (int)($_GET['p'] ?? 1)
);


/* ========================================
   03. รับค่าค้นหา
======================================== */

// รับคำค้นหา
$search = trim($_GET['search'] ?? '');

// จำกัดความยาวคำค้นหา
$search = mb_substr($search, 0, 100);

// เก็บ Route ปัจจุบัน
$pageRoute = $_GET['page'] ?? 'company';


/* ========================================
   04. สร้างเงื่อนไข SQL
======================================== */

$whereSQL = '';

$params = [];

if ($search !== '') {

    $whereSQL = "

        WHERE

            CAST(c.company_id AS CHAR)
                LIKE :company_id

            OR c.company_name
                LIKE :company_name

            OR c.address
                LIKE :address

            OR c.contact_phone
                LIKE :contact_phone

    ";

    $keyword = '%' . $search . '%';

    $params = [

        ':company_id' => $keyword,

        ':company_name' => $keyword,

        ':address' => $keyword,

        ':contact_phone' => $keyword

    ];
}


/* ========================================
   05. นับจำนวนผู้ประกอบการ
======================================== */

$countStmt = $conn->prepare("

    SELECT COUNT(*)

    FROM companies c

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

$totalItems = (int)$countStmt->fetchColumn();

$totalCompanies = $totalItems;


/* ========================================
   06. คำนวณ Pagination
======================================== */

// จำนวนหน้าทั้งหมด
$totalPages = (int)ceil($totalItems / $perPage);

// ป้องกันหน้าที่เกินจำนวนหน้าจริง
if ($totalPages > 0 && $currentPage > $totalPages) {

    $currentPage = $totalPages;
}

// กรณีไม่มีข้อมูล
if ($totalPages === 0) {

    $currentPage = 1;
}

// คำนวณตำแหน่งเริ่มต้น
$offset = ($currentPage - 1) * $perPage;


/* ========================================
   07. ดึงข้อมูลผู้ประกอบการ
======================================== */

$stmt = $conn->prepare("

    SELECT

        c.company_id,

        c.company_name,

        c.address,

        c.contact_phone

    FROM companies c

    $whereSQL

    ORDER BY c.company_id ASC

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
    $perPage,
    PDO::PARAM_INT
);

$stmt->bindValue(
    ':offset',
    $offset,
    PDO::PARAM_INT
);


$stmt->execute();

$companies = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>


<!-- ========================================
     08. Company Page
======================================== -->

<section class="group-page" id="company">


    <!-- Page Header -->

    <div class="page-header">

        <div>

            <h2>จัดการข้อมูลผู้ประกอบการ</h2>

            <p>
                จัดการข้อมูลพื้นฐานของผู้ประกอบการในระบบ
            </p>

        </div>


        <div class="page-breadcrumb">
            ข้อมูลพื้นฐาน / ผู้ประกอบการ
        </div>

    </div>


    <!-- ========================================
         09. Company Table Card
    ======================================== -->

    <div class="card table-panel group-page">


        <!-- Panel Header -->

        <div class="panel-head">

            <div>

                <div class="panel-title">
                    รายการผู้ประกอบการ
                </div>

                <div class="panel-sub">
                    ข้อมูลผู้ประกอบการที่บันทึกไว้ในระบบ
                </div>

            </div>


            <!-- Table Tools -->

            <div class="table-tools">


                <!-- Search Form -->

                <form
                    method="GET"
                    action="index.php"
                    class="table-tools">

                    <input
                        type="hidden"
                        name="page"
                        value="<?= $e($pageRoute) ?>">


                    <!-- Search Input -->

                    <input
                        class="search"
                        type="text"
                        id="searchInput"
                        name="search"
                        value="<?= $e($search) ?>"
                        placeholder="ค้นหารหัสหรือชื่อผู้ประกอบการ...">


                    <!-- Search Button -->

                    <button
                        type="submit"
                        class="btn-view">
                        ค้นหา
                    </button>


                    <!-- Clear Search -->

                    <?php if ($search !== ''): ?>

                        <a
                            href="index.php?page=<?= urlencode($pageRoute) ?>"
                            class="btn-view"
                            style="text-decoration:none;">

                            ล้างค้นหา

                        </a>

                    <?php endif; ?>

                </form>


                <!-- Total Items -->

                <span class="group-count">

                    <?= number_format($totalCompanies) ?> รายการ

                </span>


                <!-- Add Company -->

                <a
                    href="index.php?page=insertcompany"
                    class="btn-save">

                    + เพิ่มผู้ประกอบการ

                </a>


            </div>

        </div>


        <!-- Search Result Information -->

        <?php if ($search !== ''): ?>

            <div
                class="panel-sub"
                style="padding: 0 20px 12px;">

                ผลการค้นหา:

                <strong>
                    <?= $e($search) ?>
                </strong>

                พบ <?= number_format($totalCompanies) ?> รายการ

            </div>

        <?php endif; ?>


        <!-- ========================================
             10. Company Table
        ======================================== -->

        <div class="table-wrap">

            <table>

                <thead>

                    <tr>

                        <th>ลำดับ</th>

                        <th>รหัสผู้ประกอบการ</th>

                        <th>ชื่อผู้ประกอบการ</th>

                        <th>เบอร์โทรศัพท์</th>

                        <th>จัดการ</th>

                    </tr>

                </thead>


                <tbody id="companyRows">


                    <?php if (!empty($companies)): ?>


                        <?php foreach ($companies as $index => $company): ?>


                            <tr>


                                <!-- ลำดับ -->

                                <td>
                                    <?= $offset + $index + 1 ?>
                                </td>


                                <!-- รหัสผู้ประกอบการ -->

                                <td>
                                    <?= $e($company['company_id']) ?>
                                </td>


                                <!-- ชื่อผู้ประกอบการ -->

                                <td class="project-name">
                                    <?= $e($company['company_name']) ?>
                                </td>


                                <!-- เบอร์โทรศัพท์ -->

                                <td>
                                    <?= $e($company['contact_phone'] ?: '-') ?>
                                </td>


                                <!-- จัดการ -->

                                <td>


                                    <!-- แก้ไข -->

                                    <a
                                        href="index.php?page=editcompany&id=<?= urlencode(
                                                                                $company['company_id']
                                                                            ) ?>"
                                        class="btn-edit">

                                        แก้ไข

                                    </a>


                                    <!-- ลบ -->

                                    <form
                                        action="actions/company/delete.php"
                                        method="POST"
                                        onsubmit="return confirmDelete(event)">

                                        <input
                                            type="hidden"
                                            name="company_id"
                                            value="<?= $e($company['company_id']) ?>">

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

                            <td
                                colspan="5"
                                style="text-align:center; padding:30px;">

                                <?php if ($search !== ''): ?>

                                    ไม่พบข้อมูลที่ตรงกับคำค้นหา

                                <?php else: ?>

                                    ยังไม่มีข้อมูลผู้ประกอบการ

                                <?php endif; ?>

                            </td>

                        </tr>


                    <?php endif; ?>


                </tbody>

            </table>

        </div>


    </div>

</section>