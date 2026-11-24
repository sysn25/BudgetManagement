<?php

/* ========================================
   01. ดึงข้อมูลกลุ่มผู้รับผิดชอบโครงการ
======================================== */

$stmt = $conn->prepare("
    SELECT
        resp_group_id,
        resp_group_name
    FROM resp_groups
    ORDER BY resp_group_id ASC
");

$stmt->execute();

$respGroups = $stmt->fetchAll(PDO::FETCH_ASSOC);


/* ========================================
   02. นับจำนวนกลุ่มผู้รับผิดชอบโครงการ
======================================== */

$totalRespGroups = count($respGroups);

?>


<!-- ========================================
     03. Responsible Group Page
======================================== -->

<section class="group-page">

    <!-- Page Header -->
    <div class="page-header">

        <div>
            <h2>จัดการกลุ่มผู้รับผิดชอบโครงการ</h2>
            <p>จัดการข้อมูลพื้นฐานของกลุ่มผู้รับผิดชอบโครงการในระบบ</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลพื้นฐาน / กลุ่มผู้รับผิดชอบโครงการ
        </div>

    </div>


    <!-- ========================================
         04. Add Group Form
    ======================================== -->

    <div class="card group-form-card">

        <!-- Section Heading -->
        <div class="section-heading">

            <div>
                <h3>เพิ่มกลุ่มผู้รับผิดชอบโครงการ</h3>
                <p>กรอกรหัสและชื่อกลุ่มผู้รับผิดชอบเพื่อเพิ่มข้อมูล</p>
            </div>

        </div>


        <!-- Group Form -->
        <form action="actions/resp-group/insert.php" method="POST">

            <div class="form-grid">

                <!-- รหัสกลุ่มผู้รับผิดชอบโครงการ -->
                <div class="form-group">
                    <label>รหัสกลุ่มผู้รับผิดชอบโครงการ</label>

                    <input
                        type="text"
                        name="resp_group_id"
                        maxlength="50"
                        placeholder="เช่น RG001"
                        required>
                </div>


                <!-- ชื่อกลุ่มผู้รับผิดชอบโครงการ -->
                <div class="form-group">
                    <label>ชื่อกลุ่มผู้รับผิดชอบโครงการ</label>

                    <input
                        type="text"
                        name="resp_group_name"
                        maxlength="255"
                        placeholder="กรอกชื่อกลุ่มงาน/สำนัก/กอง"
                        required>
                </div>

            </div>


            <!-- Form Actions -->
            <div class="form-actions">

                <button
                    type="reset"
                    class="btn-reset">
                    ล้างข้อมูล
                </button>

                <button
                    type="submit"
                    name="save_resp_group"
                    class="btn-save">
                    + เพิ่มกลุ่มผู้รับผิดชอบ
                </button>

            </div>

        </form>

    </div>


    <!-- ========================================
         05. Responsible Group Table
    ======================================== -->

    <div class="card group-table-card">

        <!-- Section Heading -->
        <div class="section-heading">

            <div>
                <h3>รายการกลุ่มผู้รับผิดชอบโครงการ</h3>
                <p>ข้อมูลกลุ่มผู้รับผิดชอบที่บันทึกไว้ในระบบ</p>
            </div>

            <span class="group-count">
                <?= $totalRespGroups ?> รายการ
            </span>

        </div>


        <!-- Group Data Table -->
        <div class="table-responsive">

            <table class="group-table">

                <thead>
                    <tr>
                        <th width="70">ลำดับ</th>
                        <th>รหัสกลุ่มผู้รับผิดชอบ</th>
                        <th>ชื่อกลุ่มผู้รับผิดชอบ</th>
                        <th width="150">จัดการ</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($respGroups): ?>

                        <?php foreach ($respGroups as $index => $row): ?>

                            <tr>

                                <!-- ลำดับ -->
                                <td>
                                    <?= $index + 1 ?>
                                </td>

                                <!-- รหัสกลุ่มผู้รับผิดชอบ -->
                                <td>
                                    <span class="group-id">
                                        <?= htmlspecialchars($row['resp_group_id']) ?>
                                    </span>
                                </td>

                                <!-- ชื่อกลุ่มผู้รับผิดชอบ -->
                                <td>
                                    <?= htmlspecialchars($row['resp_group_name']) ?>
                                </td>

                                <!-- จัดการข้อมูล -->
                                <td>

                                    <a
                                        href="index.php?page=editrespgroup&id=<?= urlencode($row['resp_group_id']) ?>"
                                        class="btn-edit">
                                        แก้ไข
                                    </a>

                                    <form
                                        action="actions/resp-group/delete.php"
                                        method="POST"
                                        onsubmit="return confirmDelete(event)">

                                        <input
                                            type="hidden"
                                            name="resp_group_id"
                                            value="<?= htmlspecialchars($row['resp_group_id']) ?>">

                                        <button
                                            type="submit"
                                            class="btn-delete">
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
                                ยังไม่มีข้อมูลกลุ่มผู้รับผิดชอบโครงการ
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</section>