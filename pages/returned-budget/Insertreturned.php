
<?php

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
            <h2>เพิ่มข้อมูลส่งคืนเงินคลัง</h2>
            <p>เพิ่มข้อมูลวงเงินคงเหลือและการส่งคืนเงินคลัง</p>
        </div>

        <div class="page-breadcrumb">
            การบริหารงบประมาณ / ส่งคืนเงินคลัง / เพิ่ม
        </div>
    </div>

    <div class="card group-form-card">
        <div class="section-heading">
            <div>
                <h3>ข้อมูลส่งคืนเงินคลัง</h3>
                <p>กรอกรายละเอียดโครงการและวงเงินที่ส่งคืนคลัง</p>
            </div>
        </div>

        <form action="actions/returned-budget/insert.php" method="POST">

            <div class="form-grid">

                <div class="form-group">
                    <label>ปีงบประมาณที่ส่งคืนคลัง</label>
                    <input
                        type="number"
                        name="returned_fiscal_year"
                        placeholder="เช่น 2569"
                        required>
                </div>

                <div class="form-group">
                    <label>โครงการ</label>
                    <select name="project_id" required>
                        <option value="">-- เลือกโครงการ --</option>

                        <?php foreach ($projects as $project): ?>
                            <option value="<?= htmlspecialchars($project['project_id']) ?>">
                                <?= htmlspecialchars($project['project_name']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label>แผนงาน / โครงการ / รายการ</label>
                    <input
                        type="text"
                        name="plan_project_item"
                        maxlength="255"
                        placeholder="กรอกแผนงานหรือรายการ">
                </div>

                <div class="form-group">
                    <label>รหัสแผนงาน</label>
                    <input
                        type="text"
                        name="work_plan"
                        maxlength="50"
                        placeholder="กรอกรหัสแผนงาน">
                </div>

                <div class="form-group">
                    <label>ประเภทงบประมาณ</label>
                    <input
                        type="text"
                        name="budget_type"
                        maxlength="50"
                        placeholder="กรอกประเภทงบประมาณ">
                </div>

                <div class="form-group">
                    <label>วงเงินคงเหลือส่งคืนคลัง (บาท)</label>
                    <input
                        type="number"
                        name="remaining_amount"
                        step="0.01"
                        min="0"
                        value="0.00"
                        placeholder="กรอกวงเงินคงเหลือ"
                        required>
                </div>

                <div class="form-group">
                    <label>รายการนำเงินเหลือจ่ายไปใช้ก่อนคืน (ถ้ามี)</label>
                    <textarea
                        name="surplus_usage_item"
                        placeholder="กรอกรายการนำเงินเหลือจ่ายไปใช้ก่อนคืน"></textarea>
                </div>

                <div class="form-group">
                    <label>วงเงินใช้จ่ายไปแล้ว (บาท)</label>
                    <input
                        type="number"
                        name="spent_amount_thb"
                        step="0.01"
                        min="0"
                        value="0.00"
                        placeholder="กรอกวงเงินใช้จ่ายไปแล้ว"
                        required>
                </div>

                <div class="form-group">
                    <label>ยอดคงเหลือสุทธิส่งคืนคลัง (บาท)</label>
                    <input
                        type="number"
                        name="balance_thb"
                        step="0.01"
                        min="0"
                        value="0.00"
                        placeholder="กรอกยอดคงเหลือสุทธิ"
                        required>
                </div>

            </div>

            <div class="form-actions">

                <a href="index.php?page=returned" class="btn btn-reset">
                    ยกเลิก
                </a>

                <button type="reset" class="btn-reset">
                    ล้างข้อมูล
                </button>

                <button
                    type="submit"
                    name="save_returned"
                    class="btn-save">
                    + เพิ่มข้อมูลส่งคืนเงินคลัง
                </button>

            </div>

        </form>

    </div>
</section>
