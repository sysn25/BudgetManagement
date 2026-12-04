
<?php

/**
 * Project List
 *
 * ตัวแปรจาก layout.php
 *
 * @var PDO $conn
 * @var int $perPage
 * @var int $currentPage
 * @var int $offset
 */


/* ========================================
   01. รับค่าค้นหา
======================================== */

// รับคำค้นหา
$search = trim($_GET['search'] ?? '');

// จำกัดความยาวคำค้นหา
$search = mb_substr($search, 0, 100);


/* ========================================
   02. สร้างเงื่อนไขค้นหา
======================================== */

$whereSQL = '';

$params = [];

if ($search !== '') {

    $whereSQL = "
        WHERE
            p.project_id LIKE :project_id

            OR p.project_name LIKE :project_name

            OR g.project_group_name LIKE :group_name

            OR CAST(p.fiscal_year AS CHAR) LIKE :fiscal_year

            OR r.resp_group_name LIKE :resp_group

            OR bt.budget_name LIKE :budget_name

            OR w.plan_name LIKE :plan_name

            OR im.imple_method_name LIKE :imple_method
    ";

    $keyword = '%' . $search . '%';

    $params = [
        ':project_id'   => $keyword,
        ':project_name' => $keyword,
        ':group_name'   => $keyword,
        ':fiscal_year'  => $keyword,
        ':resp_group'   => $keyword,
        ':budget_name'  => $keyword,
        ':plan_name'    => $keyword,
        ':imple_method' => $keyword
    ];

}


/* ========================================
   03. นับจำนวนโครงการ
======================================== */

