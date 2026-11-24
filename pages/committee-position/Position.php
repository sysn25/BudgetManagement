<?php

/**
 * 01. ดึงข้อมูลตำแหน่งกรรมการ
 */

$stmt = $conn->prepare("
    SELECT
        committee_id,
        committee_name
    FROM committee_positions
    ORDER BY committee_id ASC
");

$stmt->execute();

$committees = $stmt->fetchAll(PDO::FETCH_ASSOC);


/**
 * 02. นับจำนวนตำแหน่งกรรมการ
 */

$totalCommittees = count($committees);

?>

<section class="group-page">

    <!-- ========================================
         03. Page Header
    ======================================== -->

    <div class="page-header">

        <div>
            <h2>จัดการตำแหน่งกรรมการ</h2>
            <p>จัดการข้อมูลพื้นฐานของตำแหน่งกรรมการในระบบ</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลพื้นฐาน / ตำแหน่งกรรมการ
        </div>

    </div>


    <!-- ========================================
         04. Add Committee Form
    ======================================== -->

    <div class="card group-form-card">

        <div class="section-heading">

            <div>
                <h3>เพิ่มตำแหน่งกรรมการ</h3>
                <p>กรอกรหัสและชื่อตำแหน่งกรรมการเพื่อเพิ่มข้อมูล</p>
            </div>

        </div>

        <form action="actions/committee-position/insert.php" method="POST">

            <div class="form-grid">

                <!-- รหัสตำแหน่งกรรมการ -->
                <div class="form-group">

                    <label>รหัสตำแหน่งกรรมการ</label>

                    <input
                        type="text"
                        name="committee_id"
                        maxlength="50"
                        placeholder="เช่น COM001"
                        required>

                </div>

                <!-- ชื่อตำแหน่งกรรมการ -->
                <div class="form-group">

                    <label>ชื่อตำแหน่งกรรมการ</label>

                    <input
                        type="text"
                        name="committee_name"
                        maxlength="100"
                        placeholder="เช่น ประธานกรรมการ"
                        required>

                </div>

            </div>

            <!-- ปุ่มดำเนินการ -->
            <div class="form-actions">

                <button type="reset" class="btn-reset">
                    ล้างข้อมูล
                </button>

                <button
                    type="submit"
                    name="save_committee"
                    class="btn-save">
                    + เพิ่มตำแหน่งกรรมการ
                </button>

            </div>

        </form>

    </div>


    <!-- ========================================
         05. Committee Table
    ======================================== -->

    <div class="card group-table-card">

        <div class="section-heading">

            <div>
                <h3>รายการตำแหน่งกรรมการ</h3>
                <p>ข้อมูลตำแหน่งกรรมการที่บันทึกไว้ในระบบ</p>
            </div>

            <span class="group-count">
                <?= $totalCommittees ?> รายการ
            </span>

        </div>

        <div class="table-responsive">

            <table class="group-table">

                <thead>
                    <tr>
                        <th width="70">ลำดับ</th>
                        <th>รหัสตำแหน่งกรรมการ</th>
                        <th>ชื่อตำแหน่งกรรมการ</th>
                        <th width="150">จัดการ</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($committees): ?>

                        <?php foreach ($committees as $index => $committee): ?>

                            <tr>

                                <!-- ลำดับ -->
                                <td>
                                    <?= $index + 1 ?>
                                </td>

                                <!-- รหัสตำแหน่งกรรมการ -->
                                <td>

                                    <span class="group-id">
                                        <?= htmlspecialchars($committee['committee_id']) ?>
                                    </span>

                                </td>

                                <!-- ชื่อตำแหน่งกรรมการ -->
                                <td>
                                    <?= htmlspecialchars($committee['committee_name']) ?>
                                </td>

                                <!-- ปุ่มจัดการ -->
                                <td>

                                    <a
                                        href="index.php?page=editposition&id=<?= urlencode($committee['committee_id']) ?>"
                                        class="btn-edit">
                                        แก้ไข
                                    </a>

                                    <form
                                        action="actions/committee-position/delete.php"
                                        method="POST"
                                        onsubmit="return confirmDelete(event)">

                                        <input
                                            type="hidden"
                                            name="committee_id"
                                            value="<?= htmlspecialchars($committee['committee_id']) ?>">

                                        <button type="submit" class="btn-delete">
                                            ลบ
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <!-- กรณีไม่มีข้อมูล -->
                        <tr>
                            <td colspan="4" class="empty-data">
                                ยังไม่มีข้อมูลตำแหน่งกรรมการ
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</section>