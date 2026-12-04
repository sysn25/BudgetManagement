<?php

/**
 * Returned Budget List
 *
 * ตัวแปรจาก layout.php
 *
 * @var PDO $conn
 * @var int $perPage
 * @var int $currentPage
 * @var int $offset
 */

// ========================================
// 01. กำหนดค่าพื้นฐาน
// ========================================

// จำนวนรายการต่อหน้า
$perPage = $perPage ?? 10;

// หน้าปัจจุบัน
$currentPage = max(1, (int)($_GET['p'] ?? 1));

// รับค่าค้นหา
$search = trim($_GET['search'] ?? '');
$search = mb_substr($search, 0, 100);

// ========================================
// 02. กำหนดเงื่อนไขการค้นหา
// ========================================

$whereSQL = '';
$params = [];

if ($search !== '') {

    $whereSQL = "
        WHERE (
            rb.return_id LIKE :search1
            OR rb.returned_fiscal_year LIKE :search2
            OR rb.project_id LIKE :search3
            OR p.project_name LIKE :search4
            OR rb.plan_project_item LIKE :search5
            OR rb.work_plan LIKE :search6
            OR rb.budget_type LIKE :search7
            OR CAST(rb.remaining_amount AS CHAR) LIKE :search8
            OR rb.surplus_usage_item LIKE :search9
            OR CAST(rb.spent_amount_thb AS CHAR) LIKE :search10
            OR CAST(rb.balance_thb AS CHAR) LIKE :search11
        )
    ";

    $keyword = '%' . $search . '%';

    for ($i = 1; $i <= 11; $i++) {
        $params[':search' . $i] = $keyword;
    }
}

// ========================================
// 03. นับจำนวนข้อมูล
// ========================================

$countSQL = "
    SELECT COUNT(*)
    FROM returned_budgets rb
    LEFT JOIN projects p
        ON rb.project_id = p.project_id
    $whereSQL
";

$stmt = $conn->prepare($countSQL);

foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value, PDO::PARAM_STR);
}

$stmt->execute();

$totalItems = (int)$stmt->fetchColumn();

// จำนวนรายการที่ค้นพบ
$totalReturnedBudgets = $totalItems;

// ========================================
// 04. คำนวณ Pagination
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
// 05. ดึงข้อมูลการส่งคืนเงินคลัง
// ========================================

$sql = "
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

    $whereSQL

    ORDER BY rb.return_id DESC

    LIMIT :limit OFFSET :offset
";

$stmt = $conn->prepare($sql);

// Bind ค่าค้นหา
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value, PDO::PARAM_STR);
}

// Bind Pagination
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$returnedBudgets = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ========================================
// 06. เตรียม URL สำหรับ Pagination
// ========================================

$paginationParams = $_GET;

unset($paginationParams['p']);

$paginationUrl = static function ($page) use ($paginationParams) {

    $params = $paginationParams;
    $params['page'] = 'returned';
    $params['p'] = $page;

    return 'index.php?' . http_build_query($params);
};

// ========================================
// 07. ฟังก์ชันป้องกัน HTML Injection
// ========================================

$e = static function ($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
};

?>

<!-- ========================================
     08. ส่วนหลักของหน้าเพจ
======================================== -->

