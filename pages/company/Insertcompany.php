<!-- ========================================
     01. ส่วนแสดงผลหน้าเพิ่มผู้ประกอบการ
======================================== -->

<section class="group-page">

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h2>เพิ่มข้อมูลผู้ประกอบการ</h2>
            <p>เพิ่มข้อมูลพื้นฐานของผู้ประกอบการในระบบ</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลพื้นฐาน / ผู้ประกอบการ / เพิ่ม
        </div>
    </div>


    <!-- ========================================
         02. ฟอร์มเพิ่มข้อมูลผู้ประกอบการ
    ======================================== -->

    <div class="card group-form-card">

        <!-- Section Heading -->
        <div class="section-heading">
            <div>
                <h3>ข้อมูลผู้ประกอบการ</h3>
                <p>กรอกรหัสและข้อมูลผู้ประกอบการที่ต้องการเพิ่ม</p>
            </div>
        </div>


        <!-- Company Form -->
        <form action="actions/company/insert.php" method="POST">

            <div class="form-grid">

                <!-- รหัสผู้ประกอบการ -->
                <div class="form-group">
                    <label>รหัสผู้ประกอบการ / เลขประจำตัวผู้เสียภาษี</label>

                    <input
                        type="text"
                        name="company_id"
                        maxlength="50"
                        placeholder="กรอกรหัสผู้ประกอบการ"
                        required>
                </div>


                <!-- ชื่อผู้ประกอบการ -->
                <div class="form-group">
                    <label>ชื่อผู้ประกอบการ / นิติบุคคล</label>

                    <input
                        type="text"
                        name="company_name"
                        maxlength="255"
                        placeholder="กรอกชื่อผู้ประกอบการ"
                        required>
                </div>


                <!-- เบอร์โทรศัพท์ -->
                <div class="form-group">
                    <label>เบอร์โทรศัพท์</label>

                    <input
                        type="text"
                        name="contact_phone"
                        maxlength="50"
                        placeholder="กรอกเบอร์โทรศัพท์">
                </div>


                <!-- ที่อยู่ -->
                <div class="form-group">
                    <label>ที่อยู่</label>

                    <textarea
                        name="address"
                        placeholder="กรอกที่อยู่"></textarea>
                </div>

            </div>


            <!-- ========================================
                 03. ปุ่มดำเนินการ
            ======================================== -->

            <div class="form-actions">

                <a href="index.php?page=company" class="btn btn-reset">
                    ยกเลิก
                </a>

                <button type="reset" class="btn-reset">
                    ล้างข้อมูล
                </button>

                <button
                    type="submit"
                    name="save_company"
                    class="btn-save">
                    + เพิ่มผู้ประกอบการ
                </button>

            </div>

        </form>

    </div>

</section>