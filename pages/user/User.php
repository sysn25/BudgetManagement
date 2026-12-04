<?php

/**
 * UserList.php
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


// ฟังก์ชันแสดงวันที่
$formatDate = static function ($date) {

    return !empty($date)
        ? date('d/m/Y', strtotime($date))
        : '-';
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
$pageRoute = $_GET['page'] ?? 'users';


/* ========================================
   04. สร้างเงื่อนไข SQL
======================================== */

$whereSQL = '';

$params = [];

if ($search !== '') {

    $whereSQL = "

        WHERE

            CAST(u.id AS CHAR)
                LIKE :user_id

            OR u.username
                LIKE :username

            OR u.email
                LIKE :email

            OR r.role_name
                LIKE :role_name

            OR r.role_code
                LIKE :role_code

    ";

    $keyword = '%' . $search . '%';

    $params = [

        ':user_id' => $keyword,

        ':username' => $keyword,

        ':email' => $keyword,

        ':role_name' => $keyword,

        ':role_code' => $keyword

    ];
}


/* ========================================
   05. นับจำนวนผู้ใช้งาน
======================================== */

$countStmt = $conn->prepare("

    SELECT COUNT(*)

    FROM users u

    LEFT JOIN roles r
        ON u.role_id = r.role_id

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

$totalUsers = $totalItems;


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


// คำนวณลำดับรายการ
$startItem = $totalItems > 0
    ? $offset + 1
    : 0;

$endItem = min(
    $offset + $perPage,
    $totalItems
);


/* ========================================
   07. ดึงข้อมูลผู้ใช้งาน
======================================== */

$stmt = $conn->prepare("

    SELECT

        u.id,

        u.username,

        u.email,

        u.role_id,

        r.role_name,

        r.role_code,

        u.created_at

    FROM users u

    LEFT JOIN roles r
        ON u.role_id = r.role_id

    $whereSQL

    ORDER BY u.id ASC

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

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>


<!-- ========================================
     08. User Page
======================================== -->

<section class="group-page" id="users">


    <!-- Page Header -->

    <div class="page-header">

        <div>

            <h2>จัดการข้อมูลผู้ใช้งาน</h2>

            <p>
                จัดการบัญชีผู้ใช้งานและสิทธิ์การเข้าใช้งานระบบ
            </p>

        </div>


        <div class="page-breadcrumb">
            จัดการข้อมูลอ้างอิง / ผู้ใช้งาน
        </div>

    </div>


    <!-- ========================================
         09. User Table Card
    ======================================== -->

    <div class="card table-panel group-page">


        <!-- Panel Header -->

        <div class="panel-head">

            <div>

                <div class="panel-title">
                    รายการผู้ใช้งาน
                </div>

                <div class="panel-sub">
                    ข้อมูลบัญชีผู้ใช้งานและสิทธิ์การเข้าใช้งานระบบ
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
                        placeholder="ค้นหา Username หรือ Email...">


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

                    <?= number_format($totalUsers) ?> รายการ

                </span>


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

                พบ <?= number_format($totalUsers) ?> รายการ

            </div>

        <?php endif; ?>


        <!-- ========================================
             10. User Table
        ======================================== -->

        <div class="table-wrap">

            <table>

                <thead>

                    <tr>

                        <th>รหัสผู้ใช้งาน</th>

                        <th>Username</th>

                        <th>Email</th>

                        <th>Role</th>

                        <th>วันที่สมัครสมาชิก</th>

                        <th>จัดการ</th>

                    </tr>

                </thead>


                <tbody id="userRows">


                    <?php if (!empty($users)): ?>


                        <?php foreach ($users as $index => $user): ?>


                            <tr>


                                <!-- รหัสผู้ใช้งาน -->

                                <td>
                                    <?= $e($user['id']) ?>
                                </td>


                                <!-- Username -->

                                <td class="project-name">
                                    <?= $e($user['username']) ?>
                                </td>


                                <!-- Email -->

                                <td>
                                    <?= $e($user['email']) ?>
                                </td>


                                <!-- Role -->

                                <td>

                                    <span class="pill green">

                                        <?= $e(
                                            $user['role_name'] ?? 'ไม่พบ Role'
                                        ) ?>

                                    </span>

                                </td>


                                <!-- วันที่สมัครสมาชิก -->

                                <td>
                                    <?= $formatDate($user['created_at']) ?>
                                </td>


                                <!-- จัดการ -->

                                <td>


                                    <!-- ลบผู้ใช้งาน -->

                                    <form
                                        action="actions/user/delete.php"
                                        method="POST"
                                        onsubmit="return confirmDelete(event)">

                                        <input
                                            type="hidden"
                                            name="user_id"
                                            value="<?= $e($user['id']) ?>">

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
                                colspan="6"
                                style="text-align:center; padding:30px;">

                                <?php if ($search !== ''): ?>

                                    ไม่พบข้อมูลที่ตรงกับคำค้นหา

                                <?php else: ?>

                                    ยังไม่มีข้อมูลผู้ใช้งาน

                                <?php endif; ?>

                            </td>

                        </tr>


                    <?php endif; ?>


                </tbody>

            </table>

        </div>


    </div>

</section>