<?php

$status_id = $_GET['id'] ?? '';

$stmt = $conn->prepare("
    SELECT status_id, project_status, status_outcome
    FROM status_projects
    WHERE status_id = :status_id
");

$stmt->execute([
    ':status_id' => $status_id
]);

$status = $stmt->fetch(PDO::FETCH_ASSOC);

// ตรวจสอบว่าพบข้อมูลหรือไม่
if (!$status) {
    echo "<div class='alert-error'>ไม่พบข้อมูล</div>";
    return;
}
?>

<section class="group-page">

    <div class="page-header">
        <div>
            <h2>แก้ไขสถานะโครงการ</h2>
            <p>แก้ไขข้อมูลพื้นฐานของสถานะโครงการ</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลพื้นฐาน / สถานะโครงการ / แก้ไข
        </div>
    </div>

    <div class="card group-form-card">

        <div class="section-heading">
            <div>
                <h3>ข้อมูลสถานะโครงการ</h3>
                <p>แก้ไขรายละเอียดสถานะโครงการที่ต้องการ</p>
            </div>
        </div>

        <form action="actions/status-project/update.php" method="POST">

            <div class="form-grid">

                <div class="form-group">
                    <label>รหัสสถานะโครงการ</label>
                    <input
                        type="text"
                        value="<?= htmlspecialchars($status['status_id']) ?>"
                        readonly>

                    <input
                        type="hidden"
                        name="status_id"
                        value="<?= htmlspecialchars($status['status_id']) ?>">
                </div>

                <div class="form-group">
                    <label>ชื่อสถานะโครงการ</label>
                    <input
                        type="text"
                        name="project_status"
                        maxlength="100"
                        value="<?= htmlspecialchars($status['project_status']) ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>ผลตามสถานะโครงการ</label>
                    <input
                        type="text"
                        name="status_outcome"
                        maxlength="255"
                        value="<?= htmlspecialchars($status['status_outcome'] ?? '') ?>">
                </div>

            </div>

            <div class="form-actions">

                <a href="index.php?page=statusproject" class="btn btn-reset">
                    ยกเลิก
                </a>

                <button
                    type="submit"
                    name="update_status"
                    class="btn-save">
                    บันทึกการแก้ไข
                </button>

            </div>

        </form>

    </div>

</section>
