<?php

/**
 * ตัวแปรจาก layout.php
 *
 * @var PDO $conn
 * @var int $perPage
 * @var int $currentPage
 * @var int $offset
 */


/* ========================================
   01. นับจำนวนโครงการทั้งหมด
======================================== */

$countStmt = $conn->prepare("
    SELECT COUNT(*)
    FROM projects
");

$countStmt->execute();

$totalItems = (int)$countStmt->fetchColumn();

$totalProjects = $totalItems;


/* ========================================
   02. ดึงข้อมูลโครงการตามหน้าปัจจุบัน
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

    ORDER BY p.project_id ASC

    LIMIT :limit OFFSET :offset
");

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<section class="group-page" id="projects">

    <!-- ========================================
         03. Page Header
    ======================================== -->

    <div class="page-header">

        <div>
            <h2>จัดการรายการโครงการ</h2>
            <p>ข้อมูลโครงการบริหารโครงการและของบประมาณ</p>
        </div>

        <div class="page-breadcrumb">
            การบริหารโครงการ / ของบประมาณโครงการ
        </div>

    </div>


    <!-- ========================================
         04. Project Table Panel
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

                <input
                    class="search"
                    id="searchInput"
                    placeholder="ค้นหาชื่อหรือรหัสโครงการ..."
                    oninput="filterTable()">

                <span class="group-count">
                    <?= number_format($totalProjects) ?> รายการ
                </span>

                <a href="index.php?page=insertproject" class="btn-save">
                    + เพิ่มโครงการ
                </a>

            </div>

        </div>


        <!-- ========================================
             05. Project Table
        ======================================== -->

        <div class="table-wrap">

            <table>

                <thead>
                    <tr>
                        <th>รหัสโครงการ</th>
                        <th>ปีงบประมาณ</th>
                        <th>ชื่อโครงการ</th>
                        <th>กลุ่มโครงการ</th>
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

                    <?php if ($projects): ?>

                        <?php foreach ($projects as $index => $project): ?>

                            <tr>

                                <!-- รหัสโครงการ -->
                                <td>
                                    <?= htmlspecialchars($project['project_id']) ?>
                                </td>

                                
                                <!-- ปีงบโคงการ -->
                                <td class="project-name">
                                    <?= htmlspecialchars($project['fiscal_year'] ?? '-') ?>
                                </td>


                                <!-- ชื่อโครงการ -->
                                <td class="project-name">
                                    <?= htmlspecialchars($project['project_name']) ?>
                                </td>


                                <!-- กลุ่มโครงการ -->
                                <td>
                                    <?= htmlspecialchars(
                                        $project['project_group_name'] ?? '-'
                                    ) ?>
                                </td>


                                <!-- กลุ่มผู้รับผิดชอบโครงการ -->
                                <td>
                                    <?= htmlspecialchars(
                                        $project['resp_group_name'] ?? '-'
                                    ) ?>
                                </td>


                                <!-- ประเภทงบประมาณ -->
                                <td>
                                    <?= htmlspecialchars(
                                        $project['budget_name'] ?? '-'
                                    ) ?>
                                </td>


                                <!-- คำของบประมาณ -->
                                <td class="money">
                                    <?= number_format(
                                        (float)$project['budget_request'],
                                        2
                                    ) ?>
                                </td>


                                <!-- แผนงาน -->
                                <td>
                                    <?= htmlspecialchars(
                                        $project['plan_name'] ?? '-'
                                    ) ?>
                                </td>


                                <!-- วิธีดำเนินการ -->
                                <td>
                                    <?= htmlspecialchars(
                                        $project['imple_method_name'] ?? '-'
                                    ) ?>
                                </td>


                                <!-- หมายเหตุ -->
                                <td>
                                    <?= htmlspecialchars(
                                        $project['notes'] ?? '-'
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
                                            $project['project_status'] ?? 'ไม่ระบุสถานะ'
                                        ) ?>
                                    </span>
                                </td>


                                <!-- ========================================
                                     06. Project Actions
                                ======================================== -->

                                <td>

                                    <!-- ปุ่มแก้ไข -->
                                    <a
                                        href="index.php?page=editproject&id=<?= urlencode($project['project_id']) ?>"
                                        class="btn-edit">
                                        แก้ไข
                                    </a>


                                    <!-- ปุ่มลบ -->
                                    <form
                                        action="actions/project/delete.php"
                                        method="POST"
                                        onsubmit="return confirmDelete(event)">

                                        <input
                                            type="hidden"
                                            name="project_id"
                                            value="<?= htmlspecialchars($project['project_id']) ?>">

                                        <button type="submit" class="btn-delete">
                                            ลบ
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <!-- ไม่มีข้อมูลโครงการ -->
                        <tr>
                            <td colspan="12" style="text-align: center;">
                                ยังไม่มีข้อมูลโครงการ
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</section>