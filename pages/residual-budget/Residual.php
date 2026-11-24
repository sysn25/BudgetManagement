<?php

/**
 * Residual Budget List
 *
 * ตัวแปรจาก layout.php
 *
 * @var PDO $conn
 * @var int $perPage
 */

// ========================================
// 01. กำหนดค่าหน้าปัจจุบัน
// ========================================

// หน้าปัจจุบัน
$currentPage = max(1, (int)($_GET['p'] ?? 1));

// จำนวนรายการต่อหน้า
$perPage = $perPage ?? 10;


// ========================================
// 02. นับจำนวนเงินเหลือจ่ายทั้งหมด
// ========================================

$countStmt = $conn->prepare("
    SELECT COUNT(*)
    FROM residual_budgets
");

$countStmt->execute();

$totalItems = (int)$countStmt->fetchColumn();

$totalResidualBudgets = $totalItems;


// ========================================
// 03. คำนวณ Pagination
// ========================================

// จำนวนหน้าทั้งหมด
$totalPages = (int)ceil($totalItems / $perPage);

// ป้องกันการเปิดหน้าที่เกินจำนวนหน้าที่มี
if ($totalPages > 0 && $currentPage > $totalPages) {
    $currentPage = $totalPages;
}

// คำนวณ OFFSET
$offset = ($currentPage - 1) * $perPage;


// ========================================
// 04. ดึงข้อมูลเงินเหลือจ่าย
// ========================================

$stmt = $conn->prepare("
    SELECT
        rb.residual_id,
        rb.surplus_fiscal_year,
        rb.project_id,
        p.project_name,
        rb.requested_item,
        rb.remaining_budget,
        rb.disbursement_from_balance,
        rb.justification_reason,
        rb.budget_source,
        rb.notes
    FROM residual_budgets rb
    LEFT JOIN projects p
        ON rb.project_id = p.project_id
    ORDER BY rb.residual_id DESC
    LIMIT :limit OFFSET :offset
");

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$residualBudgets = $stmt->fetchAll(PDO::FETCH_ASSOC);


// ========================================
// 05. เตรียม URL สำหรับ Pagination
// ========================================

$paginationParams = $_GET;
$paginationParams['page'] = $_GET['page'] ?? 'residual';

unset($paginationParams['p']);

// ฟังก์ชันสร้างลิงก์เปลี่ยนหน้า
$paginationUrl = static function ($page) use ($paginationParams) {

    $params = $paginationParams;
    $params['p'] = $page;

    return 'index.php?' . http_build_query($params);
};

?>

<!-- ========================================
     06. ส่วนหัวหน้าเพจ
======================================== -->

<section class="group-page">

    <div class="page-header">

        <div>
            <h2>จัดการข้อมูลเงินเหลือจ่าย</h2>
            <p>จัดการข้อมูลเงินเหลือจ่ายและการนำงบประมาณคงเหลือไปใช้</p>
        </div>

        <div class="page-breadcrumb">
            การดำเนินงาน / เงินเหลือจ่าย
        </div>

    </div>


    <!-- ========================================
         07. ส่วนรายการเงินเหลือจ่าย
    ======================================== -->

    <div class="card group-table-card">

        <div class="section-heading">

            <div>
                <h3>รายการเงินเหลือจ่าย</h3>
                <p>ข้อมูลเงินเหลือจ่ายทั้งหมดที่บันทึกไว้ในระบบ</p>
            </div>

            <div class="form-actions">

                <span class="group-count">
                    <?= number_format($totalResidualBudgets) ?> รายการ
                </span>

                <a href="index.php?page=insertresidual" class="btn-save">
                    + เพิ่มเงินเหลือจ่าย
                </a>

            </div>

        </div>


        <!-- ========================================
             08. ตารางแสดงข้อมูลเงินเหลือจ่าย
        ======================================== -->

        <div class="table-responsive">

            <table class="group-table">

                <thead>
                    <tr>
                        <th>ลำดับ</th>
                        <th>ปีที่เกิดเงินเหลือจ่าย</th>
                        <th>รหัสโครงการต้นทาง</th>
                        <th>ชื่อโครงการต้นทาง</th>
                        <th>รายการที่ขอใช้เงินเหลือจ่าย</th>
                        <th>งบประมาณคงเหลือ</th>
                        <th>ผลการเบิกจ่ายจากงบคงเหลือ</th>
                        <th>เหตุผลความจำเป็น</th>
                        <th>แหล่งงบประมาณต้นทาง</th>
                        <th>หมายเหตุ</th>
                        <th>จัดการ</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($residualBudgets): ?>

                        <?php foreach ($residualBudgets as $index => $residual): ?>

                            <tr>

                                <!-- ลำดับ -->
                                <td>
                                    <?= $offset + $index + 1 ?>
                                </td>


                                <!-- ปีที่เกิดเงินเหลือจ่าย -->
                                <td>
                                    <span class="group-id">
                                        <?= htmlspecialchars($residual['surplus_fiscal_year'] ?? '-') ?>
                                    </span>
                                </td>


                                <!-- รหัสโครงการต้นทาง -->
                                <td>
                                    <?= htmlspecialchars($residual['project_id'] ?? '-') ?>
                                </td>


                                <!-- ชื่อโครงการต้นทาง -->
                                <td>
                                    <?= htmlspecialchars($residual['project_name'] ?? '-') ?>
                                </td>


                                <!-- รายการที่ขอใช้เงินเหลือจ่าย -->
                                <td>
                                    <?= htmlspecialchars($residual['requested_item'] ?? '-') ?>
                                </td>


                                <!-- งบประมาณคงเหลือ -->
                                <td>
                                    <?= number_format((float)$residual['remaining_budget'], 2) ?>
                                </td>


                                <!-- ผลการเบิกจ่ายจากงบคงเหลือ -->
                                <td>
                                    <?= number_format((float)$residual['disbursement_from_balance'], 2) ?>
                                </td>


                                <!-- เหตุผลความจำเป็น -->
                                <td>
                                    <?= htmlspecialchars($residual['justification_reason'] ?? '-') ?>
                                </td>


                                <!-- แหล่งงบประมาณต้นทาง -->
                                <td>
                                    <?= htmlspecialchars($residual['budget_source'] ?? '-') ?>
                                </td>


                                <!-- หมายเหตุ -->
                                <td>
                                    <?= htmlspecialchars($residual['notes'] ?? '-') ?>
                                </td>


                                <!-- จัดการ -->
                                <td>

                                    <a
                                        href="index.php?page=editresidual&id=<?= urlencode($residual['residual_id']) ?>"
                                        class="btn-edit">
                                        แก้ไข
                                    </a>

                                    <form
                                        action="actions/residual-budget/delete.php"
                                        method="POST"
                                        onsubmit="return confirmDelete(event)">

                                        <input
                                            type="hidden"
                                            name="residual_id"
                                            value="<?= htmlspecialchars($residual['residual_id']) ?>">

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
                            <td colspan="11" class="empty-data">
                                ยังไม่มีข้อมูลเงินเหลือจ่าย
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</section>