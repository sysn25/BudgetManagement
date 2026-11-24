<?php

$stmt = $conn->prepare("
    SELECT budget_type, budget_name
    FROM budget_types
    ORDER BY budget_type ASC
");
$stmt->execute();
$budget = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalbudget = count($budget);
?>

<section class="group-page">

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h2>จัดการประเภทงบประมาณ</h2>
            <p>จัดการข้อมูลพื้นฐานของประเภทงบประมาณในระบบ</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลพื้นฐาน / ประเภทงบประมาณ
        </div>
    </div>

    <!-- Add Group Form -->
    <div class="card group-form-card">

        <div class="section-heading">
            <div>
                <h3>เพิ่มประเภทงบประมาณ</h3>
                <p>กรอกรหัสและประเภทงบประมาณเพื่อเพิ่มข้อมูล</p>
            </div>
        </div>

        <form action="actions/budget-type/insert.php" method="POST">

            <div class="form-grid">

                <div class="form-group">
                    <label>รหัสประเภทงบประมาณ</label>
                    <input
                        type="text"
                        name="budget_type"
                        maxlength="50"
                        placeholder="เช่น GP001"
                        required>
                </div>

                <div class="form-group">
                    <label>ชื่อประเภทงบประมาณ</label>
                    <input
                        type="text"
                        name="budget_name"
                        maxlength="255"
                        placeholder="กรอกชื่อประเภทงบประมาณ"
                        required>
                </div>

            </div>

            <div class="form-actions">
                <button type="reset" class="btn-reset">
                    ล้างข้อมูล
                </button>

                <button type="submit" name="save_budgettype" class="btn-save">
                    + เพิ่มประเภทงบประมาณ
                </button>
            </div>

        </form>

    </div>

    <!-- Group Table -->
    <div class="card group-table-card">

        <div class="section-heading">
            <div>
                <h3>รายการประเภทงบประมาณ</h3>
                <p>ข้อมูลประเภทงบประมาณที่บันทึกไว้ในระบบ</p>
            </div>

            <span class="group-count">
                <?= $totalbudget ?> รายการ
            </span>
        </div>

        <div class="table-responsive">
            <table class="group-table">

                <thead>
                    <tr>
                        <th width="70">ลำดับ</th>
                        <th>รหัสประเภทงบประมาณ</th>
                        <th>ชื่อประเภทงบประมาณ</th>
                        <th width="150">จัดการ</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($budget): ?>

                        <?php foreach ($budget as $index => $budget): ?>

                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td>
                                    <span class="group-id">
                                        <?= htmlspecialchars($budget['budget_type']) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= htmlspecialchars($budget['budget_name']) ?>
                                </td>

                                <td>

                                    <a
                                        href="index.php?page=editbudgettype&id=<?= urlencode($budget['budget_type']) ?>"
                                        class="btn-edit">
                                        แก้ไข
                                    </a>
                                    <form
                                        action="actions/budget-type/delete.php"
                                        method="POST"
                                        onsubmit="return confirmDelete(event)">
                                        <input
                                            type="hidden"
                                            name="budget_type"
                                            value="<?= htmlspecialchars($budget['budget_type']) ?>">

                                        <button type="submit" class="btn-delete">
                                            ลบ
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="4" class="empty-data">
                                ยังไม่มีข้อมูลประเภทงบประมาณ
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>
        </div>

    </div>

</section>