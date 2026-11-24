<?php

/* ========================================
   01. รับรหัสโครงการ
======================================== */

$project_id = $_GET['id'] ?? '';


/* ========================================
   02. ดึงข้อมูลโครงการ
======================================== */

$stmt = $conn->prepare("
    SELECT *
    FROM projects
    WHERE project_id = :project_id
");

$stmt->execute([
    ':project_id' => $project_id
]);

$project = $stmt->fetch(PDO::FETCH_ASSOC);


/* ========================================
   03. ตรวจสอบข้อมูลโครงการ
======================================== */

if (!$project) {
    echo "<div class='alert-error'>ไม่พบข้อมูลโครงการ</div>";
    return;
}

?>


<!-- ========================================
     04. Page Header
======================================== -->

<section class="group-page">

    <div class="page-header">

        <div>
            <h2>จัดสรรงบประมาณ</h2>
            <p>กำหนดข้อมูลการจัดสรรงบประมาณของโครงการ</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลโครงการ / การจัดสรรงบประมาณ
        </div>

    </div>


    <!-- ========================================
         05. Budget Allocation Form Card
    ======================================== -->

    <div class="card group-form-card">

        <div class="section-heading">

            <div>
                <h3>ข้อมูลการจัดสรรงบประมาณ</h3>
                <p>กรอกข้อมูลการจัดสรรงบประมาณให้กับโครงการ</p>
            </div>

        </div>


        <!-- ========================================
             06. Budget Allocation Form
        ======================================== -->

        <form action="actions/budget-allocation/update.php" method="POST">

            <div class="form-grid">

                <!-- รหัสโครงการ -->
                <div class="form-group">

                    <label>รหัสโครงการ</label>

                    <input
                        type="text"
                        value="<?= htmlspecialchars($project['project_id']) ?>"
                        readonly>

                    <input
                        type="hidden"
                        name="project_id"
                        value="<?= htmlspecialchars($project['project_id']) ?>">

                </div>


                <!-- ชื่อโครงการ -->
                <div class="form-group">

                    <label>ชื่อโครงการ</label>

                    <input
                        type="text"
                        value="<?= htmlspecialchars($project['project_name']) ?>"
                        readonly>

                </div>


                <!-- ปีงบประมาณ -->
                <div class="form-group">

                    <label>ปีงบประมาณ</label>

                    <input
                        type="number"
                        name="fiscal_year"
                        value="<?= htmlspecialchars($project['fiscal_year']) ?>"
                        placeholder="กรอกปีงบประมาณ"
                        required>

                </div>


                <!-- แหล่งที่มาของงบประมาณ -->
                <div class="form-group">

                    <label>แหล่งที่มาของงบประมาณ</label>

                    <input
                        type="text"
                        name="budget_source"
                        value="<?= htmlspecialchars($project['budget_source'] ?? '') ?>"
                        placeholder="กรอกแหล่งที่มาของงบประมาณ"
                        required>

                </div>


                <!-- งบประมาณที่ได้รับจัดสรร -->
                <div class="form-group">

                    <label>งบประมาณที่ได้รับจัดสรร (บาท)</label>

                    <input
                        type="number"
                        name="allocated_budget"
                        step="0.01"
                        min="0"
                        value="<?= htmlspecialchars($project['allocated_budget']) ?>"
                        placeholder="กรอกงบประมาณที่ได้รับจัดสรร"
                        required>

                </div>


                <!-- หมายเหตุ -->
                <div class="form-group">

                    <label>หมายเหตุ</label>

                    <textarea
                        name="notes"
                        rows="4"><?= htmlspecialchars($project['notes'] ?? '') ?></textarea>

                </div>

            </div>


            <!-- ========================================
                 07. Form Actions
            ======================================== -->

            <div class="form-actions">

                <a href="index.php?page=budgetallocation" class="btn btn-reset">
                    ยกเลิก
                </a>

                <button
                    type="submit"
                    name="update_budget"
                    class="btn-save">
                    บันทึกการจัดสรรงบประมาณ
                </button>

            </div>

        </form>

    </div>

</section>