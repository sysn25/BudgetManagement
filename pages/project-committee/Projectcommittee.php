<?php

/**
 * ตัวแปรจาก layout.php
 *
 * @var PDO $conn
 * @var int $perPage
 * @var int $currentPage
 * @var int $offset
 */

// ========================================
// 01. นับจำนวนรายการคณะกรรมการ
// ========================================

$countStmt = $conn->prepare("
    SELECT COUNT(*)
    FROM (
        SELECT
            project_id,
            committee_type
        FROM project_committees
        GROUP BY
            project_id,
            committee_type
    ) AS grouped_committees
");

$countStmt->execute();

$totalItems = (int)$countStmt->fetchColumn();
$totalCommittees = $totalItems;


// ========================================
// 02. ดึงข้อมูลคณะกรรมการตามหน้าปัจจุบัน
// ========================================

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

    GROUP BY
        pc.project_id,
        p.project_name,
        pc.committee_type

    ORDER BY
        pc.project_id ASC,
        pc.committee_type ASC

    LIMIT :limit OFFSET :offset
");

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$committees = $stmt->fetchAll(PDO::FETCH_ASSOC);


// ========================================
// 03. กำหนดชื่อประเภทคณะกรรมการ
// ========================================

$committeeTypes = [
    'TOR' => 'คณะกรรมการร่าง TOR',
    'EVALUATION' => 'คณะกรรมการพิจารณาผล',
    'INSPECTION' => 'คณะกรรมการตรวจรับ'
];

?>

<!-- ========================================
     04. Page Header
======================================== -->

<section class="group-page" id="committees">

    <div class="page-header">

        <div>
            <h2>จัดการข้อมูลคณะกรรมการโครงการ</h2>
            <p>เพิ่มข้อมูลบุคลากรและตำแหน่งในคณะกรรมการโครงการ</p>
        </div>

        <div class="page-breadcrumb">
            การดำเนินงาน / คณะกรรมการ
        </div>

    </div>


    <!-- ========================================
         05. Committee Table Panel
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

            <div class="table-tools">

                <input
                    class="search"
                    id="searchInput"
                    placeholder="ค้นหารหัสโครงการหรือชื่อบุคลากร..."
                    oninput="filterTable()">

                <span class="group-count">
                    <?= number_format($totalCommittees) ?> รายการ
                </span>

                <a href="index.php?page=insertcommittee" class="btn-save">
                    + เพิ่มคณะกรรมการ
                </a>

            </div>

        </div>


        <!-- ========================================
             06. Committee Table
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

                    <?php if ($committees): ?>

                        <?php foreach ($committees as $committee): ?>

                            <tr>

                                <!-- รหัสโครงการ -->
                                <td>
                                    <?= htmlspecialchars($committee['project_id']) ?>
                                </td>


                                <!-- ชื่อโครงการ -->
                                <td class="project-name">
                                    <?= htmlspecialchars(
                                        $committee['project_name'] ?? '-'
                                    ) ?>
                                </td>


                                <!-- ประเภทคณะกรรมการ -->
                                <td>
                                    <?= htmlspecialchars(
                                        $committeeTypes[$committee['committee_type']]
                                            ?? $committee['committee_type']
                                    ) ?>
                                </td>


                                <!-- รายชื่อกรรมการและตำแหน่ง -->
                                <td>
                                    <?php
                                    // แสดงรายชื่อกรรมการแยกบรรทัด
                                    $members = explode(
                                        '<br>',
                                        $committee['committee_members'] ?? ''
                                    );

                                    foreach ($members as $member):
                                    ?>

                                        <div style="margin-bottom: 5px;">
                                            <?= htmlspecialchars($member) ?>
                                        </div>

                                    <?php endforeach; ?>
                                </td>


                                <!-- เลขที่คำสั่งแต่งตั้ง -->
                                <td>
                                    <?= htmlspecialchars(
                                        $committee['appointment_order_no'] ?? '-'
                                    ) ?>
                                </td>


                                <!-- หมายเหตุ -->
                                <td>
                                    <?= htmlspecialchars(
                                        $committee['notes'] ?? '-'
                                    ) ?>
                                </td>


                                <!-- จัดการ -->
                                <td>

                                    <!-- ปุ่มแก้ไข -->
                                    <a
                                        href="index.php?page=editcommittee&project_id=<?= urlencode($committee['project_id']) ?>&committee_type=<?= urlencode($committee['committee_type']) ?>"
                                        class="btn-edit">
                                        แก้ไข
                                    </a>


                                    <!-- ปุ่มลบ -->
                                    <form
                                        action="actions/project-committee/delete.php"
                                        method="POST"
                                        onsubmit="return confirmDelete(event)">

                                        <input
                                            type="hidden"
                                            name="project_id"
                                            value="<?= htmlspecialchars($committee['project_id']) ?>">

                                        <input
                                            type="hidden"
                                            name="committee_type"
                                            value="<?= htmlspecialchars($committee['committee_type']) ?>">

                                        <button type="submit" class="btn-delete">
                                            ลบ
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <!-- ไม่มีข้อมูล -->
                        <tr>
                            <td colspan="7" style="text-align: center;">
                                ยังไม่มีข้อมูลคณะกรรมการ
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</section>