<header class="topbar">
    <div style="display:flex;align-items:center">
        <button class="mobile-toggle"
            onclick="document.getElementById('sidebar').classList.toggle('open')">
            ☰
        </button>

        <div class="crumb">หน้าหลัก</div>
    </div>

    <div class="top-actions">
        <div class="user">
            <a href="/BudgetManagement/auth/logout.php"
                class="btn btn-danger"
                onclick="return confirmLogout(event)">
                Logout
            </a>
        </div>
    </div>
</header>

<script>
    function confirmLogout(event) {

        event.preventDefault();

        const logoutUrl = event.currentTarget.href;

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

            if (result.isConfirmed) {
                window.location.href = logoutUrl;
            }

        });

        return false;
    }
</script>