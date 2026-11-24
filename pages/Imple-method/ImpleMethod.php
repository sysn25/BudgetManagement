<?php

$stmt = $conn->prepare("
    SELECT imple_method_id, imple_method_name
    FROM imple_methods
    ORDER BY imple_method_id ASC
");
$stmt->execute();
$imple = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalimple = count($imple);
?>

<section class="group-page">

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h2>จัดการวิธีดำเนินการ</h2>
            <p>จัดการข้อมูลพื้นฐานของวิธีดำเนินการในระบบ</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลพื้นฐาน / วิธีดำเนินการ
        </div>
    </div>

    <!-- Add Group Form -->
    <div class="card group-form-card">

        <div class="section-heading">
            <div>
                <h3>เพิ่มวิธีดำเนินการ</h3>
                <p>กรอกรหัสและวิธีดำเนินการเพื่อเพิ่มข้อมูล</p>
            </div>
        </div>

        <form action="actions/imple-method/insert.php" method="POST">

            <div class="form-grid">

                <div class="form-group">
                    <label>รหัสวิธีดำเนินการ</label>
                    <input
                        type="text"
                        name="imple_method_id"
                        maxlength="50"
                        placeholder="เช่น GP001"
                        required>
                </div>

                <div class="form-group">
                    <label>ชื่อวิธีดำเนินการ</label>
                    <input
                        type="text"
                        name="imple_method_name"
                        maxlength="255"
                        placeholder="กรอกชื่อวิธีดำเนินการ"
                        required>
                </div>

            </div>

            <div class="form-actions">
                <button type="reset" class="btn-reset">
                    ล้างข้อมูล
                </button>

                <button type="submit" name="save_imple" class="btn-save">
                    + เพิ่มวิธีดำเนินการ
                </button>
            </div>

        </form>

    </div>

    <!-- Group Table -->
    <div class="card group-table-card">

        <div class="section-heading">
            <div>
                <h3>รายการวิธีดำเนินการ</h3>
                <p>ข้อมูลวิธีดำเนินการที่บันทึกไว้ในระบบ</p>
            </div>

            <span class="group-count">
                <?= $totalimple ?> รายการ
            </span>
        </div>

        <div class="table-responsive">
            <table class="group-table">

                <thead>
                    <tr>
                        <th width="70">ลำดับ</th>
                        <th>รหัสวิธีดำเนินการ</th>
                        <th>ชื่อวิธีดำเนินการ</th>
                        <th width="150">จัดการ</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($imple): ?>

                        <?php foreach ($imple as $index => $imple): ?>

                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td>
                                    <span class="group-id">
                                        <?= htmlspecialchars($imple['imple_method_id']) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= htmlspecialchars($imple['imple_method_name']) ?>
                                </td>

                                <td>

                                    <a
                                        href="index.php?page=editimple&id=<?= urlencode($imple['imple_method_id']) ?>"
                                        class="btn-edit">
                                        แก้ไข
                                    </a>
                                    <form
                                        action="actions/imple-method/delete.php"
                                        method="POST"
                                        onsubmit="return confirmDelete(event)">
                                        <input
                                            type="hidden"
                                            name="imple_method_id"
                                            value="<?= htmlspecialchars($imple['imple_method_id']) ?>">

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
                                ยังไม่มีข้อมูลวิธีดำเนินการ
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>
        </div>

    </div>

</section>