<?php

/**
 * ========================================
 * ตัวแปรที่รับมาจาก layout.php
 * ========================================
 *
 * @var int $totalItems
 * @var int $perPage
 * @var int $currentPage
 * @var int $totalPages
 */


// ========================================
// 01. คำนวณช่วงรายการที่กำลังแสดง
// ========================================

$startItem = $totalItems > 0
    ? (($currentPage - 1) * $perPage) + 1
    : 0;

$endItem = min($currentPage * $perPage, $totalItems);


// ========================================
// 02. สร้าง URL สำหรับ Pagination
// ========================================

if (!function_exists('paginationUrl')) {

    function paginationUrl($page)
    {
        $params = $_GET;

        $params['p'] = $page;

        return '?' . http_build_query($params);
    }
}


// ========================================
// 03. กำหนดช่วงหมายเลขหน้า
// ========================================

$startPage = max(1, $currentPage - 2);

$endPage = min($totalPages, $currentPage + 2);

?>

<!-- ========================================
     04. ส่วนแสดงผล Pagination
======================================== -->

<div class="pagination">


    <!-- ----------------------------------------
         04.1 แสดงช่วงรายการ
    ---------------------------------------- -->

    <div class="pagination-info">

        แสดง <?= $startItem ?>
        - <?= $endItem ?>
        จาก <?= number_format($totalItems) ?> รายการ

    </div>


    <!-- ----------------------------------------
         04.2 แสดงปุ่มเปลี่ยนหน้า
    ---------------------------------------- -->

    <?php if ($totalPages > 1): ?>

        <div class="pagination-buttons">


            <!-- ไปหน้าแรก -->
            <a
                href="<?= htmlspecialchars(paginationUrl(1)) ?>"
                class="page-btn <?= $currentPage == 1 ? 'disabled' : '' ?>">
                «
            </a>


            <!-- ย้อนกลับหนึ่งหน้า -->
            <a
                href="<?= htmlspecialchars(paginationUrl(max(1, $currentPage - 1))) ?>"
                class="page-btn <?= $currentPage == 1 ? 'disabled' : '' ?>">
                ‹
            </a>


            <!-- หมายเลขหน้า -->
            <?php for ($i = $startPage; $i <= $endPage; $i++): ?>

                <a
                    href="<?= htmlspecialchars(paginationUrl($i)) ?>"
                    class="page-btn <?= $currentPage == $i ? 'active' : '' ?>">
                    <?= $i ?>
                </a>

            <?php endfor; ?>


            <!-- ไปหน้าถัดไป -->
            <a
                href="<?= htmlspecialchars(paginationUrl(min($totalPages, $currentPage + 1))) ?>"
                class="page-btn <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
                ›
            </a>


            <!-- ไปหน้าสุดท้าย -->
            <a
                href="<?= htmlspecialchars(paginationUrl($totalPages)) ?>"
                class="page-btn <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
                »
            </a>

        </div>

    <?php endif; ?>

</div>