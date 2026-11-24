<?php

// ========================================
// 01. เริ่มต้น Session
// ========================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ========================================
// 02. โหลดไฟล์ที่จำเป็น
// ========================================

require_once 'index.php';
require_once __DIR__ . '/config/condb.php';


// ========================================
// 03. กำหนดค่า Pagination ส่วนกลาง
// ========================================

$perPage = 10;

$currentPage = max(1, (int)($_GET['p'] ?? 1));

$offset = ($currentPage - 1) * $perPage;

?>

<!DOCTYPE html>
<html lang="th">

<head>

    <!-- ========================================
         04. ตั้งค่าพื้นฐาน HTML
    ======================================== -->

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <!-- ========================================
         05. โหลด CSS Libraries
    ======================================== -->

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


    <!-- ========================================
         06. โหลด JavaScript Libraries
    ======================================== -->

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <!-- Page Title -->
    <title>Dashboard</title>

</head>

<body>

    <!-- ========================================
         07. โครงสร้างหลักของเว็บไซต์
    ======================================== -->

    <div class="app">

        <!-- Sidebar -->
        <?php include __DIR__ . "/include/sidebar.php"; ?>


        <!-- Main Content -->
        <main class="main" id="dashboard">

            <!-- Header -->
            <?php include __DIR__ . "/include/header.php"; ?>


            <!-- ========================================
                 08. ส่วนแสดงเนื้อหาของแต่ละหน้า
            ======================================== -->

            <div class="content">

                <?php include __DIR__ . "/" . $content; ?>


                <!-- ========================================
                     09. Pagination ส่วนกลาง
                ======================================== -->

                <?php

                // หน้าที่ไม่ต้องการแสดง Pagination
                $hidePagination = [
                    'pages/Dashboard.php',
                    'pages/Report.php'
                ];

                // ตรวจสอบว่าหน้านี้ต้องแสดง Pagination หรือไม่
                if (
                    isset($totalItems) &&
                    !in_array($content, $hidePagination, true)
                ) {

                    // คำนวณจำนวนหน้าทั้งหมด
                    $totalPages = (int)ceil($totalItems / $perPage);


                    // ตรวจสอบหน้าปัจจุบันไม่ให้เกินจำนวนหน้าทั้งหมด
                    if ($totalPages > 0 && $currentPage > $totalPages) {
                        $currentPage = $totalPages;
                    }


                    // โหลดไฟล์ Pagination
                    include __DIR__ . "/include/pagination.php";
                }

                ?>

            </div>

        </main>


        <!-- Footer -->
        <?php include __DIR__ . "/include/footer.php"; ?>

    </div>


    <!-- ========================================
         10. แสดงข้อความแจ้งเตือน SweetAlert2
    ======================================== -->

    <?php

    if (isset($_SESSION['alert'])):

        $alert = $_SESSION['alert'];

        unset($_SESSION['alert']);

    ?>

        <script>
            Swal.fire({
                icon: <?= json_encode($alert['icon']) ?>,
                title: <?= json_encode($alert['title'], JSON_UNESCAPED_UNICODE) ?>,
                text: <?= json_encode($alert['text'], JSON_UNESCAPED_UNICODE) ?>,
                confirmButtonText: 'ตกลง'
            });
        </script>

    <?php endif; ?>


    <!-- ========================================
         11. โหลด JavaScript สำหรับเว็บไซต์
    ======================================== -->

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Custom JavaScript -->
    <script src="assets/js/script.js"></script>

</body>

</html>