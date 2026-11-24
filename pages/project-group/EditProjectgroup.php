<?php

$group_id = $_GET['id'] ?? '';

$stmt = $conn->prepare("
    SELECT project_group_id, project_group_name
    FROM group_project
    WHERE project_group_id = :group_id
");

$stmt->execute([
    ':group_id' => $group_id
]);

$group = $stmt->fetch(PDO::FETCH_ASSOC);

// ตรวจสอบว่าพบข้อมูลหรือไม่
if (!$group) {
    echo "<div class='alert-error'>ไม่พบข้อมูลกลุ่มโครงการ</div>";
    return;
}
?>

<section class="group-page">

    <div class="page-header">
        <div>
            <h2>แก้ไขกลุ่มโครงการ</h2>
            <p>แก้ไขข้อมูลพื้นฐานของกลุ่มโครงการ</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลพื้นฐาน / กลุ่มโครงการ / แก้ไข
        </div>
    </div>

    <div class="card group-form-card">

        <div class="section-heading">
            <div>
                <h3>ข้อมูลกลุ่มโครงการ</h3>
                <p>แก้ไขชื่อกลุ่มโครงการที่ต้องการ</p>
            </div>
        </div>

        <form action="actions/project-group/update.php" method="POST">

            <div class="form-grid">

                <div class="form-group">
                    <label>รหัสกลุ่มโครงการ</label>
                    <input
                        type="text"
                        value="<?= htmlspecialchars($group['project_group_id']) ?>"
                        readonly>

                    <input
                        type="hidden"
                        name="project_group_id"
                        value="<?= htmlspecialchars($group['project_group_id']) ?>">
                </div>

                <div class="form-group">
                    <label>ชื่อกลุ่มโครงการ</label>
                    <input
                        type="text"
                        name="project_group_name"
                        maxlength="255"
                        value="<?= htmlspecialchars($group['project_group_name']) ?>"
                        required>
                </div>

            </div>

            <div class="form-actions">

                <a href="index.php?page=projectgroups" class="btn btn-reset">
                    ยกเลิก
                </a>

                <button
                    type="submit"
                    name="update_group"
                    class="btn-save">
                    บันทึกการแก้ไข
                </button>

            </div>

        </form>

    </div>

</section>
