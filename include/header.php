<!-- ========================================
     01. Topbar / Header
======================================== -->

<header class="topbar">


    <!-- ----------------------------------------
         01.1 ส่วนซ้ายของ Header
    ---------------------------------------- -->

    <div style="display: flex; align-items: center;">

        <!-- Mobile Sidebar Toggle -->
        <button
            type="button"
            class="mobile-toggle"
            onclick="toggleSidebar()">

            <i class="bi bi-list"></i>

        </button>


        <!-- Breadcrumb -->
        <div class="crumb">
            หน้าหลัก
        </div>

    </div>


    <!-- ----------------------------------------
         01.2 ส่วนขวาของ Header
    ---------------------------------------- -->

    <div class="top-actions">

        <div class="user">

            <!-- Logout Button -->
            <a
                href="auth/logout.php"
                class="btn btn-danger"
                onclick="return confirmLogout(event)">

                Logout

            </a>

        </div>

    </div>

</header>


<!-- ========================================
     02. Logout Confirmation
======================================== -->

<script>
    // ========================================
    // 02.1 ยืนยันการออกจากระบบ
    // ========================================

    function confirmLogout(event) {

        event.preventDefault();

        const logoutUrl = event.currentTarget.href;


        // แสดงหน้าต่างยืนยันด้วย SweetAlert2
        Swal.fire({

            title: 'ต้องการออกจากระบบ?',

            text: 'คุณต้องการออกจากระบบใช่หรือไม่',

            icon: 'warning',

            showCancelButton: true,

            confirmButtonColor: '#d33',

            cancelButtonColor: '#6c757d',

            confirmButtonText: 'ออกจากระบบ',

            cancelButtonText: 'ยกเลิก',

            reverseButtons: true

        }).then((result) => {

            // หากยืนยัน ให้ออกจากระบบ
            if (result.isConfirmed) {

                window.location.href = logoutUrl;

            }

        });

        return false;

    }
</script>