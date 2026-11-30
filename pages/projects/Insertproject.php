<?php

/* ========================================
   01. ดึงข้อมูลกลุ่มโครงการ
======================================== */

$stmt = $conn->prepare("
    SELECT
        project_group_id,
        project_group_name
    FROM group_project
    ORDER BY project_group_id ASC
");

$stmt->execute();

$projectGroups = $stmt->fetchAll(PDO::FETCH_ASSOC);


/* ========================================
   02. ดึงข้อมูลแผนงาน
======================================== */

$stmt = $conn->prepare("
    SELECT
        plan_id,
        plan_name
    FROM work_plans
    ORDER BY plan_id ASC
");

$stmt->execute();

$workPlans = $stmt->fetchAll(PDO::FETCH_ASSOC);


/* ========================================
   03. ดึงข้อมูลกลุ่มผู้รับผิดชอบ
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
   04. ดึงข้อมูลวิธีดำเนินการ
======================================== */

$stmt = $conn->prepare("
    SELECT
        imple_method_id,
        imple_method_name
    FROM imple_methods
    ORDER BY imple_method_id ASC
");

$stmt->execute();

$impleMethods = $stmt->fetchAll(PDO::FETCH_ASSOC);


/* ========================================
   05. ดึงข้อมูลประเภทงบประมาณ
======================================== */

$stmt = $conn->prepare("
    SELECT
        budget_type,
        budget_name
    FROM budget_types
    ORDER BY budget_type ASC
");

$stmt->execute();

$budgetTypes = $stmt->fetchAll(PDO::FETCH_ASSOC);


/* ========================================
   06. ดึงข้อมูลสถานะโครงการ
======================================== */

$stmt = $conn->prepare("
    SELECT
        status_id,
        project_status
    FROM status_projects
    ORDER BY status_id ASC
");

$stmt->execute();

$projectStatuses = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>


<!-- ========================================
     07. Page Header
======================================== -->

<section class="group-page">

    <div class="page-header">

        <div>
            <h2>เพิ่มข้อมูลโครงการ</h2>
            <p>เพิ่มข้อมูลพื้นฐานของโครงการ</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลโครงการ / โครงการ / เพิ่ม
        </div>

    </div>


    <!-- ========================================
         08. Project Form Card
    ======================================== -->

    <div class="card group-form-card">

        <div class="section-heading">

            <div>
                <h3>ข้อมูลโครงการ</h3>
                <p>กรอกข้อมูลโครงการที่ต้องการเพิ่ม</p>
            </div>

        </div>


        <!-- ========================================
             09. Project Form
        ======================================== -->

        <form action="actions/project/insert.php" method="POST">

            <div class="form-grid">

                <!-- รหัสโครงการ -->
                <div class="form-group">

                    <label>รหัสโครงการ</label>

                    <input
                        type="text"
                        name="project_id"
                        maxlength="50"
                        placeholder="เช่น PRJ2569001"
                        required>

                </div>


                <!-- ชื่อโครงการ -->
                <div class="form-group">

                    <label>ชื่อโครงการ</label>

                    <input
                        type="text"
                        name="project_name"
                        maxlength="500"
                        placeholder="กรอกชื่อโครงการ"
                        required>

                </div>


                <!-- ปีงบประมาณ -->
                <div class="form-group">

                    <label>ปีงบประมาณ</label>

                    <input
                        type="number"
                        name="fiscal_year"
                        min="2500"
                        max="2700"
                        placeholder="เช่น 2569"
                        required>

                </div>


                <!-- กลุ่มโครงการ -->
                <div class="form-group">

                    <label>กลุ่มโครงการ</label>

                    <select name="project_group_id">

                        <option value="">-- เลือกกลุ่มโครงการ --</option>

                        <?php foreach ($projectGroups as $group): ?>

                            <option value="<?= htmlspecialchars($group['project_group_id']) ?>">
                                <?= htmlspecialchars($group['project_group_name']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- แผนงาน -->
                <div class="form-group">

                    <label>แผนงาน</label>

                    <select name="plan_id">

                        <option value="">-- เลือกแผนงาน --</option>

                        <?php foreach ($workPlans as $plan): ?>

                            <option value="<?= htmlspecialchars($plan['plan_id']) ?>">
                                <?= htmlspecialchars($plan['plan_name']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- กลุ่มผู้รับผิดชอบโครงการ -->
                <div class="form-group">

                    <label>กลุ่มผู้รับผิดชอบโครงการ</label>

                    <select name="resp_group_id">

                        <option value="">-- เลือกกลุ่มผู้รับผิดชอบ --</option>

                        <?php foreach ($respGroups as $group): ?>

                            <option value="<?= htmlspecialchars($group['resp_group_id']) ?>">
                                <?= htmlspecialchars($group['resp_group_name']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- วิธีดำเนินการจัดซื้อจัดจ้าง -->
                <div class="form-group">

                    <label>วิธีดำเนินการจัดซื้อจัดจ้าง</label>

                    <select name="imple_method_id">

                        <option value="">-- เลือกวิธีดำเนินการ --</option>

                        <?php foreach ($impleMethods as $method): ?>

                            <option value="<?= htmlspecialchars($method['imple_method_id']) ?>">
                                <?= htmlspecialchars($method['imple_method_name']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- ประเภทงบประมาณ -->
                <div class="form-group">

                    <label>ประเภทงบประมาณ</label>

                    <select name="budget_type" required>

                        <option value="">-- เลือกประเภทงบประมาณ --</option>

                        <?php foreach ($budgetTypes as $type): ?>

                            <option value="<?= htmlspecialchars($type['budget_type']) ?>">
                                <?= htmlspecialchars($type['budget_name']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- คำของบประมาณ -->
                <div class="form-group">

                    <label>คำของบประมาณ (บาท)</label>

                    <input
                        type="number"
                        name="budget_request"
                        step="0.01"
                        min="0"
                        placeholder="กรอกคำของบประมาณ"
                        required>

                </div>


                <!-- สถานะโครงการ -->
                <div class="form-group">

                    <label>สถานะโครงการ</label>

                    <select name="status_id">

                        <option value="">-- เลือกสถานะโครงการ --</option>

                        <?php foreach ($projectStatuses as $status): ?>

                            <option value="<?= htmlspecialchars($status['status_id']) ?>">
                                <?= htmlspecialchars($status['project_status']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- หมายเหตุ -->
                <div class="form-group">

                    <label>หมายเหตุ</label>

                    <textarea
                        name="notes"
                        rows="4"
                        placeholder="กรอกหมายเหตุเพิ่มเติม"></textarea>

                </div>

            </div>


            <!-- ========================================
                 10. Form Actions
            ======================================== -->

            <div class="form-actions">

                <a href="index.php?page=projects" class="btn btn-reset">
                    ยกเลิก
                </a>

                <button type="reset" class="btn-reset">
                    ล้างข้อมูล
                </button>

                <button type="submit" name="save_project" class="btn-save">
                    + เพิ่มโครงการ
                </button>

            </div>

        </form>

    </div>

</section>