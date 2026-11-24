<?php

/**
 * ตัวแปรที่รับมาจาก layout.php
 *
 * @var int $totalItems
 * @var int $perPage
 * @var int $currentPage
 * @var int $totalPages
 */

$startItem = $totalItems > 0
    ? (($currentPage - 1) * $perPage) + 1
    : 0;

$endItem = min($currentPage * $perPage, $totalItems);


if (!function_exists('paginationUrl')) {

    function paginationUrl($page)
    {
        $params = $_GET;
        $params['p'] = $page;

        return '?' . http_build_query($params);
    }
}

?>

<div class="pagination">

    <div class="pagination-info">
        แสดง <?= $startItem ?>
        - <?= $endItem ?>
        จาก <?= number_format($totalItems) ?> รายการ
    </div>

    <?php if ($totalPages > 1): ?>

        <div class="pagination-buttons">

            <a href="<?= htmlspecialchars(paginationUrl(1)) ?>"
                class="page-btn <?= $currentPage == 1 ? 'disabled' : '' ?>">
                «
            </a>

            <a href="<?= htmlspecialchars(paginationUrl(max(1, $currentPage - 1))) ?>"
                class="page-btn <?= $currentPage == 1 ? 'disabled' : '' ?>">
                ‹
            </a>

            <?php

            $startPage = max(1, $currentPage - 2);
            $endPage = min($totalPages, $currentPage + 2);

            for ($i = $startPage; $i <= $endPage; $i++):

            ?>

                <a href="<?= htmlspecialchars(paginationUrl($i)) ?>"
                    class="page-btn <?= $currentPage == $i ? 'active' : '' ?>">
                    <?= $i ?>
                </a>

            <?php endfor; ?>

            <a href="<?= htmlspecialchars(paginationUrl(min($totalPages, $currentPage + 1))) ?>"
                class="page-btn <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
                ›
            </a>

            <a href="<?= htmlspecialchars(paginationUrl($totalPages)) ?>"
                class="page-btn <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
                »
            </a>

        </div>

    <?php endif; ?>

</div>