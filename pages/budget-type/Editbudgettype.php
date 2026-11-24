<?php

$budget_type = $_GET['id'] ?? '';

$stmt = $conn->prepare("
    SELECT budget_type, budget_name
    FROM budget_types
    WHERE budget_type = :budget_type
");

$stmt->execute([
    ':budget_type' => $budget_type
]);

$budget = $stmt->fetch(PDO::FETCH_ASSOC);

// ตรวจสอบว่าพบข้อมูลหรือไม่
if (!$budget) {
    echo "<div class='alert-error'>ไม่พบข้อมูล</div>";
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

        <form action="actions/budget-type/update.php" method="POST">

            <div class="form-grid">

                <div class="form-group">
                    <label>รหัสกลุ่มโครงการ</label>
                    <input
                        type="text"
                        value="<?= htmlspecialchars($budget['budget_type']) ?>"
                        readonly>

                    <input
                        type="hidden"
                        name="budget_type"
                        value="<?= htmlspecialchars($budget['budget_type']) ?>">
                </div>

                <div class="form-group">
                    <label>ชื่อกลุ่มโครงการ</label>
                    <input
                        type="text"
                        name="budget_name"
                        maxlength="255"
                        value="<?= htmlspecialchars($budget['budget_name']) ?>"
                        required>
                </div>

            </div>

            <div class="form-actions">

                <a href="index.php?page=budgettype" class="btn btn-reset">
                    ยกเลิก
                </a>

                <button
                    type="submit"
                    name="update_budgettype"
                    class="btn-save">
                    บันทึกการแก้ไข
                </button>

            </div>

        </form>

    </div>

</section>