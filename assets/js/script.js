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


function confirmDelete(event) {
    event.preventDefault();

    const form = event.target;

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

function changeAllocationFilter() {

    const status = document.getElementById('allocationFilter').value;

    window.location.href =
        'index.php?page=budgetallocation&allocation=' + status;
}

// ค้นหาข้อมูลในตารางหน้าปัจจุบัน
function filterTable() {

    const input = document.getElementById('searchInput');
    const filter = input.value.toLowerCase();

    const table = document.getElementById('projectRows');
    const rows = table.getElementsByTagName('tr');

    for (let i = 0; i < rows.length; i++) {

        const rowText = rows[i].textContent.toLowerCase();

        if (rowText.includes(filter)) {
            rows[i].style.display = '';
        } else {
            rows[i].style.display = 'none';
        }

    }
}

// ค้นหาข้อมูลในตารางโครงการ
function filterTable() {

    const input = document.getElementById("searchInput");
    const filter = input.value.toLowerCase();

    const table = document.getElementById("projectRows");
    const rows = table.getElementsByTagName("tr");

    for (let i = 0; i < rows.length; i++) {

        const rowText = rows[i].textContent.toLowerCase();

        if (rowText.includes(filter)) {
            rows[i].style.display = "";
        } else {
            rows[i].style.display = "none";
        }

    }
}

// เลือกสัญญาแล้วแสดงรหัสโครงการ
document.getElementById('contract_no').addEventListener('change', function () {

    const selectedOption = this.options[this.selectedIndex];

    document.getElementById('project_id').value =
        selectedOption.dataset.project || '';

});

// ประเมินสถานะการส่งมอบตามงวดงาน
const contractDate = document.querySelector(
    '[name="contract_disbursement_date"]'
);

const submissionDate = document.querySelector(
    '[name="payment_submission_date"]'
);

const scheduleStatus = document.getElementById('schedule_status');
const scheduleValue = document.getElementById('is_on_schedule');

function checkSchedule() {

    const dueDate = contractDate.value;
    const actualDate = submissionDate.value;

    // ยังไม่ได้กรอกวันที่กำหนด
    if (!dueDate) {
        scheduleStatus.value = 'กรุณาระบุวันที่กำหนดส่งมอบ';
        scheduleValue.value = '';
        return;
    }

    // มีวันที่ส่งเอกสารจริง
    if (actualDate) {

        if (actualDate <= dueDate) {

            scheduleStatus.value = 'เป็นไปตามงวดงาน';
            scheduleValue.value = 'ON_TRACK';

        } else {

            scheduleStatus.value = 'ไม่เป็นไปตามงวดงาน (ล่าช้า)';
            scheduleValue.value = 'DELAYED';

        }

    } else {

        // ยังไม่ได้ส่งเอกสาร
        const today = new Date();
        const due = new Date(dueDate + 'T00:00:00');

        today.setHours(0, 0, 0, 0);

        if (today > due) {

            scheduleStatus.value = 'ไม่เป็นไปตามงวดงาน (เกินกำหนด)';
            scheduleValue.value = 'DELAYED';

        } else {

            scheduleStatus.value = 'อยู่ระหว่างดำเนินการ';
            scheduleValue.value = '';

        }
    }
}

contractDate.addEventListener('change', checkSchedule);
submissionDate.addEventListener('change', checkSchedule);

// เลือกสัญญาแล้วแสดงรหัสโครงการ
document.getElementById('contract_no').addEventListener('change', function () {

    const selectedOption = this.options[this.selectedIndex];

    document.getElementById('project_id').value =
        selectedOption.dataset.project || '';

});

// คำนวณสถานะงวดงาน
function calculateScheduleStatus() {

    const dueDate = document.getElementById('contract_disbursement_date').value;

    const submissionDate = document.getElementById('payment_submission_date').value;

    const statusInput = document.getElementById('schedule_status');

    const hiddenStatus = document.getElementById('is_on_schedule');

    const today = new Date();

    const todayString =
        today.getFullYear() + '-' +
        String(today.getMonth() + 1).padStart(2, '0') + '-' +
        String(today.getDate()).padStart(2, '0');


    // ยังไม่ได้ระบุวันที่กำหนดส่ง
    if (!dueDate) {

        statusInput.value = 'กรุณาระบุวันที่กำหนดและวันที่ส่งเอกสาร';

        hiddenStatus.value = 'PENDING';

        return;
    }

    // มีวันที่ส่งเอกสารจริง
    if (submissionDate) {

        if (submissionDate <= dueDate) {

            statusInput.value = 'เป็นไปตามงวดงาน';

            hiddenStatus.value = 'ON_TRACK';

        } else {

            statusInput.value = 'ไม่เป็นไปตามงวดงาน';

            hiddenStatus.value = 'DELAYED';

        }

        return;
    }

    // ยังไม่ได้ส่งเอกสารและเลยกำหนดแล้ว
    if (todayString > dueDate) {

        statusInput.value = 'เกินกำหนดส่งมอบ';

        hiddenStatus.value = 'DELAYED';

    } else {

        statusInput.value = 'อยู่ระหว่างดำเนินการ';

        hiddenStatus.value = 'PENDING';

    }

}

// เมื่อเปลี่ยนวันที่ให้คำนวณใหม่
document.getElementById('contract_disbursement_date')
    .addEventListener('change', calculateScheduleStatus);

document.getElementById('payment_submission_date')
    .addEventListener('change', calculateScheduleStatus);


// คำนวณสถานะเมื่อเปิดหน้าแก้ไข
calculateScheduleStatus();