<?php



if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'index.php';
require_once __DIR__ . '/config/condb.php';

if (!isset($_SESSION['admin_login'])) {
    $_SESSION['error'] = 'คุณไม่มีสิทธิ์เข้าถึง';
    header("Location: auth/login.php");
    exit;
}

// ==========================================
// Pagination ส่วนกลาง
// ==========================================

$perPage = 10;

$currentPage = max(1, (int)($_GET['p'] ?? 1));

$offset = ($currentPage - 1) * $perPage;

?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <title>Dashboard</title>
</head>

<body>

    <div class="app">

        <?php include __DIR__ . "/include/sidebar.php"; ?>

        <main class="main" id="dashboard">

            <?php include __DIR__ . "/include/header.php"; ?>

            <div class="content">

                <?php include __DIR__ . "/" . $content; ?>


                <!-- Pagination ส่วนกลาง -->
                <?php

                if (isset($totalItems)) {

                    $totalPages = (int)ceil($totalItems / $perPage);

                    if ($totalPages > 0 && $currentPage > $totalPages) {
                        $currentPage = $totalPages;
                    }

                    include __DIR__ . "/include/pagination.php";
                }

                ?>

            </div>

        </main>

        <?php include __DIR__ . "/include/footer.php"; ?>

    </div>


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


    <script src="assets/js/script.js"></script>

</body>

</html>