$countStmt = $conn->prepare("

    SELECT COUNT(*)

    FROM projects p

    LEFT JOIN group_project g
        ON p.project_group_id = g.project_group_id

    LEFT JOIN resp_groups r
        ON p.resp_group_id = r.resp_group_id

    LEFT JOIN work_plans w
        ON p.plan_id = w.plan_id

    LEFT JOIN budget_types bt
        ON p.budget_type = bt.budget_type

    LEFT JOIN imple_methods im
        ON p.imple_method_id = im.imple_method_id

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

$totalProjects = $totalItems;


/* ========================================
   04. Pagination
======================================== */

// คำนวณจำนวนหน้า
$totalPages = (int) ceil($totalItems / $perPage);


// ตรวจสอบหน้าปัจจุบัน
if ($totalPages > 0 && $currentPage > $totalPages) {

    $currentPage = $totalPages;

}


// กรณีไม่มีข้อมูล
if ($totalPages === 0) {

    $currentPage = 1;

}


// คำนวณตำแหน่งข้อมูล
$offset = ($currentPage - 1) * $perPage;


/* ========================================
   05. ดึงข้อมูลโครงการ
======================================== */

$stmt = $conn->prepare("

    SELECT

        p.project_id,

        p.project_name,

        p.fiscal_year,

        p.project_group_id,

        g.project_group_name,

        p.resp_group_id,

        r.resp_group_name,

        p.budget_request,

        p.plan_id,

        w.plan_name,

        p.budget_type,

        bt.budget_name,

        p.imple_method_id,

        im.imple_method_name,

        p.notes,

        p.created_at,

        p.status_id,

        s.project_status

    FROM projects p

    LEFT JOIN group_project g
        ON p.project_group_id = g.project_group_id

    LEFT JOIN resp_groups r
        ON p.resp_group_id = r.resp_group_id

    LEFT JOIN work_plans w
        ON p.plan_id = w.plan_id

    LEFT JOIN budget_types bt
        ON p.budget_type = bt.budget_type

    LEFT JOIN imple_methods im
        ON p.imple_method_id = im.imple_method_id

    LEFT JOIN status_projects s
        ON p.status_id = s.status_id

    $whereSQL

    ORDER BY p.project_id ASC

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
    (int) $perPage,
    PDO::PARAM_INT
);

$stmt->bindValue(
    ':offset',
    (int) $offset,
    PDO::PARAM_INT
);


$stmt->execute();

$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>

<section class="group-page" id="projects">


    <!-- ========================================
         06. Page Header
    ======================================== -->

    <div class="page-header">

        <div>

            <h2>จัดการรายการโครงการ</h2>

            <p>
                ข้อมูลโครงการบริหารโครงการและของบประมาณ
            </p>

        </div>


        <div class="page-breadcrumb">
            การบริหารโครงการ / ของบประมาณโครงการ
        </div>

    </div>


    <!-- ========================================
         07. Project Table Panel
    ======================================== -->

    <div class="card table-panel group-page">


        <!-- Panel Header -->

        <div class="panel-head">

            <div>

                <div class="panel-title">
                    รายการโครงการล่าสุด
                </div>

                <div class="panel-sub">
                    ข้อมูลโครงการจากระบบบริหารโครงการและงบประมาณ
                </div>

            </div>


            <!-- Table Tools -->

            <div class="table-tools">


                <!-- Search Form -->

                <form
                    method="GET"
                    action="index.php"
                    class="search-box"
                >

                    <input
                        type="hidden"
                        name="page"
                        value="projects"
                    >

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
                        placeholder="ค้นหาชื่อหรือรหัสโครงการ..."
                    >

                    <button
                        type="submit"
                        class="btn-view"
                    >
                        ค้นหา
                    </button>

                </form>


                <!-- Clear Search -->

                <?php if ($search !== ''): ?>

                    <a
                        href="index.php?page=projects"
                        class="btn-view"
                        style="text-decoration:none;"
                    >
                        ล้างค้นหา
                    </a>

                <?php endif; ?>


                <!-- Total Projects -->

                <span class="group-count">

                    <?= number_format($totalProjects) ?> รายการ

                </span>


                <!-- Add Project -->

                <a
                    href="index.php?page=insertproject"
                    class="btn-save"
                >
                    + เพิ่มโครงการ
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

                พบ <?= number_format($totalProjects) ?> รายการ

            </div>

        <?php endif; ?>


        <!-- ========================================
             08. Project Table
        ======================================== -->

        <div class="table-wrap">

            <table>

                <thead>

                    <tr>

                        <th>รหัสโครงการ</th>

                        <th>ชื่อโครงการ</th>

                        <th>กลุ่มโครงการ</th>

                        <th>ปีงบประมาณ</th>

                        <th>กลุ่มผู้รับผิดชอบโครงการ</th>

                        <th>ประเภทงบประมาณ</th>

                        <th>คำของบประมาณ</th>

                        <th>แผนงาน</th>

                        <th>วิธีดำเนินการ</th>

                        <th>หมายเหตุ</th>

                        <th>วันที่สร้างระเบียน</th>

                        <th>สถานะ</th>

                        <th>จัดการ</th>

                    </tr>

                </thead>


                <tbody id="projectRows">


                    <?php if (!empty($projects)): ?>


                        <?php foreach ($projects as $project): ?>


                            <tr>


                                <!-- รหัสโครงการ -->

                                <td>
                                    <?= htmlspecialchars(
                                        $project['project_id'] ?? '-',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </td>


                                <!-- ชื่อโครงการ -->

                                <td class="project-name">

                                    <?= htmlspecialchars(
                                        $project['project_name'] ?? '-',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </td>


                                <!-- กลุ่มโครงการ -->

                                <td>

                                    <?= htmlspecialchars(
                                        $project['project_group_name'] ?? '-',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </td>


                                <!-- ปีงบประมาณ -->

                                <td class="project-name">

                                    <?= htmlspecialchars(
                                        $project['fiscal_year'] ?? '-',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </td>


                                <!-- กลุ่มผู้รับผิดชอบโครงการ -->

                                <td>

                                    <?= htmlspecialchars(
                                        $project['resp_group_name'] ?? '-',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </td>


                                <!-- ประเภทงบประมาณ -->

                                <td>

                                    <?= htmlspecialchars(
                                        $project['budget_name'] ?? '-',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </td>


                                <!-- คำของบประมาณ -->

                                <td class="money">

                                    <?= number_format(
                                        (float) $project['budget_request'],
                                        2
                                    ) ?>

                                </td>


                                <!-- แผนงาน -->

                                <td>

                                    <?= htmlspecialchars(
                                        $project['plan_name'] ?? '-',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </td>


                                <!-- วิธีดำเนินการ -->

                                <td>

                                    <?= htmlspecialchars(
                                        $project['imple_method_name'] ?? '-',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </td>


                                <!-- หมายเหตุ -->

                                <td>

                                    <?= htmlspecialchars(
                                        $project['notes'] ?? '-',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </td>


                                <!-- วันที่สร้างระเบียน -->

                                <td>

                                    <?= !empty($project['created_at'])

                                        ? date(
                                            'd/m/Y',
                                            strtotime($project['created_at'])
                                        )

                                        : '-' ?>

                                </td>


                                <!-- สถานะ -->

                                <td>

                                    <span class="pill green">

                                        <?= htmlspecialchars(
                                            $project['project_status'] ?? 'ไม่ระบุสถานะ',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </span>

                                </td>


                                <!-- Project Actions -->

                                <td>


                                    <!-- ปุ่มแก้ไข -->

                                    <a
                                        href="index.php?page=editproject&id=<?= urlencode(
                                            $project['project_id']
                                        ) ?>"
                                        class="btn-edit"
                                    >
                                        แก้ไข
                                    </a>


                                    <!-- ปุ่มลบ -->

                                    <form
                                        action="actions/project/delete.php"
                                        method="POST"
                                        onsubmit="return confirmDelete(event)"
                                    >

                                        <input
                                            type="hidden"
                                            name="project_id"
                                            value="<?= htmlspecialchars(
                                                $project['project_id'],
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
                                colspan="13"
                                style="text-align:center; padding:30px;"
                            >

                                <?php if ($search !== ''): ?>

                                    ไม่พบข้อมูลที่ตรงกับคำค้นหา

                                <?php else: ?>

                                    ยังไม่มีข้อมูลโครงการ

                                <?php endif; ?>

                            </td>

                        </tr>


                    <?php endif; ?>


                </tbody>

            </table>

        </div>


    </div>

</section>
