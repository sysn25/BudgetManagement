/* ========================================
   01. SIDEBAR MOBILE
======================================== */

function toggleSidebar() {

    const sidebar = document.getElementById('sidebar');

    if (!sidebar) return;

    sidebar.classList.toggle('open');

    document.body.classList.toggle(
        'sidebar-open',
        sidebar.classList.contains('open')
    );

}


/* ========================================
   02. CLOSE SIDEBAR
======================================== */

function closeSidebar() {

    const sidebar = document.getElementById('sidebar');

    if (!sidebar) return;

    sidebar.classList.remove('open');

    document.body.classList.remove('sidebar-open');

}


/* ========================================
   03. DROPDOWN
======================================== */

function toggleDropdown(button) {

    if (!button) return;

    const dropdown = button.closest('.nav-dropdown');

    if (!dropdown) return;

    dropdown.classList.toggle('open');

}


/* ========================================
   04. CLOSE SIDEBAR WHEN CLICK LINK
======================================== */

document.addEventListener('DOMContentLoaded', function () {

    const sidebar = document.getElementById('sidebar');

    if (!sidebar) return;

    const links = sidebar.querySelectorAll(
        'a.nav-link, a.dropdown-link'
    );

    links.forEach(function (link) {

        link.addEventListener('click', function () {

            if (window.innerWidth <= 700) {
                closeSidebar();
            }

        });

    });

});


/* ========================================
   05. CLOSE SIDEBAR WITH ESCAPE
======================================== */

document.addEventListener('keydown', function (event) {

    if (event.key === 'Escape') {
        closeSidebar();
    }

});


/* ========================================
   06. RESET SIDEBAR WHEN RESIZE
======================================== */

window.addEventListener('resize', function () {

    if (window.innerWidth > 700) {
        closeSidebar();
    }

});


/* ========================================
   07. CONFIRM DELETE
======================================== */

function confirmDelete(event) {

    event.preventDefault();

    const form = event.currentTarget;

    if (typeof Swal === 'undefined') {
        if (confirm('คุณต้องการลบข้อมูลนี้ใช่หรือไม่')) {
            form.submit();
        }
        return false;
    }

    Swal.fire({

        title: 'ยืนยันการลบ?',

        text: 'คุณต้องการลบกลุ่มโครงการนี้ใช่หรือไม่',

        icon: 'warning',

        showCancelButton: true,

        confirmButtonColor: '#d33',

        cancelButtonColor: '#6c757d',

        confirmButtonText: 'ยืนยันการลบ',

        cancelButtonText: 'ยกเลิก'

    }).then((result) => {

        if (result.isConfirmed) {
            form.submit();
        }

    });

    return false;

}


/* ========================================
   08. ALLOCATION FILTER
======================================== */

function changeAllocationFilter() {

    const filter = document.getElementById('allocationFilter');

    if (!filter) return;

    const status = filter.value;

    window.location.href =
        'index.php?page=budgetallocation&allocation=' +
        encodeURIComponent(status);

}


/* ========================================
   09. SEARCH TABLE
======================================== */

function filterTable() {

    const input = document.getElementById('searchInput');

    const table = document.getElementById('projectRows');

    if (!input || !table) return;

    const filter = input.value
        .trim()
        .toLocaleLowerCase();

    const rows = table.querySelectorAll('tr');

    let visibleCount = 0;

    rows.forEach(function (row) {

        const rowText = row.textContent
            .toLocaleLowerCase();

        const isMatch = rowText.includes(filter);

        row.style.display = isMatch ? '' : 'none';

        if (isMatch) {
            visibleCount++;
        }

    });

    // สร้างข้อความเมื่อไม่พบข้อมูล
    let noResult = document.getElementById('noSearchResult');

    if (!noResult) {

        noResult = document.createElement('div');

        noResult.id = 'noSearchResult';

        noResult.textContent = 'ไม่พบข้อมูลที่ค้นหา';

        noResult.style.textAlign = 'center';

        noResult.style.padding = '20px';

        noResult.style.color = '#888';

        table.parentElement.appendChild(noResult);

    }

    noResult.style.display =
        visibleCount === 0 ? 'block' : 'none';

}


/* ========================================
   10. CONTRACT SELECT
======================================== */

document.addEventListener('DOMContentLoaded', function () {

    const contractSelect = document.getElementById('contract_no');

    const projectInput = document.getElementById('project_id');

    if (!contractSelect || !projectInput) return;

    function updateProjectId() {

        const selectedOption =
            contractSelect.options[contractSelect.selectedIndex];

        projectInput.value =
            selectedOption?.dataset.project || '';

    }

    contractSelect.addEventListener('change', updateProjectId);

    // แสดงรหัสโครงการเมื่อเปิดหน้าแก้ไข
    updateProjectId();

});


/* ========================================
   11. CALCULATE SCHEDULE STATUS
======================================== */

function calculateScheduleStatus() {

    const dueInput = document.getElementById(
        'contract_disbursement_date'
    );

    const submissionInput = document.getElementById(
        'payment_submission_date'
    );

    const statusInput = document.getElementById(
        'schedule_status'
    );

    const hiddenStatus = document.getElementById(
        'is_on_schedule'
    );

    if (
        !dueInput ||
        !submissionInput ||
        !statusInput ||
        !hiddenStatus
    ) {
        return;
    }

    const dueDate = dueInput.value;

    const submissionDate = submissionInput.value;

    // ยังไม่ได้ระบุวันที่กำหนดส่ง
    if (!dueDate) {

        statusInput.value = 'กรุณาระบุวันที่กำหนดส่งมอบ';

        hiddenStatus.value = 'PENDING';

        return;

    }

    // มีวันที่ส่งเอกสารจริง
    if (submissionDate) {

        if (submissionDate <= dueDate) {

            statusInput.value = 'เป็นไปตามงวดงาน';

            hiddenStatus.value = 'ON_TRACK';

        } else {

            statusInput.value = 'ไม่เป็นไปตามงวดงาน (ล่าช้า)';

            hiddenStatus.value = 'DELAYED';

        }

        return;

    }

    // ยังไม่ได้ส่งเอกสาร
    const today = new Date();

    const todayString =
        today.getFullYear() + '-' +
        String(today.getMonth() + 1).padStart(2, '0') + '-' +
        String(today.getDate()).padStart(2, '0');

    if (todayString > dueDate) {

        statusInput.value = 'เกินกำหนดส่งมอบ';

        hiddenStatus.value = 'DELAYED';

    } else {

        statusInput.value = 'อยู่ระหว่างดำเนินการ';

        hiddenStatus.value = 'PENDING';

    }

}


/* ========================================
   12. SCHEDULE EVENT LISTENERS
======================================== */

document.addEventListener('DOMContentLoaded', function () {

    const dueInput = document.getElementById(
        'contract_disbursement_date'
    );

    const submissionInput = document.getElementById(
        'payment_submission_date'
    );

    if (dueInput) {

        dueInput.addEventListener(
            'change',
            calculateScheduleStatus
        );

    }

    if (submissionInput) {

        submissionInput.addEventListener(
            'change',
            calculateScheduleStatus
        );

    }

    // คำนวณสถานะเมื่อเปิดหน้าเพิ่มหรือแก้ไข
    calculateScheduleStatus();

});
