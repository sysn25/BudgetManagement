
<?php

/**
 * Committee.php
 *
 * ตัวแปรจาก layout.php
 *
 * @var PDO $conn
 * @var int $perPage
 * @var int $currentPage
 * @var int $offset
 */


/* ========================================
   01. กำหนดค่า Pagination
======================================== */

// จำนวนรายการต่อหน้า
$perPage = 10;

// หน้าปัจจุบัน
$currentPage = max(1, (int)($_GET['p'] ?? 1));


/* ========================================
   02. รับค่าค้นหา
======================================== */

// รับคำค้นหา
$search = trim($_GET['search'] ?? '');

// จำกัดความยาวคำค้นหา
$search = mb_substr($search, 0, 100);


/* ========================================
   03. สร้างเงื่อนไข SQL
======================================== */

$whereSQL = '';

$params = [];

if ($search !== '') {

    $whereSQL = "
        WHERE
            pc.project_id LIKE :project_id

            OR p.project_name LIKE :project_name

            OR pc.committee_type LIKE :committee_type

            OR e.first_name LIKE :first_name

            OR e.last_name LIKE :last_name

            OR cp.committee_name LIKE :committee_name

            OR pc.appointment_order_no LIKE :appointment_order_no

            OR pc.notes LIKE :notes
    ";

    $keyword = '%' . $search . '%';

    $params = [
        ':project_id'           => $keyword,
        ':project_name'         => $keyword,
        ':committee_type'       => $keyword,
        ':first_name'           => $keyword,
        ':last_name'            => $keyword,
        ':committee_name'       => $keyword,
        ':appointment_order_no' => $keyword,
        ':notes'                => $keyword
    ];

}


/* ========================================
   04. นับจำนวนรายการคณะกรรมการ
======================================== */

