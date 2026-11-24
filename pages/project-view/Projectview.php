<?php

/**
 * @var int $perPage
 * @var int $currentPage
 * @var int $offset
 */

// นับจำนวนโครงการทั้งหมด

$countStmt = $conn->prepare("
    SELECT COUNT(*)
    FROM projects
");

$countStmt->execute();

$totalItems = (int)$countStmt->fetchColumn();

$totalProjects = $totalItems;


// ดึงข้อมูลทุกคอลัมน์จากตาราง projects

$stmt = $conn->prepare("
    SELECT
        p.*,

        g.project_group_name,
        r.resp_group_name,
        w.plan_name,
        bt.budget_name,
        im.imple_method_name,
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

<section class="card table-panel group-page" id="projects">

    <div class="panel-head">

        <div>
            <div class="panel-title">
                รายการโครงการทั้งหมด
            </div>

            <div class="panel-sub">
                ข้อมูลทั้งหมดจากตาราง projects และตารางที่เกี่ยวข้อง
            </div>
        </div>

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


    <div class="table-wrap">

        <table>

            <thead>
                <tr>
                    <th>รหัสโครงการ</th>
                    <th>ชื่อโครงการ</th>
                    <th>ปีงบประมาณ</th>

                    <th>ชื่อกลุ่มโครงการ</th>

                    <th>ชื่อกลุ่มผู้รับผิดชอบ</th>

                    <th>ชื่อแผนงาน</th>

                    <th>ประเภทงบประมาณ</th>
                    <th>ชื่อประเภทงบประมาณ</th>

                    <th>แหล่งงบประมาณ</th>

                    <th>ชื่อวิธีดำเนินการ</th>

                    <th>งบประมาณที่เสนอขอ</th>
                    <th>งบประมาณที่ได้รับจัดสรร</th>

                    <th>สถานะโครงการ</th>

                    <th>หมายเหตุ</th>
                    <th>วันที่สร้าง</th>

                </tr>
            </thead>


            <tbody id="projectRows">

                <?php if ($projects): ?>

                    <?php foreach ($projects as $project): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars($project['project_id']) ?>
                            </td>

                            <td class="project-name">
                                <?= htmlspecialchars($project['project_name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($project['fiscal_year']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($project['resp_group_name'] ?? '-') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($project['plan_name'] ?? '-') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($project['budget_name'] ?? '-') ?>
                            </td>


                            <td>
                                <?= htmlspecialchars($project['budget_source'] ?? '-') ?>
                            </td>


                            <td>
                                <?= htmlspecialchars($project['imple_method_id'] ?? '-') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($project['imple_method_name'] ?? '-') ?>
                            </td>


                            <td class="money">
                                <?= number_format((float)$project['budget_request'], 2) ?>
                            </td>

                            <td class="money">
                                <?= number_format((float)$project['allocated_budget'], 2) ?>
                            </td>


                            <td>
                                <span class="pill green">
                                    <?= htmlspecialchars($project['project_status'] ?? 'ไม่ระบุสถานะ') ?>
                                </span>
                            </td>


                            <td>
                                <?= htmlspecialchars($project['notes'] ?? '-') ?>
                            </td>


                            <td>
                                <?= !empty($project['created_at'])
                                    ? date('d/m/Y H:i', strtotime($project['created_at']))
                                    : '-' ?>
                            </td>


                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="22" style="text-align: center;">
                            ยังไม่มีข้อมูลโครงการ
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>
