<div class="sidebar" id="sidebar">

    <!-- Brand -->
    <div class="brand">
        <div class="brand-icon">
            <i class="bi bi-kanban"></i>
        </div>

        <div class="brand-text">
            <strong>ระบบบริหารโครงการและงบประมาณ</strong>
            <small>PROJECT & BUDGET MANAGEMENT</small>
        </div>
    </div>

    <!-- Main Menu -->
    <div class="nav-label">เมนูหลัก</div>

    <nav class="nav">

        <a href="index.php?page=dashboard" class="nav-link">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>

        <div class="nav-divider"></div>

        <div class="nav-label">การบริหารโครงการ</div>

        <a href="index.php?page=projects" class="nav-link">
            <i class="bi bi-clipboard-data"></i>
            <span>คำของบประมาณ </span>
        </a>

        <a href="index.php?page=budgetallocation" class="nav-link">
            <i class="bi bi-pie-chart"></i>
            <span>จัดสรรงบประมาณ</span>
        </a>

        <div class="nav-divider"></div>

        <div class="nav-label">การดำเนินงาน</div>

        <a href="index.php?page=projectcommittee" class="nav-link">
            <i class="bi bi-people-fill"></i>
            <span>คณะกรรมการ</span>
        </a>

        <a href="index.php?page=procurement" class="nav-link">
            <i class="bi bi-bag-check"></i>
            <span>จัดซื้อจัดจ้าง</span>
        </a>

        <a href="index.php?page=contract" class="nav-link">
            <i class="bi bi-file-earmark-text"></i>
            <span>การทำสัญญา</span>
        </a>

        <a href="index.php?page=yearly" class="nav-link">
            <i class="bi bi-cash-coin"></i>
            <span>เบิกจ่าย</span>
        </a>

        <a href="index.php?page=residual" class="nav-link">
            <i class="bi bi-piggy-bank"></i>
            <span>เงินเหลือจ่าย</span>
        </a>

        <a href="index.php?page=returned" class="nav-link">
            <i class="bi bi-bank"></i>
            <span>คืนคลัง</span>
        </a>

        <div class="nav-divider"></div>

        <div class="nav-label">ข้อมูลและระบบ</div>

        <!-- Dropdown: จัดการข้อมูลพื้นฐาน -->
        <div class="nav-dropdown">

            <button type="button"
                class="nav-link dropdown-toggle-custom"
                onclick="toggleDropdown(this)">

                <i class="bi bi-database-gear"></i>
                <span>จัดการข้อมูลอ้างอิง</span>
                <i class="bi bi-chevron-down dropdown-arrow"></i>

            </button>

            <div class="dropdown-menu-custom">

                <a href="index.php?page=employee" class="dropdown-link">
                    <i class="bi bi-person-badge"></i>
                    <span>บุคลากร</span>
                </a>

                <a href="index.php?page=position" class="dropdown-link">
                    <i class="bi bi-person-vcard"></i>
                    <span>ตำแหน่งกรรมการ</span>
                </a>

                <a href="index.php?page=projectgroups" class="dropdown-link">
                    <i class="bi bi-collection"></i>
                    <span>กลุ่มโครงการ</span>
                </a>

                <a href="index.php?page=respgroup" class="dropdown-link">
                    <i class="bi bi-people"></i>
                    <span>กลุ่มผู้รับผิดชอบโครงการ</span>
                </a>

                <a href="index.php?page=workplan" class="dropdown-link">
                    <i class="bi bi-diagram-3"></i>
                    <span>แผนงาน</span>
                </a>

                <a href="index.php?page=company" class="dropdown-link">
                    <i class="bi bi-buildings"></i>
                    <span>ผู้ประกอบการ</span>
                </a>

                <a href="index.php?page=imple" class="dropdown-link">
                    <i class="bi bi-list-check"></i>
                    <span>วิธีดำเนินการ</span>
                </a>

                <a href="index.php?page=budgettype" class="dropdown-link">
                    <i class="bi bi-tags"></i>
                    <span>ประเภทงบประมาณ</span>
                </a>

                <a href="index.php?page=statusproject" class="dropdown-link">
                    <i class="bi bi-flag"></i>
                    <span>สถานะโครงการ</span>
                </a>

            </div>
        </div>

        <!-- <a href="index.php?page=reports" class="nav-link">
            <i class="bi bi-file-earmark-bar-graph"></i>
            <span>รายงาน</span>
        </a>

        <a href="index.php?page=settings" class="nav-link">
            <i class="bi bi-sliders"></i>
            <span>ตั้งค่าระบบ</span>
        </a> -->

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