$countStmt = $conn->prepare("

    SELECT COUNT(*)

    FROM (

        SELECT
            pc.project_id,
            pc.committee_type

        FROM project_committees pc

        LEFT JOIN projects p
            ON pc.project_id = p.project_id

        LEFT JOIN employees e
            ON pc.employee_id = e.employees_id

        LEFT JOIN committee_positions cp
            ON pc.committee_id = cp.committee_id

        $whereSQL

        GROUP BY
            pc.project_id,
            pc.committee_type

    ) AS grouped_committees

");

foreach ($params as $key => $value) {

    $countStmt->bindValue(
        $key,
        $value,
        PDO::PARAM_STR
    );

}

$countStmt->execute();

$totalItems = (int)$countStmt->fetchColumn();

$totalCommittees = $totalItems;


/* ========================================
   05. คำนวณ Pagination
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
$startItem = $totalItems > 0 ? $offset + 1 : 0;

$endItem = min(
    $offset + $perPage,
    $totalItems
);


/* ========================================
   06. ดึงข้อมูลคณะกรรมการ
======================================== */

$stmt = $conn->prepare("

    SELECT

        pc.project_id,

        p.project_name,

        pc.committee_type,

        GROUP_CONCAT(

            CONCAT(

                COALESCE(e.first_name, ''),

                ' ',

                COALESCE(e.last_name, ''),

                ' (',

                COALESCE(cp.committee_name, '-'),

                ')'

            )

            ORDER BY pc.id ASC

            SEPARATOR '<br>'

        ) AS committee_members,


        GROUP_CONCAT(

            DISTINCT NULLIF(pc.appointment_order_no, '')

            ORDER BY pc.appointment_order_no

            SEPARATOR ', '

        ) AS appointment_order_no,


        GROUP_CONCAT(

            DISTINCT NULLIF(pc.notes, '')

            ORDER BY pc.notes

            SEPARATOR ', '

        ) AS notes


    FROM project_committees pc


    LEFT JOIN projects p
        ON pc.project_id = p.project_id


    LEFT JOIN employees e
        ON pc.employee_id = e.employees_id


    LEFT JOIN committee_positions cp
        ON pc.committee_id = cp.committee_id


    $whereSQL


    GROUP BY

        pc.project_id,

        p.project_name,

        pc.committee_type


    ORDER BY

        pc.project_id ASC,

        pc.committee_type ASC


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

$committees = $stmt->fetchAll(PDO::FETCH_ASSOC);


/* ========================================
   07. กำหนดชื่อประเภทคณะกรรมการ
======================================== */

$committeeTypes = [

    'TOR' => 'คณะกรรมการร่าง TOR',

    'EVALUATION' => 'คณะกรรมการพิจารณาผล',

    'INSPECTION' => 'คณะกรรมการตรวจรับ'

];

?>


<!-- ========================================
     08. Page Header
======================================== -->

<section class="group-page" id="committees">

    <div class="page-header">

        <div>

            <h2>จัดการข้อมูลคณะกรรมการโครงการ</h2>

            <p>
                เพิ่มข้อมูลบุคลากรและตำแหน่งในคณะกรรมการโครงการ
            </p>

        </div>


        <div class="page-breadcrumb">
            การดำเนินงาน / คณะกรรมการ
        </div>

    </div>


    <!-- ========================================
         09. Committee Table Panel
    ======================================== -->

    <div class="card table-panel group-page">


        <!-- Panel Header -->

        <div class="panel-head">

            <div>

                <div class="panel-title">
                    รายการคณะกรรมการโครงการ
                </div>

                <div class="panel-sub">
                    ข้อมูลคณะกรรมการและการแต่งตั้งกรรมการโครงการ
                </div>

            </div>


            <!-- Table Tools -->

            <div class="table-tools">


                <!-- Search Form -->

                <form
                    method="GET"
                    action="index.php"
                    class="table-tools"
                >

                    <input
                        type="hidden"
                        name="page"
                        value="projectcommittee"
                    >


                    <!-- Search Input -->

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
                        placeholder="ค้นหารหัสโครงการหรือชื่อบุคลากร..."
                    >


                    <!-- Search Button -->

                    <button
                        type="submit"
                        class="btn-view"
                    >
                        ค้นหา
                    </button>


                    <!-- Clear Search -->

                    <?php if ($search !== ''): ?>

                        <a
                            href="index.php?page=projectcommittee"
                            class="btn-view"
                            style="text-decoration:none;"
                        >
                            ล้างค้นหา
                        </a>

                    <?php endif; ?>


                </form>


                <!-- Total Items -->

                <span class="group-count">

                    <?= number_format($totalCommittees) ?> รายการ

                </span>


                <!-- Add Committee -->

                <a
                    href="index.php?page=insertcommittee"
                    class="btn-save"
                >
                    + เพิ่มคณะกรรมการ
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

                        <th>รหัสโครงการ</th>

                        <th>ชื่อโครงการ</th>

                        <th>ประเภทคณะกรรมการ</th>

                        <th>รายชื่อกรรมการและตำแหน่ง</th>

                        <th>เลขที่คำสั่งแต่งตั้ง</th>

                        <th>หมายเหตุ</th>

                        <th>จัดการ</th>

                    </tr>

                </thead>


                <tbody id="projectRows">


                    <?php if (!empty($committees)): ?>


                        <?php foreach ($committees as $committee): ?>


                            <tr>


                                <!-- รหัสโครงการ -->

                                <td>

                                    <?= htmlspecialchars(
                                        $committee['project_id'] ?? '-',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </td>


                                <!-- ชื่อโครงการ -->

                                <td class="project-name">

                                    <?= htmlspecialchars(
                                        $committee['project_name'] ?? '-',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </td>


                                <!-- ประเภทคณะกรรมการ -->

                                <td>

                                    <?= htmlspecialchars(
                                        $committeeTypes[$committee['committee_type']]
                                            ?? $committee['committee_type'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </td>


                                <!-- รายชื่อกรรมการและตำแหน่ง -->

                                <td>

                                    <?php

                                    $members = explode(
                                        '<br>',
                                        $committee['committee_members'] ?? ''
                                    );

                                    foreach ($members as $member):

                                    ?>

                                        <div style="margin-bottom: 5px;">

                                            <?= htmlspecialchars(
                                                $member,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>

                                        </div>

                                    <?php endforeach; ?>

                                </td>


                                <!-- เลขที่คำสั่งแต่งตั้ง -->

                                <td>

                                    <?= htmlspecialchars(
                                        $committee['appointment_order_no'] ?? '-',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </td>


                                <!-- หมายเหตุ -->

                                <td>

                                    <?= htmlspecialchars(
                                        $committee['notes'] ?? '-',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </td>


                                <!-- จัดการ -->

                                <td>


                                    <!-- ปุ่มแก้ไข -->

                                    <a
                                        href="index.php?page=editcommittee&project_id=<?= urlencode($committee['project_id']) ?>&committee_type=<?= urlencode($committee['committee_type']) ?>"
                                        class="btn-edit"
                                    >
                                        แก้ไข
                                    </a>


                                    <!-- ปุ่มลบ -->

                                    <form
                                        action="actions/project-committee/delete.php"
                                        method="POST"
                                        onsubmit="return confirmDelete(event)"
                                    >

                                        <input
                                            type="hidden"
                                            name="project_id"
                                            value="<?= htmlspecialchars(
                                                $committee['project_id'],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="committee_type"
                                            value="<?= htmlspecialchars(
                                                $committee['committee_type'],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>"
                                        >

                                        <button
                                            type="submit"
                                            class="btn-delete"
                                        >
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
                                colspan="7"
                                style="text-align:center; padding:30px;"
                            >

                                <?php if ($search !== ''): ?>

                                    ไม่พบข้อมูลที่ตรงกับคำค้นหา

                                <?php else: ?>

                                    ยังไม่มีข้อมูลคณะกรรมการ

                                <?php endif; ?>

                            </td>

                        </tr>


                    <?php endif; ?>


                </tbody>

            </table>

        </div>


    </div>

</section>