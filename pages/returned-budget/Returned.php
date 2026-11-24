<?php

/**
 * Returned Budget List
 *
 * ตัวแปรจาก layout.php
 *
 * @var PDO $conn
 * @var int $perPage
 */

// ========================================
// 01. กำหนดค่า Pagination
// ========================================

// จำนวนรายการต่อหน้า
$perPage = $perPage ?? 10;

// หน้าปัจจุบัน
$currentPage = max(1, (int)($_GET['p'] ?? 1));


// ========================================
// 02. นับจำนวนข้อมูลทั้งหมด
// ========================================

$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM returned_budgets
");

$stmt->execute();

$totalItems = (int)$stmt->fetchColumn();

$totalReturnedBudgets = $totalItems;


// ========================================
// 03. คำนวณจำนวนหน้าและ OFFSET
// ========================================

// จำนวนหน้าทั้งหมด
$totalPages = (int)ceil($totalItems / $perPage);

// ป้องกันการเลือกหน้าที่เกินจำนวนหน้าที่มี
if ($totalPages > 0 && $currentPage > $totalPages) {
    $currentPage = $totalPages;
}

// คำนวณตำแหน่งเริ่มต้น
$offset = ($currentPage - 1) * $perPage;


// ========================================
// 04. ดึงข้อมูลการส่งคืนเงินคลัง
// ========================================

$stmt = $conn->prepare("
    SELECT
        rb.return_id,
        rb.returned_fiscal_year,
        rb.project_id,
        p.project_name,
        rb.plan_project_item,
        rb.work_plan,
        rb.budget_type,
        rb.remaining_amount,
        rb.surplus_usage_item,
        rb.spent_amount_thb,
        rb.balance_thb
    FROM returned_budgets rb
    LEFT JOIN projects p
        ON rb.project_id = p.project_id
    ORDER BY rb.return_id DESC
    LIMIT :limit OFFSET :offset
");

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$returnedBudgets = $stmt->fetchAll(PDO::FETCH_ASSOC);


// ========================================
// 05. เตรียม URL สำหรับ Pagination
// ========================================

$paginationParams = $_GET;

unset($paginationParams['p']);

// ฟังก์ชันสร้างลิงก์เปลี่ยนหน้า
$paginationUrl = static function ($page) use ($paginationParams) {

    $params = $paginationParams;
    $params['p'] = $page;

    return 'index.php?' . http_build_query($params);
};

?>

<!-- ========================================
     06. ส่วนหลักของหน้าเพจ
======================================== -->

<section class="group-page">


    <!-- ========================================
         07. ส่วนหัวหน้าเพจ
    ======================================== -->

    <div class="page-header">

        <div>
            <h2>จัดการข้อมูลการส่งคืนเงินคลัง</h2>
            <p>จัดการข้อมูลวงเงินคงเหลือและการส่งคืนเงินคลัง</p>
        </div>

        <div class="page-breadcrumb">
            การดำเนินงาน / ส่งคืนเงินคลัง
        </div>

    </div>


    <!-- ========================================
         08. ส่วนรายการส่งคืนเงินคลัง
    ======================================== -->

    <div class="card group-table-card">

        <div class="section-heading">

            <div>
                <h3>รายการส่งคืนเงินคลัง</h3>
                <p>ข้อมูลการส่งคืนเงินคลังทั้งหมดที่บันทึกไว้ในระบบ</p>
            </div>

            <div class="form-actions">

                <span class="group-count">
                    <?= $totalReturnedBudgets ?> รายการ
                </span>

                <a href="index.php?page=insertreturned" class="btn-save">
                    + เพิ่มข้อมูลส่งคืนเงินคลัง
                </a>

            </div>

        </div>


        <!-- ========================================
             09. ตารางแสดงข้อมูลส่งคืนเงินคลัง
        ======================================== -->

        <div class="table-responsive">

            <table class="group-table">

                <thead>
                    <tr>
                        <th>ลำดับ</th>
                        <th>ปีงบประมาณที่ส่งคืนคลัง</th>
                        <th>รหัสโครงการ</th>
                        <th>ชื่อโครงการ</th>
                        <th>แผนงาน/โครงการ/รายการ</th>
                        <th>รหัสแผนงาน</th>
                        <th>ประเภทงบประมาณ</th>
                        <th>วงเงินคงเหลือส่งคืนคลัง</th>
                        <th>รายการนำเงินเหลือจ่ายไปใช้ก่อนคืน</th>
                        <th>วงเงินใช้จ่ายไปแล้ว (บาท)</th>
                        <th>ยอดคงเหลือสุทธิส่งคืนคลัง (บาท)</th>
                        <th>จัดการ</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($returnedBudgets): ?>

                        <?php foreach ($returnedBudgets as $index => $returned): ?>

                            <tr>

                                <!-- ลำดับ -->
                                <td>
                                    <?= $offset + $index + 1 ?>
                                </td>


                                <!-- ปีงบประมาณที่ส่งคืนคลัง -->
                                <td>
                                    <span class="group-id">
                                        <?= htmlspecialchars($returned['returned_fiscal_year']) ?>
                                    </span>
                                </td>


                                <!-- รหัสโครงการ -->
                                <td>
                                    <?= htmlspecialchars($returned['project_id']) ?>
                                </td>


                                <!-- ชื่อโครงการ -->
                                <td>
                                    <?= htmlspecialchars($returned['project_name'] ?? '-') ?>
                                </td>


                                <!-- แผนงาน / โครงการ / รายการ -->
                                <td>
                                    <?= htmlspecialchars($returned['plan_project_item'] ?? '-') ?>
                                </td>


                                <!-- รหัสแผนงาน -->
                                <td>
                                    <?= htmlspecialchars($returned['work_plan'] ?? '-') ?>
                                </td>


                                <!-- ประเภทงบประมาณ -->
                                <td>
                                    <?= htmlspecialchars($returned['budget_type'] ?? '-') ?>
                                </td>


                                <!-- วงเงินคงเหลือส่งคืนคลัง -->
                                <td>
                                    <?= number_format((float)$returned['remaining_amount'], 2) ?>
                                </td>


                                <!-- รายการนำเงินเหลือจ่ายไปใช้ก่อนคืน -->
                                <td>
                                    <?= htmlspecialchars($returned['surplus_usage_item'] ?? '-') ?>
                                </td>


                                <!-- วงเงินใช้จ่ายไปแล้ว -->
                                <td>
                                    <?= number_format((float)$returned['spent_amount_thb'], 2) ?>
                                </td>


                                <!-- ยอดคงเหลือสุทธิส่งคืนคลัง -->
                                <td>
                                    <?= number_format((float)$returned['balance_thb'], 2) ?>
                                </td>


                                <!-- จัดการ -->
                                <td>

                                    <a
                                        href="index.php?page=editreturned&id=<?= urlencode($returned['return_id']) ?>"
                                        class="btn-edit">
                                        แก้ไข
                                    </a>

                                    <form
                                        action="actions/returned-budget/delete.php"
                                        method="POST"
                                        onsubmit="return confirmDelete(event)">

                                        <input
                                            type="hidden"
                                            name="return_id"
                                            value="<?= htmlspecialchars($returned['return_id']) ?>">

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
                            <td colspan="12" class="empty-data">
                                ยังไม่มีข้อมูลการส่งคืนเงินคลัง
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</section>