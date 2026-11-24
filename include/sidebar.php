<div class="sidebar" id="sidebar">

    <!-- Brand -->
    <div class="brand">
        <div class="brand-icon">PB</div>
        <div>
            <strong>ระบบบริหารโครงการ<br>และงบประมาณ</strong>
            <small>PROJECT & BUDGET MANAGEMENT</small>
        </div>
    </div>

    <!-- Main Menu -->
    <div class="nav-label">เมนูหลัก</div>

    <nav class="nav">

        <a href="index.php?page=dashboard"
            class="nav-link">
            <i class="bi bi-grid-1x2"></i>
            <span>Dashboard</span>
        </a>

        <div class="nav-divider"></div>

        <div class="nav-label">การบริหารโครงการ</div>

        <a href="index.php?page=projects" class="nav-link">
            <i class="bi bi-folder2-open"></i>
            <span>จัดการโครงการ</span>
        </a>

        <a href="index.php?page=budget" class="nav-link">
            <i class="bi bi-cash-stack"></i>
            <span>จัดทำและพิจารณางบประมาณ</span>
        </a>

        <div class="nav-divider"></div>

        <div class="nav-label">การดำเนินงาน</div>

        <a href="index.php?page=committee" class="nav-link">
            <i class="bi bi-people"></i>
            <span>บุคลากรและคณะกรรมการ</span>
        </a>

        <a href="index.php?page=procurement" class="nav-link">
            <i class="bi bi-cart3"></i>
            <span>จัดซื้อจัดจ้าง</span>
        </a>

        <a href="index.php?page=disbursement" class="nav-link">
            <i class="bi bi-wallet2"></i>
            <span>เบิกจ่าย</span>
        </a>

        <a href="index.php?page=residual" class="nav-link">
            <i class="bi bi-arrow-counterclockwise"></i>
            <span>เงินเหลือจ่าย/คืนคลัง</span>
        </a>

        <div class="nav-divider"></div>

        <div class="nav-label">ข้อมูลและระบบ</div>

        <!-- Dropdown: จัดการข้อมูลพื้นฐาน -->
        <div class="nav-dropdown">

            <button type="button" class="nav-link dropdown-toggle-custom"
                onclick="toggleDropdown(this)">
                <i class="bi bi-database"></i>
                <span>จัดการข้อมูลพื้นฐาน</span>
                <i class="bi bi-chevron-down dropdown-arrow"></i>
            </button>

            <div class="dropdown-menu-custom">

                <a href="index.php?page=employee" class="dropdown-link">
                    <i class="bi bi-person"></i>
                    <span>จัดการบุคลากร</span>
                </a>

                <a href="index.php?page=position" class="dropdown-link">
                    <i class="bi bi-shield-lock"></i>
                    <span>ตำแหน่งกรรมการ</span>
                </a>

                <a href="index.php?page=projectgroups" class="dropdown-link">
                    <i class="bi bi-folder"></i>
                    <span>กลุ่มโครงการ</span>
                </a>
                <a href="index.php?page=respgroup" class="dropdown-link">
                    <i class="bi bi-folder"></i>
                    <span>กลุ่มผู้รับผิดชอบโครงการ</span>
                </a>

                <a href="index.php?page=workplan" class="dropdown-link">
                    <i class="bi bi-building"></i>
                    <span>แผนงาน</span>
                </a>
                <a href="index.php?page=company" class="dropdown-link">
                    <i class="bi bi-building"></i>
                    <span>ผู้ประกอบการ</span>
                </a>

                <a href="index.php?page=imple" class="dropdown-link">
                    <i class="bi bi-calendar3"></i>
                    <span>วิธีดำเนินการ</span>
                </a>

                <a href="index.php?page=budgettype" class="dropdown-link">
                    <i class="bi bi-calendar3"></i>
                    <span>ประเภทงบประมาณ</span>
                </a>
                <a href="index.php?page=statusproject" class="dropdown-link">
                    <i class="bi bi-calendar3"></i>
                    <span>สถานะโครงการ</span>
                </a>

            </div>
        </div>

        <a href="index.php?page=reports" class="nav-link">
            <i class="bi bi-file-earmark-bar-graph"></i>
            <span>รายงาน</span>
        </a>

        <a href="index.php?page=settings" class="nav-link">
            <i class="bi bi-gear"></i>
            <span>ตั้งค่าระบบ</span>
        </a>

    </nav>

    <!-- User Footer -->
    <div class="sidebar-bottom">
        <div class="user-info">
            <div class="user-avatar">AD</div>
            <div class="user-detail">
                <strong>Administrator</strong>
                <small>ผู้ดูแลระบบ</small>
            </div>
            <i class="bi bi-three-dots-vertical"></i>
        </div>

        <div class="system-status">
            <span class="status-dot"></span>
            ระบบพร้อมใช้งาน
            <small>Version 1.0</small>
        </div>
    </div>

</div>