<?php

// ========================================
// 01. ดึงข้อมูลกลุ่มโครงการ
// ========================================

$stmt = $conn->prepare("
    SELECT
        project_group_id,
        project_group_name
    FROM group_project
    ORDER BY project_group_id ASC
");

$stmt->execute();

$groups = $stmt->fetchAll(PDO::FETCH_ASSOC);


// ========================================
// 02. นับจำนวนกลุ่มโครงการ
// ========================================

$totalGroups = count($groups);

?>

<!-- ========================================
     03. ส่วนแสดงผลหน้าจัดการกลุ่มโครงการ
======================================== -->

<section class="group-page">

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h2>จัดการกลุ่มโครงการ</h2>
            <p>จัดการข้อมูลพื้นฐานของกลุ่มโครงการในระบบ</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลพื้นฐาน / กลุ่มโครงการ
        </div>
    </div>


    <!-- ========================================
         04. สรุปจำนวนกลุ่มโครงการ
    ======================================== -->

    <div class="card group-summary">

        <div>
            <div class="summary-label">
                กลุ่มโครงการทั้งหมด
            </div>

            <div class="summary-value">
                <?= $totalGroups ?>
                <small>กลุ่ม</small>

                <!-- <span class="summary-icon">▤</span> -->
            </div>

            <div class="summary-foot">
                จำนวนข้อมูลกลุ่มโครงการในระบบ
            </div>
        </div>

    </div>


    <!-- ========================================
         05. ฟอร์มเพิ่มกลุ่มโครงการ
    ======================================== -->

    <div class="card group-form-card">

        <div class="section-heading">
            <div>
                <h3>เพิ่มกลุ่มโครงการ</h3>
                <p>กรอกรหัสและชื่อกลุ่มโครงการเพื่อเพิ่มข้อมูล</p>
            </div>
        </div>

        <form action="actions/project-group/insert.php" method="POST">

            <div class="form-grid">

                <!-- รหัสกลุ่มโครงการ -->
                <div class="form-group">
                    <label>รหัสกลุ่มโครงการ</label>

                    <input
                        type="text"
                        name="project_group_id"
                        maxlength="50"
                        placeholder="เช่น GP001"
                        required>
                </div>

                <!-- ชื่อกลุ่มโครงการ -->
                <div class="form-group">
                    <label>ชื่อกลุ่มโครงการ</label>

                    <input
                        type="text"
                        name="project_group_name"
                        maxlength="255"
                        placeholder="กรอกชื่อกลุ่มโครงการ"
                        required>
                </div>

            </div>


            <!-- Form Actions -->
            <div class="form-actions">

                <button type="reset" class="btn-reset">
                    ล้างข้อมูล
                </button>

                <button type="submit" name="save_group" class="btn-save">
                    + เพิ่มกลุ่มโครงการ
                </button>

            </div>

        </form>

    </div>


    <!-- ========================================
         06. ตารางรายการกลุ่มโครงการ
    ======================================== -->

    <div class="card group-table-card">

        <div class="section-heading">
            <div>
                <h3>รายการกลุ่มโครงการ</h3>
                <p>ข้อมูลกลุ่มโครงการที่บันทึกไว้ในระบบ</p>
            </div>

            <span class="group-count">
                <?= $totalGroups ?> รายการ
            </span>
        </div>

        <div class="table-responsive">

            <table class="group-table">

                <!-- Table Header -->
                <thead>
                    <tr>
                        <th width="70">ลำดับ</th>
                        <th>รหัสกลุ่มโครงการ</th>
                        <th>ชื่อกลุ่มโครงการ</th>
                        <th width="150">จัดการ</th>
                    </tr>
                </thead>

                <!-- Table Body -->
                <tbody>

                    <?php if ($groups): ?>

                        <?php foreach ($groups as $index => $group): ?>

                            <tr>

                                <!-- ลำดับ -->
                                <td>
                                    <?= $index + 1 ?>
                                </td>

                                <!-- รหัสกลุ่มโครงการ -->
                                <td>
                                    <span class="group-id">
                                        <?= htmlspecialchars($group['project_group_id']) ?>
                                    </span>
                                </td>

                                <!-- ชื่อกลุ่มโครงการ -->
                                <td>
                                    <?= htmlspecialchars($group['project_group_name']) ?>
                                </td>

                                <!-- จัดการข้อมูล -->
                                <td>

                                    <a
                                        href="index.php?page=editprojectgroup&id=<?= urlencode($group['project_group_id']) ?>"
                                        class="btn-edit">
                                        แก้ไข
                                    </a>

                                    <form
                                        action="actions/project-group/delete.php"
                                        method="POST"
                                        onsubmit="return confirmDelete(event)">

                                        <input
                                            type="hidden"
                                            name="project_group_id"
                                            value="<?= htmlspecialchars($group['project_group_id']) ?>">

                                        <button type="submit" class="btn-delete">
                                            ลบ
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <!-- Empty Data -->
                        <tr>
                            <td colspan="4" class="empty-data">
                                ยังไม่มีข้อมูลกลุ่มโครงการ
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</section>