<?php

// ดึงข้อมูลการส่งคืนเงินคลังทั้งหมด
$stmt = $conn->prepare("
    SELECT
        rb.return_id,
        rb.returned_fiscal_year,
        rb.project_id,
        p.project_name,
        rb.plan_project_item,
        rb.work_plan,
        rb.budget_type,
        rb.remaining_amount,
        rb.surplus_usage_item,
        rb.spent_amount_thb,
        rb.balance_thb
    FROM returned_budgets rb
    LEFT JOIN projects p
        ON rb.project_id = p.project_id
    ORDER BY rb.return_id DESC
");

$stmt->execute();
$returnedBudgets = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalReturnedBudgets = count($returnedBudgets);
?>

<section class="group-page">

    <div class="page-header">
        <div>
            <h2>จัดการข้อมูลการส่งคืนเงินคลัง</h2>
            <p>จัดการข้อมูลวงเงินคงเหลือและการส่งคืนเงินคลัง</p>
        </div>

        <div class="page-breadcrumb">
            การบริหารงบประมาณ / ส่งคืนเงินคลัง
        </div>
    </div>

    <div class="card group-table-card">

        <div class="section-heading">
            <div>
                <h3>รายการส่งคืนเงินคลัง</h3>
                <p>ข้อมูลการส่งคืนเงินคลังทั้งหมดที่บันทึกไว้ในระบบ</p>
            </div>

            <div class="form-actions">

                <span class="group-count">
                    <?= $totalReturnedBudgets ?> รายการ
                </span>

                <a href="index.php?page=insertreturned" class="btn-save">
                    + เพิ่มข้อมูลส่งคืนเงินคลัง
                </a>

            </div>
        </div>

        <div class="table-responsive">
            <table class="group-table">

                <thead>
                    <tr>
                        <th>ลำดับ</th>
                        <th>ปีงบประมาณที่ส่งคืนคลัง</th>
                        <th>รหัสโครงการ</th>
                        <th>ชื่อโครงการ</th>
                        <th>แผนงาน/โครงการ/รายการ</th>
                        <th>รหัสแผนงาน</th>
                        <th>ประเภทงบประมาณ</th>
                        <th>วงเงินคงเหลือส่งคืนคลัง</th>
                        <th>รายการนำเงินเหลือจ่ายไปใช้ก่อนคืน</th>
                        <th>วงเงินใช้จ่ายไปแล้ว (บาท)</th>
                        <th>ยอดคงเหลือสุทธิส่งคืนคลัง (บาท)</th>
                        <th>จัดการ</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($returnedBudgets): ?>

                        <?php foreach ($returnedBudgets as $index => $returned): ?>

                            <tr>

                                <td>
                                    <?= $index + 1 ?>
                                </td>

                                <td>
                                    <span class="group-id">
                                        <?= htmlspecialchars($returned['returned_fiscal_year']) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= htmlspecialchars($returned['project_id']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($returned['project_name'] ?? '-') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($returned['plan_project_item'] ?? '-') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($returned['work_plan'] ?? '-') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($returned['budget_type'] ?? '-') ?>
                                </td>

                                <td>
                                    <?= number_format((float)$returned['remaining_amount'], 2) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($returned['surplus_usage_item'] ?? '-') ?>
                                </td>

                                <td>
                                    <?= number_format((float)$returned['spent_amount_thb'], 2) ?>
                                </td>

                                <td>
                                    <?= number_format((float)$returned['balance_thb'], 2) ?>
                                </td>

                                <td>

                                    <a
                                        href="index.php?page=editreturned&id=<?= urlencode($returned['return_id']) ?>"
                                        class="btn-edit">
                                        แก้ไข
                                    </a>

                                    <form
                                        action="actions/returned-budget/delete.php"
                                        method="POST"
                                        onsubmit="return confirmDelete(event)">

                                        <input
                                            type="hidden"
                                            name="return_id"
                                            value="<?= htmlspecialchars($returned['return_id']) ?>">

                                        <button type="submit" class="btn-delete">
                                            ลบ
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="12" class="empty-data">
                                ยังไม่มีข้อมูลการส่งคืนเงินคลัง
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>
        </div>

    </div>

</section>
