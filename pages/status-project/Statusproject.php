<?php

// ========================================
// 01. ดึงข้อมูลสถานะโครงการ
// ========================================

$stmt = $conn->prepare("
    SELECT
        status_id,
        project_status,
        status_outcome
    FROM status_projects
    ORDER BY status_id ASC
");

$stmt->execute();

$status = $stmt->fetchAll(PDO::FETCH_ASSOC);


// ========================================
// 02. นับจำนวนสถานะโครงการ
// ========================================

$totalstatus = count($status);

?>

<!-- ========================================
     03. ส่วนแสดงผลหน้าจัดการสถานะโครงการ
======================================== -->

<section class="group-page">

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h2>จัดการสถานะโครงการ</h2>
            <p>จัดการข้อมูลพื้นฐานของสถานะโครงการในระบบ</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลพื้นฐาน / สถานะโครงการ
        </div>
    </div>


    <!-- ========================================
         04. ฟอร์มเพิ่มสถานะโครงการ
    ======================================== -->

    <div class="card group-form-card">

        <div class="section-heading">
            <div>
                <h3>เพิ่มสถานะโครงการ</h3>
                <p>กรอกรหัสและสถานะโครงการเพื่อเพิ่มข้อมูล</p>
            </div>
        </div>

        <form action="actions/status-project/insert.php" method="POST">

            <div class="form-grid">

                <!-- รหัสสถานะโครงการ -->
                <div class="form-group">
                    <label>รหัสสถานะโครงการ</label>

                    <input
                        type="text"
                        name="status_id"
                        maxlength="50"
                        placeholder="เช่น GP001"
                        required>
                </div>

                <!-- ชื่อสถานะโครงการ -->
                <div class="form-group">
                    <label>ชื่อสถานะโครงการ</label>

                    <input
                        type="text"
                        name="project_status"
                        maxlength="255"
                        placeholder="กรอกชื่อสถานะโครงการ"
                        required>
                </div>

            </div>


            <!-- ผลการติดตามสถานะโครงการ -->
            <div class="form-group mt-4">
                <label>ผลการติดตามสถานะโครงการ</label>

                <input
                    type="text"
                    name="status_outcome"
                    maxlength="255"
                    placeholder="กรอกชื่อผลการติดตามสถานะโครงการ">
            </div>


            <!-- Form Actions -->
            <div class="form-actions mt-4">

                <button type="reset" class="btn-reset">
                    ล้างข้อมูล
                </button>

                <button type="submit" name="save_status" class="btn-save">
                    + เพิ่มสถานะโครงการ
                </button>

            </div>

        </form>

    </div>


    <!-- ========================================
         05. ตารางรายการสถานะโครงการ
    ======================================== -->

    <div class="card group-table-card">

        <div class="section-heading">
            <div>
                <h3>รายการสถานะโครงการ</h3>
                <p>ข้อมูลสถานะโครงการที่บันทึกไว้ในระบบ</p>
            </div>

            <span class="group-count">
                <?= $totalstatus ?> รายการ
            </span>
        </div>

        <div class="table-responsive">

            <table class="group-table">

                <!-- Table Header -->
                <thead>
                    <tr>
                        <th width="70">ลำดับ</th>
                        <th>รหัสสถานะโครงการ</th>
                        <th>ชื่อสถานะโครงการ</th>
                        <th>ผลการติดตามสถานะโครงการ</th>
                        <th width="150">จัดการ</th>
                    </tr>
                </thead>

                <!-- Table Body -->
                <tbody>

                    <?php if ($status): ?>

                        <?php foreach ($status as $index => $status): ?>

                            <tr>

                                <!-- ลำดับ -->
                                <td>
                                    <?= $index + 1 ?>
                                </td>

                                <!-- รหัสสถานะโครงการ -->
                                <td>
                                    <span class="group-id">
                                        <?= htmlspecialchars($status['status_id']) ?>
                                    </span>
                                </td>

                                <!-- ชื่อสถานะโครงการ -->
                                <td>
                                    <?= htmlspecialchars($status['project_status']) ?>
                                </td>

                                <!-- ผลการติดตามสถานะโครงการ -->
                                <td>
                                    <?= htmlspecialchars($status['status_outcome']) ?>
                                </td>

                                <!-- จัดการข้อมูล -->
                                <td>

                                    <a
                                        href="index.php?page=editstatus&id=<?= urlencode($status['status_id']) ?>"
                                        class="btn-edit">
                                        แก้ไข
                                    </a>

                                    <form
                                        action="actions/status-project/delete.php"
                                        method="POST"
                                        onsubmit="return confirmDelete(event)">

                                        <input
                                            type="hidden"
                                            name="status_id"
                                            value="<?= htmlspecialchars($status['status_id']) ?>">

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
                                ยังไม่มีข้อมูลสถานะโครงการ
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</section>
