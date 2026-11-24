<?php

$resp_group_id = $_GET['id'] ?? '';

$stmt = $conn->prepare("
    SELECT resp_group_id, resp_group_name
    FROM resp_groups
    WHERE resp_group_id = :resp_group_id
");

$stmt->execute([
    ':resp_group_id' => $resp_group_id
]);

$respGroup = $stmt->fetch(PDO::FETCH_ASSOC);

// ตรวจสอบว่าพบข้อมูลหรือไม่
if (!$respGroup) {
    echo "<div class='alert-error'>ไม่พบข้อมูล</div>";
    return;
}
?>

<section class="group-page">

    <div class="page-header">
        <div>
            <h2>แก้ไขกลุ่มผู้รับผิดชอบโครงการ</h2>
            <p>แก้ไขข้อมูลพื้นฐานของกลุ่มผู้รับผิดชอบโครงการ</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลพื้นฐาน / กลุ่มผู้รับผิดชอบโครงการ / แก้ไข
        </div>
    </div>

    <div class="card group-form-card">

        <div class="section-heading">
            <div>
                <h3>ข้อมูลกลุ่มผู้รับผิดชอบโครงการ</h3>
                <p>แก้ไขชื่อกลุ่มผู้รับผิดชอบโครงการที่ต้องการ</p>
            </div>
        </div>

        <form action="actions/resp-group/update.php" method="POST">

            <div class="form-grid">

                <div class="form-group">
                    <label>รหัสกลุ่มผู้รับผิดชอบโครงการ</label>
                    <input
                        type="text"
                        value="<?= htmlspecialchars($respGroup['resp_group_id']) ?>"
                        readonly>

                    <input
                        type="hidden"
                        name="resp_group_id"
                        value="<?= htmlspecialchars($respGroup['resp_group_id']) ?>">
                </div>

                <div class="form-group">
                    <label>ชื่อกลุ่มผู้รับผิดชอบโครงการ</label>
                    <input
                        type="text"
                        name="resp_group_name"
                        maxlength="255"
                        value="<?= htmlspecialchars($respGroup['resp_group_name']) ?>"
                        required>
                </div>

            </div>

            <div class="form-actions">

                <a href="index.php?page=respgroup" class="btn btn-reset">
                    ยกเลิก
                </a>

                <button
                    type="submit"
                    name="update_resp_group"
                    class="btn-save">
                    บันทึกการแก้ไข
                </button>

            </div>

        </form>

    </div>

</section>