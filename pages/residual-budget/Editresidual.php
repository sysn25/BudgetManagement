
<?php

$residual_id = $_GET['id'] ?? '';


// ดึงข้อมูลเงินเหลือจ่าย
$stmt = $conn->prepare("
    SELECT *
    FROM residual_budgets
    WHERE residual_id = :residual_id
");

$stmt->execute([
    ':residual_id' => $residual_id
]);

$residual = $stmt->fetch(PDO::FETCH_ASSOC);


// ตรวจสอบว่าพบข้อมูลหรือไม่
if (!$residual) {
    echo "<div class='alert-error'>ไม่พบข้อมูลเงินเหลือจ่าย</div>";
    return;
}


// ดึงข้อมูลโครงการ
$stmt = $conn->prepare("
    SELECT project_id, project_name
    FROM projects
    ORDER BY project_id ASC
");

$stmt->execute();
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<section class="group-page">

    <div class="page-header">
        <div>
            <h2>แก้ไขข้อมูลเงินเหลือจ่าย คืนคลัง</h2>
            <p>แก้ไขรายละเอียดเงินเหลือจ่ายและงบประมาณ</p>
        </div>

        <div class="page-breadcrumb">
            การบริหารงบประมาณ / เงินเหลือจ่าย คืนคลัง / แก้ไข
        </div>
    </div>

    <div class="card group-form-card">

        <div class="section-heading">
            <div>
                <h3>ข้อมูลเงินเหลือจ่าย</h3>
                <p>แก้ไขข้อมูลเงินเหลือจ่ายที่ต้องการ</p>
            </div>
        </div>

        <form action="actions/residual-budget/update.php" method="POST">

            <input
                type="hidden"
                name="residual_id"
                value="<?= htmlspecialchars($residual['residual_id']) ?>">

            <div class="form-grid">

                <div class="form-group">
                    <label>ปีงบประมาณที่เกิดเงินเหลือจ่าย</label>
                    <input
                        type="number"
                        name="surplus_fiscal_year"
                        value="<?= htmlspecialchars($residual['surplus_fiscal_year']) ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>โครงการต้นทาง</label>
                    <select name="project_id" required>

                        <option value="">-- เลือกโครงการ --</option>

                        <?php foreach ($projects as $project): ?>
                            <option
                                value="<?= htmlspecialchars($project['project_id']) ?>"
                                <?= $residual['project_id'] === $project['project_id'] ? 'selected' : '' ?>>

                                <?= htmlspecialchars($project['project_name']) ?>

                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label>รายการ / โครงการใหม่ที่ขอใช้เงินเหลือจ่าย</label>
                    <input
                        type="text"
                        name="requested_item"
                        maxlength="255"
                        value="<?= htmlspecialchars($residual['requested_item'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>งบประมาณคงเหลือ</label>
                    <input
                        type="number"
                        name="remaining_budget"
                        step="0.01"
                        min="0"
                        value="<?= htmlspecialchars($residual['remaining_budget']) ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>ผลการเบิกจ่ายจากงบคงเหลือ</label>
                    <input
                        type="number"
                        name="disbursement_from_balance"
                        step="0.01"
                        min="0"
                        value="<?= htmlspecialchars($residual['disbursement_from_balance']) ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>แหล่งงบประมาณต้นทาง</label>
                    <input
                        type="text"
                        name="budget_source"
                        maxlength="255"
                        value="<?= htmlspecialchars($residual['budget_source'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>เหตุผลความจำเป็น</label>
                    <textarea name="justification_reason"><?= htmlspecialchars($residual['justification_reason'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label>หมายเหตุ</label>
                    <textarea name="notes"><?= htmlspecialchars($residual['notes'] ?? '') ?></textarea>
                </div>

            </div>

            <div class="form-actions">

                <a href="index.php?page=residual" class="btn btn-reset">
                    ยกเลิก
                </a>

                <button
                    type="submit"
                    name="update_residualbudget"
                    class="btn-save">
                    บันทึกการแก้ไข
                </button>

            </div>

        </form>

    </div>

</section>
