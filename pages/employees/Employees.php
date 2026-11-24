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
   01. นับจำนวนบุคลากรทั้งหมด
======================================== */

$countStmt = $conn->prepare("
    SELECT COUNT(*)
    FROM employees
");

$countStmt->execute();

$totalItems = (int)$countStmt->fetchColumn();

$totalEmployees = $totalItems;


/* ========================================
   02. ดึงข้อมูลบุคลากรตามหน้าปัจจุบัน
======================================== */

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
    ORDER BY e.employees_id ASC
    LIMIT :limit OFFSET :offset
");

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$employees = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!-- ========================================
     03. Employee Page
======================================== -->

<section class="group-page">

    <!-- Page Header -->
    <div class="page-header">

        <div>
            <h2>จัดการข้อมูลบุคลากร</h2>
            <p>จัดการข้อมูลพื้นฐานของบุคลากรในระบบ</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลพื้นฐาน / บุคลากร
        </div>

    </div>


    <!-- ========================================
         04. Employee Table
    ======================================== -->

    <div class="card group-table-card">

        <!-- Section Heading -->
        <div class="section-heading">

            <div>
                <h3>รายการบุคลากร</h3>
                <p>ข้อมูลบุคลากรที่บันทึกไว้ในระบบ</p>
            </div>

            <div class="form-actions">

                <span class="group-count">
                    <?= number_format($totalEmployees) ?> รายการ
                </span>

                <a
                    href="index.php?page=insertemployee"
                    class="btn-save">
                    + เพิ่มบุคลากร
                </a>

            </div>

        </div>


        <!-- Employee Data Table -->
        <div class="table-responsive">

            <table class="group-table">

                <thead>
                    <tr>
                        <th width="70">ลำดับ</th>
                        <th>รหัสบุคลากร</th>
                        <th>ชื่อ - นามสกุล</th>
                        <th>กลุ่มงานที่สังกัด</th>
                        <th width="150">จัดการ</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($employees): ?>

                        <?php foreach ($employees as $index => $employee): ?>

                            <tr>

                                <!-- ลำดับ -->
                                <td>
                                    <?= $offset + $index + 1 ?>
                                </td>

                                <!-- รหัสบุคลากร -->
                                <td>
                                    <span class="group-id">
                                        <?= htmlspecialchars($employee['employees_id']) ?>
                                    </span>
                                </td>

                                <!-- ชื่อ - นามสกุล -->
                                <td>
                                    <?= htmlspecialchars(
                                        $employee['first_name'] . ' ' . $employee['last_name']
                                    ) ?>
                                </td>

                                <!-- กลุ่มงานที่สังกัด -->
                                <td>
                                    <?= htmlspecialchars(
                                        $employee['resp_group_name'] ?? 'ไม่ระบุกลุ่มงาน'
                                    ) ?>
                                </td>

                                <!-- จัดการข้อมูล -->
                                <td>

                                    <a
                                        href="index.php?page=editemployee&id=<?= urlencode($employee['employees_id']) ?>"
                                        class="btn-edit">
                                        แก้ไข
                                    </a>

                                    <form
                                        action="actions/employee/delete.php"
                                        method="POST"
                                        onsubmit="return confirmDelete(event)">

                                        <input
                                            type="hidden"
                                            name="employees_id"
                                            value="<?= htmlspecialchars($employee['employees_id']) ?>">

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
                            <td colspan="5" class="empty-data">
                                ยังไม่มีข้อมูลบุคลากร
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</section>