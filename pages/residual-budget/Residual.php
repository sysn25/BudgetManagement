
<?php

/**
 * Residual Budget List
 *
 * ตัวแปรจาก layout.php
 *
 * @var PDO $conn
 */

// ========================================
// 01. ฟังก์ชันจัดการข้อมูล
// ========================================

$e = static function ($value) {
    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};


// ========================================
// 02. กำหนดค่า Pagination
// ========================================

$perPage = 10;
$currentPage = max(1, (int)($_GET['p'] ?? 1));


// ========================================
// 03. รับค่าค้นหา
// ========================================

$search = trim($_GET['search'] ?? '');
$search = mb_substr($search, 0, 100);


// ========================================
// 04. สร้างเงื่อนไข SQL
// ========================================

$whereSQL = '';
$params = [];

if ($search !== '') {

    $whereSQL = "
        WHERE
            CAST(rb.residual_id AS CHAR) LIKE :residual_id
            OR CAST(rb.surplus_fiscal_year AS CHAR) LIKE :fiscal_year
            OR rb.project_id LIKE :project_id
            OR p.project_name LIKE :project_name
            OR rb.requested_item LIKE :requested_item
            OR CAST(rb.remaining_budget AS CHAR) LIKE :remaining_budget
            OR CAST(rb.disbursement_from_balance AS CHAR) LIKE :disbursement
            OR rb.justification_reason LIKE :justification
            OR rb.budget_source LIKE :budget_source
            OR rb.notes LIKE :notes
    ";

    $keyword = '%' . $search . '%';

    $params = [
        ':residual_id' => $keyword,
        ':fiscal_year' => $keyword,
        ':project_id' => $keyword,
        ':project_name' => $keyword,
        ':requested_item' => $keyword,
        ':remaining_budget' => $keyword,
        ':disbursement' => $keyword,
        ':justification' => $keyword,
        ':budget_source' => $keyword,
        ':notes' => $keyword
    ];
}


// ========================================
// 05. นับจำนวนเงินเหลือจ่าย
// ========================================

$countStmt = $conn->prepare("
    SELECT COUNT(*)
    FROM residual_budgets rb
    LEFT JOIN projects p
        ON rb.project_id = p.project_id
    $whereSQL
");

foreach ($params as $key => $value) {
    $countStmt->bindValue($key, $value, PDO::PARAM_STR);
}

$countStmt->execute();

$totalItems = (int)$countStmt->fetchColumn();
$totalResidualBudgets = $totalItems;


// ========================================
// 06. คำนวณ Pagination
// ========================================

$totalPages = (int)ceil($totalItems / $perPage);

if ($totalPages > 0 && $currentPage > $totalPages) {
    $currentPage = $totalPages;
}

if ($totalPages === 0) {
    $currentPage = 1;
}

$offset = ($currentPage - 1) * $perPage;

$startItem = $totalItems > 0 ? $offset + 1 : 0;
$endItem = min($offset + $perPage, $totalItems);


// ========================================
// 07. ดึงข้อมูลเงินเหลือจ่าย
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

    $whereSQL

    ORDER BY rb.residual_id DESC

    LIMIT :limit OFFSET :offset
");

foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value, PDO::PARAM_STR);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$residualBudgets = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!-- ========================================
     08. ส่วนหัวหน้าเพจ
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
         09. ส่วนรายการเงินเหลือจ่าย
    ======================================== -->

    <div class="card group-table-card">

        <div class="section-heading">

            <div>
                <h3>รายการเงินเหลือจ่าย</h3>
                <p>ข้อมูลเงินเหลือจ่ายทั้งหมดที่บันทึกไว้ในระบบ</p>
            </div>

            <div class="table-tools">

                <!-- ระบบค้นหา -->
                <form
                    method="GET"
                    action="index.php"
                    class="table-tools">

                    <input
                        type="hidden"
                        name="page"
                        value="residual">

                    <input
                        class="search"
                        type="text"
                        name="search"
                        value="<?= $e($search) ?>"
                        placeholder="ค้นหารหัสโครงการ ชื่อโครงการ หรือรายการเงินเหลือจ่าย...">

                    <button
                        type="submit"
                        class="btn-view">
                        ค้นหา
                    </button>

                    <?php if ($search !== ''): ?>

                        <a
                            href="index.php?page=residual"
                            class="btn-view"
                            style="text-decoration:none;">
                            ล้างค้นหา
                        </a>

                    <?php endif; ?>

                </form>

                <span class="group-count">
                    <?= number_format($totalResidualBudgets) ?> รายการ
                </span>

                <a
                    href="index.php?page=insertresidual"
                    class="btn-save">
                    + เพิ่มเงินเหลือจ่าย
                </a>

            </div>

        </div>


        <!-- ข้อมูลผลการค้นหา -->
        <?php if ($search !== ''): ?>

            <div class="panel-sub" style="padding: 0 20px 12px;">

                ผลการค้นหา:

                <strong><?= $e($search) ?></strong>

                พบ <?= number_format($totalResidualBudgets) ?> รายการ

            </div>

        <?php endif; ?>


        <!-- ========================================
             10. ตารางเงินเหลือจ่าย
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

                    <?php if (!empty($residualBudgets)): ?>

                        <?php foreach ($residualBudgets as $index => $residual): ?>

                            <tr>

                                <td>
                                    <?= $offset + $index + 1 ?>
                                </td>

                                <td>
                                    <span class="group-id">
                                        <?= $e($residual['surplus_fiscal_year']) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= $e($residual['project_id']) ?>
                                </td>

                                <td>
                                    <?= $e($residual['project_name'] ?? '-') ?>
                                </td>

                                <td>
                                    <?= $e($residual['requested_item']) ?>
                                </td>

                                <td>
                                    <?= number_format((float)$residual['remaining_budget'], 2) ?>
                                </td>

                                <td>
                                    <?= number_format((float)$residual['disbursement_from_balance'], 2) ?>
                                </td>

                                <td>
                                    <?= $e($residual['justification_reason']) ?>
                                </td>

                                <td>
                                    <?= $e($residual['budget_source']) ?>
                                </td>

                                <td>
                                    <?= $e($residual['notes']) ?>
                                </td>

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
                                            value="<?= $e($residual['residual_id']) ?>">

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
                            <td colspan="11" class="empty-data">

                                <?php if ($search !== ''): ?>
                                    ไม่พบข้อมูลที่ตรงกับคำค้นหา
                                <?php else: ?>
                                    ยังไม่มีข้อมูลเงินเหลือจ่าย
                                <?php endif; ?>

                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>


        <!-- ========================================
             11. Pagination
        ======================================== -->

        <?php if ($totalPages > 1): ?>

            <div class="pagination">

                <?php if ($currentPage > 1): ?>

                    <a href="index.php?page=residual&p=<?= $currentPage - 1 ?>&search=<?= urlencode($search) ?>">
                        ก่อนหน้า
                    </a>

                <?php endif; ?>

                <span>
                    หน้า <?= $currentPage ?> / <?= $totalPages ?>
                </span>

                <?php if ($currentPage < $totalPages): ?>

                    <a href="index.php?page=residual&p=<?= $currentPage + 1 ?>&search=<?= urlencode($search) ?>">
                        ถัดไป
                    </a>

                <?php endif; ?>

            </div>

        <?php endif; ?>

    </div>

</section>
