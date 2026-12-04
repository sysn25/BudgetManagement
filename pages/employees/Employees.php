<?php

/**
 * Employee List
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

// รับคำค้นหา
$search = trim($_GET['search'] ?? '');

// จำกัดความยาวคำค้นหา
$search = mb_substr($search, 0, 100);


// ========================================
// 02. สร้างเงื่อนไขค้นหา
// ========================================

$whereSQL = '';

$params = [];

if ($search !== '') {

    $whereSQL = "
        WHERE
            e.employees_id LIKE :employees_id

            OR e.first_name LIKE :first_name

            OR e.last_name LIKE :last_name

            OR CONCAT(
                e.first_name,
                ' ',
                e.last_name
            ) LIKE :full_name

            OR r.resp_group_name LIKE :resp_group
    ";

    $keyword = '%' . $search . '%';

    $params = [
        ':employees_id' => $keyword,
        ':first_name'   => $keyword,
        ':last_name'    => $keyword,
        ':full_name'    => $keyword,
        ':resp_group'   => $keyword
    ];
}


// ========================================
// 03. นับจำนวนบุคลากร
// ========================================

$countStmt = $conn->prepare("

    SELECT COUNT(*)

    FROM employees e

    LEFT JOIN resp_groups r
        ON e.resp_group_id = r.resp_group_id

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

$totalEmployees = $totalItems;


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
// 05. ดึงข้อมูลบุคลากร
// ========================================

$stmt = $conn->prepare("

    SELECT

        e.employees_id,

        e.first_name,

        e.last_name,

        e.resp_group_id,

        r.resp_group_name

    FROM employees e

    LEFT JOIN resp_groups r
        ON e.resp_group_id = r.resp_group_id

    $whereSQL

    ORDER BY e.employees_id ASC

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

$employees = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<section class="group-page" id="employees">


    <!-- ========================================
         06. Page Header
    ======================================== -->

    <div class="page-header">

        <div>

            <h2>จัดการข้อมูลบุคลากร</h2>

            <p>
                จัดการข้อมูลพื้นฐานของบุคลากรในระบบ
            </p>

        </div>

        <div class="page-breadcrumb">
            ข้อมูลพื้นฐาน / บุคลากร
        </div>

    </div>


    <!-- ========================================
         07. Employee Table Panel
    ======================================== -->

    <div class="card table-panel group-page">


        <!-- Panel Header -->

        <div class="panel-head">

            <div>

                <div class="panel-title">
                    รายการบุคลากร
                </div>

                <div class="panel-sub">
                    ข้อมูลบุคลากรที่บันทึกไว้ในระบบ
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
                        value="employee">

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
                        placeholder="ค้นหาชื่อหรือรหัสบุคลากร...">

                    <button
                        type="submit"
                        class="btn-view">
                        ค้นหา
                    </button>

                </form>


                <!-- Clear Search -->

                <?php if ($search !== ''): ?>

                    <a
                        href="index.php?page=employee"
                        class="btn-view"
                        style="text-decoration:none;">
                        ล้างค้นหา
                    </a>

                <?php endif; ?>


                <!-- Total Employees -->

                <span class="group-count">

                    <?= number_format($totalEmployees) ?> รายการ

                </span>


                <!-- Add Employee -->

                <a
                    href="index.php?page=insertemployee"
                    class="btn-save">
                    + เพิ่มบุคลากร
                </a>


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

                พบ <?= number_format($totalEmployees) ?> รายการ

            </div>

        <?php endif; ?>


        <!-- ========================================
             08. Employee Table
        ======================================== -->

        <div class="table-wrap">

            <table>

                <thead>

                    <tr>

                        <th>ลำดับ</th>

                        <th>รหัสบุคลากร</th>

                        <th>ชื่อ - นามสกุล</th>

                        <th>กลุ่มงานที่สังกัด</th>

                        <th>จัดการ</th>

                    </tr>

                </thead>


                <tbody id="employeeRows">


                    <?php if (!empty($employees)): ?>


                        <?php foreach ($employees as $index => $employee): ?>


                            <tr>


                                <!-- ลำดับ -->

                                <td>

                                    <?= $offset + $index + 1 ?>

                                </td>


                                <!-- รหัสบุคลากร -->

                                <td>

                                    <?= htmlspecialchars(
                                        $employee['employees_id'] ?? '-',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </td>


                                <!-- ชื่อ - นามสกุล -->

                                <td class="project-name">

                                    <?= htmlspecialchars(
                                        $employee['first_name'] . ' ' .
                                            $employee['last_name'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </td>


                                <!-- กลุ่มงานที่สังกัด -->

                                <td>

                                    <?= htmlspecialchars(
                                        $employee['resp_group_name'] ?? 'ไม่ระบุกลุ่มงาน',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </td>


                                <!-- Employee Actions -->

                                <td>


                                    <!-- ปุ่มแก้ไข -->

                                    <a
                                        href="index.php?page=editemployee&id=<?= urlencode(
                                                                                    $employee['employees_id']
                                                                                ) ?>"
                                        class="btn-edit">
                                        แก้ไข
                                    </a>


                                    <!-- ปุ่มลบ -->

                                    <form
                                        action="actions/employee/delete.php"
                                        method="POST"
                                        onsubmit="return confirmDelete(event)">

                                        <input
                                            type="hidden"
                                            name="employees_id"
                                            value="<?= htmlspecialchars(
                                                        $employee['employees_id'],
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


                        <!-- ไม่มีข้อมูล -->

                        <tr>

                            <td
                                colspan="5"
                                style="text-align:center; padding:30px;">

                                <?php if ($search !== ''): ?>

                                    ไม่พบข้อมูลที่ตรงกับคำค้นหา

                                <?php else: ?>

                                    ยังไม่มีข้อมูลบุคลากร

                                <?php endif; ?>

                            </td>

                        </tr>


                    <?php endif; ?>


                </tbody>

            </table>

        </div>


    </div>

</section>