<section class="group-page">

    <!-- ========================================
         09. ส่วนหัวหน้าเพจ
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
         10. ส่วนรายการส่งคืนเงินคลัง
    ======================================== -->

    <div class="card group-table-card">

        <div class="section-heading">


            <div>
                <h3>รายการส่งคืนเงินคลัง</h3>
                <p>ข้อมูลการส่งคืนเงินคลังทั้งหมดที่บันทึกไว้ในระบบ</p>
            </div>

            <!-- ========================================
             11. ระบบค้นหา
        ======================================== -->

            <div class="form-actions">

                <form action="index.php" method="GET" class="search-form">

                    <input type="hidden" name="page" value="returned">

                    <input
                        type="text"
                        name="search"
                        class="search"
                        placeholder="ค้นหารหัสส่งคืน ปีงบประมาณ หรือชื่อโครงการ..."
                        value="<?= $e($search) ?>">

                    <button type="submit" class="btn-view">
                        ค้นหา
                    </button>

                    <?php if ($search !== ''): ?>

                        <a href="index.php?page=returned" class="btn-view" style="text-decoration:none;">
                            ล้างการค้นหา
                        </a>

                    <?php endif; ?>

                </form>



                <span class="group-count">
                    <?= number_format($totalReturnedBudgets) ?> รายการ
                </span>

                <a href="index.php?page=insertreturned" class="btn-save">
                    + เพิ่มข้อมูลส่งคืนเงินคลัง
                </a>

            </div>
        </div>

        <!-- ข้อมูลผลการค้นหา -->
        <?php if ($search !== ''): ?>

            <div class="panel-sub" style="padding: 0 20px 12px;">

                ผลการค้นหา:

                <strong><?= $e($search) ?></strong>

                พบ <?= number_format($totalItems) ?> รายการ

            </div>

        <?php else: ?>



        <?php endif; ?>

        <!-- ========================================
             12. ตารางแสดงข้อมูลส่งคืนเงินคลัง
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

                    <?php if (!empty($returnedBudgets)): ?>

                        <?php foreach ($returnedBudgets as $index => $returned): ?>

                            <tr>

                                <!-- ลำดับ -->
                                <td>
                                    <?= $offset + $index + 1 ?>
                                </td>

                                <!-- ปีงบประมาณที่ส่งคืนคลัง -->
                                <td>
                                    <span class="group-id">
                                        <?= $e($returned['returned_fiscal_year']) ?>
                                    </span>
                                </td>

                                <!-- รหัสโครงการ -->
                                <td>
                                    <?= $e($returned['project_id']) ?>
                                </td>

                                <!-- ชื่อโครงการ -->
                                <td>
                                    <?= $e($returned['project_name'] ?? '-') ?>
                                </td>

                                <!-- แผนงาน / โครงการ / รายการ -->
                                <td>
                                    <?= $e($returned['plan_project_item'] ?? '-') ?>
                                </td>

                                <!-- รหัสแผนงาน -->
                                <td>
                                    <?= $e($returned['work_plan'] ?? '-') ?>
                                </td>

                                <!-- ประเภทงบประมาณ -->
                                <td>
                                    <?= $e($returned['budget_type'] ?? '-') ?>
                                </td>

                                <!-- วงเงินคงเหลือส่งคืนคลัง -->
                                <td>
                                    <?= number_format((float)$returned['remaining_amount'], 2) ?>
                                </td>

                                <!-- รายการนำเงินเหลือจ่ายไปใช้ก่อนคืน -->
                                <td>
                                    <?= $e($returned['surplus_usage_item'] ?? '-') ?>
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
                                            value="<?= $e($returned['return_id']) ?>">

                                        <button type="submit" class="btn-delete">
                                            ลบ
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="12" class="empty-data">

                                <?php if ($search !== ''): ?>

                                    ไม่พบข้อมูลที่ตรงกับคำค้นหา

                                <?php else: ?>

                                    ยังไม่มีข้อมูลการส่งคืนเงินคลัง

                                <?php endif; ?>

                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>


        <!-- ========================================
             13. Pagination
        ======================================== -->

        <?php if ($totalPages > 1): ?>

            <div class="pagination">

                <!-- ปุ่มก่อนหน้า -->
                <?php if ($currentPage > 1): ?>

                    <a href="<?= $e($paginationUrl($currentPage - 1)) ?>"
                        class="page-link">
                        &laquo; ก่อนหน้า
                    </a>

                <?php endif; ?>


                <!-- หมายเลขหน้า -->
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                    <a
                        href="<?= $e($paginationUrl($i)) ?>"
                        class="page-link <?= ($i === $currentPage) ? 'active' : '' ?>">

                        <?= $i ?>

                    </a>

                <?php endfor; ?>


                <!-- ปุ่มถัดไป -->
                <?php if ($currentPage < $totalPages): ?>

                    <a href="<?= $e($paginationUrl($currentPage + 1)) ?>"
                        class="page-link">
                        ถัดไป &raquo;
                    </a>

                <?php endif; ?>

            </div>

        <?php endif; ?>

    </div>

</section>