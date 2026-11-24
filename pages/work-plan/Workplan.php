<?php

$stmt = $conn->prepare("
    SELECT plan_id, plan_name
    FROM work_plans
    ORDER BY plan_id ASC
");
$stmt->execute();
$work = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalWork = count($work);
?>

<section class="group-page">

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h2>จัดการแผนงาน</h2>
            <p>จัดการข้อมูลพื้นฐานของแผนงานในระบบ</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลพื้นฐาน / แผนงาน
        </div>
    </div>

    <!-- Add Group Form -->
    <div class="card group-form-card">

        <div class="section-heading">
            <div>
                <h3>เพิ่มแผนงาน</h3>
                <p>กรอกรหัสและแผนงานเพื่อเพิ่มข้อมูล</p>
            </div>
        </div>

        <form action="actions/work-plan/insert.php" method="POST">

            <div class="form-grid">

                <div class="form-group">
                    <label>รหัสแผนงาน</label>
                    <input
                        type="text"
                        name="plan_id"
                        maxlength="50"
                        placeholder="เช่น GP001"
                        required>
                </div>

                <div class="form-group">
                    <label>ชื่อแผนงาน</label>
                    <input
                        type="text"
                        name="plan_name"
                        maxlength="255"
                        placeholder="กรอกชื่อแผนงาน"
                        required>
                </div>

            </div>

            <div class="form-actions">
                <button type="reset" class="btn-reset">
                    ล้างข้อมูล
                </button>

                <button type="submit" name="save_plan" class="btn-save">
                    + เพิ่มแผนงาน
                </button>
            </div>

        </form>

    </div>

    <!-- Group Table -->
    <div class="card group-table-card">

        <div class="section-heading">
            <div>
                <h3>รายการแผนงาน</h3>
                <p>ข้อมูลแผนงานที่บันทึกไว้ในระบบ</p>
            </div>

            <span class="group-count">
                <?= $totalWork ?> รายการ
            </span>
        </div>

        <div class="table-responsive">
            <table class="group-table">

                <thead>
                    <tr>
                        <th width="70">ลำดับ</th>
                        <th>รหัสแผนงาน</th>
                        <th>ชื่อแผนงาน</th>
                        <th width="150">จัดการ</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($work): ?>

                        <?php foreach ($work as $index => $work): ?>

                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td>
                                    <span class="group-id">
                                        <?= htmlspecialchars($work['plan_id']) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= htmlspecialchars($work['plan_name']) ?>
                                </td>

                                <td>

                                    <a
                                        href="index.php?page=editworkplan&id=<?= urlencode($work['plan_id']) ?>"
                                        class="btn-edit">
                                        แก้ไข
                                    </a>
                                    <form
                                        action="actions/work-plan/delete.php"
                                        method="POST"
                                        onsubmit="return confirmDelete(event)">
                                        <input
                                            type="hidden"
                                            name="plan_id"
                                            value="<?= htmlspecialchars($work['plan_id']) ?>">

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
                                ยังไม่มีข้อมูลแผนงาน
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>
        </div>

    </div>

</section>