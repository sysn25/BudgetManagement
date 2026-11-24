function filterTable() {
  const q = document.getElementById('searchInput').value.toLowerCase();
  document.querySelectorAll('#projectRows tr').forEach(r => r.style.display = r.innerText.toLowerCase().includes(q) ? '' : 'none')
}

function drawChart() {
  const c = document.getElementById('budgetChart');
  if (!c) return;
  const rect = c.getBoundingClientRect(),
    dpr = window.devicePixelRatio || 1;
  c.width = rect.width * dpr;
  c.height = rect.height * dpr;
  const x = c.getContext('2d');
  x.scale(dpr, dpr);
  const w = rect.width,
    h = rect.height;
  const left = 38,
    right = 12,
    top = 12,
    bottom = 30,
    plotH = h - top - bottom,
    plotW = w - left - right;
  const labels = ['ไตรมาส 1', 'ไตรมาส 2', 'ไตรมาส 3', 'ไตรมาส 4'],
    plan = [15, 19, 22, 20.2],
    actual = [8, 10.5, 8.2, 5.14],
    max = 25;
  x.font = "11px IBM Plex Sans Thai";
  x.textAlign = 'right';
  x.textBaseline = 'middle';
  for (let v = 0; v <= 25; v += 5) {
    const y = top + plotH - (v / max) * plotH;
    x.strokeStyle = '#e9eef3';
    x.lineWidth = 1;
    x.beginPath();
    x.moveTo(left, y);
    x.lineTo(w - right, y);
    x.stroke();
    x.fillStyle = '#8292a3';
    x.fillText(v, left - 9, y)
  }
  const group = plotW / 4,
    bw = Math.min(25, group * .25);
  labels.forEach((lab, i) => {
    const cx = left + group * i + group / 2;
    const hp = plan[i] / max * plotH,
      ha = actual[i] / max * plotH;
    x.fillStyle = '#1f5f99';
    x.fillRect(cx - bw - 3, top + plotH - hp, bw, hp);
    x.fillStyle = '#d6b46b';
    x.fillRect(cx + 3, top + plotH - ha, bw, ha);
    x.fillStyle = '#718096';
    x.textAlign = 'center';
    x.textBaseline = 'top';
    x.fillText(lab, cx, h - 22)
  })
}
window.addEventListener('load', drawChart);
window.addEventListener('resize', drawChart);
document.getElementById('yearFilter').addEventListener('change', e => {
  const yr = e.target.value;
  document.querySelector('.page-head p').textContent = 'ติดตามสถานะโครงการ การจัดสรรงบประมาณ และผลการเบิกจ่ายในภาพรวม · ปีงบประมาณ ' + yr + ' (ข้อมูลตัวอย่าง)'
});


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