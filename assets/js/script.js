function toggleDropdown(button) {
  const dropdown = button.closest('.nav-dropdown');
  dropdown.classList.toggle('open');
}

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

    