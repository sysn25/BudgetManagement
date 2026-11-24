<?php

// ========================================
// 01. เริ่มต้น Session
// ========================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// ========================================
// 02. โหลดไฟล์กำหนดสิทธิ์
// ========================================

require_once __DIR__ . '/../config/permissions.php';


// ========================================
// 03. กำหนดข้อมูลผู้ใช้งานปัจจุบัน
// ========================================

$current_role = $_SESSION['role_code'] ?? '';
$current_username = $_SESSION['username'] ?? '';


// ========================================
// 04. กำหนดสิทธิ์การเข้าถึง
// ========================================

$user_permissions = $permissions[$current_role] ?? [];

$canAccess = static function ($page) use ($user_permissions) {
    return in_array($page, $user_permissions, true);
};


// ========================================
// 05. กำหนดชื่อ Role ภาษาไทย
// ========================================

$role_names = [
    'admin'       => 'ผู้ดูแลระบบ',
    'executive'   => 'ผู้บริหาร',
    'finance'     => 'ฝ่ายงบประมาณและคลัง',
    'respgroup'   => 'กลุ่มผู้รับผิดชอบโครงการ',
    'committee'   => 'คณะกรรมการ',
    'procurement' => 'ฝ่ายพัสดุ',
    'user'        => 'ผู้ใช้งานทั่วไป'
];

$role_name = $role_names[$current_role] ?? 'ผู้ใช้งาน';


// ========================================
// 06. ตรวจสอบสิทธิ์เมนูข้อมูลอ้างอิง
// ========================================

$reference_pages = [
    'employee',
    'position',
    'projectgroups',
    'respgroup',
    'workplan',
    'company',
    'imple',
    'budgettype',
    'statusproject'
];

$show_reference = false;

foreach ($reference_pages as $page) {

    if ($canAccess($page)) {
        $show_reference = true;
        break;
    }
}

?>


<!-- ========================================
     07. โครงสร้าง Sidebar
======================================== -->

<div class="sidebar" id="sidebar">


    <!-- ========================================
         08. Brand / Logo
    ======================================== -->

    <div class="brand">

        <div class="brand-icon">
            <i class="bi bi-kanban"></i>
        </div>

        <div class="brand-text">
            <strong>ระบบบริหารโครงการและงบประมาณ</strong>
            <small>PROJECT & BUDGET MANAGEMENT</small>
        </div>

    </div>


    <!-- ========================================
         09. เมนูหลัก
    ======================================== -->

    <div class="nav-label">เมนูหลัก</div>

    <nav class="nav">


        <!-- ----------------------------------------
             09.1 Dashboard
        ---------------------------------------- -->

        <?php if ($canAccess('dashboard')): ?>

            <a href="index.php?page=dashboard" class="nav-link">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>

        <?php endif; ?>


        <!-- ----------------------------------------
             09.2 การบริหารโครงการ
        ---------------------------------------- -->

        <?php if (
            $canAccess('projects') ||
            $canAccess('budgetallocation') ||
            $canAccess('projectview')
        ): ?>

            <div class="nav-divider"></div>

            <div class="nav-label">การบริหารโครงการ</div>


            <!-- รายการคำของบประมาณ -->
            <?php if ($canAccess('projectview')): ?>

                <a href="index.php?page=projectview" class="nav-link">
                    <i class="bi bi-clipboard-data"></i>
                    <span>รายการคำของบประมาณ</span>
                </a>

            <?php endif; ?>


            <!-- จัดการคำของบประมาณ -->
            <?php if ($canAccess('projects')): ?>

                <a href="index.php?page=projects" class="nav-link">
                    <i class="bi bi-file-earmark-text"></i>
                    <span>จัดการคำของบประมาณ</span>
                </a>

            <?php endif; ?>


            <!-- จัดสรรงบประมาณ -->
            <?php if ($canAccess('budgetallocation')): ?>

                <a href="index.php?page=budgetallocation" class="nav-link">
                    <i class="bi bi-pie-chart"></i>
                    <span>จัดสรรงบประมาณ</span>
                </a>

            <?php endif; ?>

        <?php endif; ?>


        <!-- ----------------------------------------
             09.3 การดำเนินงาน
        ---------------------------------------- -->

        <?php if (
            $canAccess('projectcommittee') ||
            $canAccess('procurement') ||
            $canAccess('contract') ||
            $canAccess('yearly') ||
            $canAccess('residual') ||
            $canAccess('returned')
        ): ?>

            <div class="nav-divider"></div>

            <div class="nav-label">การดำเนินงาน</div>


            <!-- คณะกรรมการ -->
            <?php if ($canAccess('projectcommittee')): ?>

                <a href="index.php?page=projectcommittee" class="nav-link">
                    <i class="bi bi-people-fill"></i>
                    <span>คณะกรรมการ</span>
                </a>

            <?php endif; ?>


            <!-- จัดซื้อจัดจ้าง -->
            <?php if ($canAccess('procurement')): ?>

                <a href="index.php?page=procurement" class="nav-link">
                    <i class="bi bi-bag-check"></i>
                    <span>จัดซื้อจัดจ้าง</span>
                </a>

            <?php endif; ?>


            <!-- การทำสัญญา -->
            <?php if ($canAccess('contract')): ?>

                <a href="index.php?page=contract" class="nav-link">
                    <i class="bi bi-file-earmark-text"></i>
                    <span>การทำสัญญา</span>
                </a>

            <?php endif; ?>


            <!-- เบิกจ่าย -->
            <?php if ($canAccess('yearly')): ?>

                <a href="index.php?page=yearly" class="nav-link">
                    <i class="bi bi-cash-coin"></i>
                    <span>เบิกจ่าย</span>
                </a>

            <?php endif; ?>


            <!-- เงินเหลือจ่าย -->
            <?php if ($canAccess('residual')): ?>

                <a href="index.php?page=residual" class="nav-link">
                    <i class="bi bi-piggy-bank"></i>
                    <span>เงินเหลือจ่าย</span>
                </a>

            <?php endif; ?>


            <!-- คืนคลัง -->
            <?php if ($canAccess('returned')): ?>

                <a href="index.php?page=returned" class="nav-link">
                    <i class="bi bi-bank"></i>
                    <span>คืนคลัง</span>
                </a>

            <?php endif; ?>

        <?php endif; ?>


        <!-- ----------------------------------------
             09.4 ข้อมูลอ้างอิงและระบบ
        ---------------------------------------- -->

        <?php if ($show_reference): ?>

            <div class="nav-divider"></div>

            <div class="nav-label">ข้อมูลและระบบ</div>


            <!-- Dropdown ข้อมูลอ้างอิง -->
            <div class="nav-dropdown">

                <button
                    type="button"
                    class="nav-link dropdown-toggle-custom"
                    onclick="toggleDropdown(this)">

                    <i class="bi bi-database-gear"></i>

                    <span>จัดการข้อมูลอ้างอิง</span>

                    <i class="bi bi-chevron-down dropdown-arrow"></i>

                </button>


                <div class="dropdown-menu-custom">


                    <!-- บุคลากร -->
                    <?php if ($canAccess('employee')): ?>

                        <a href="index.php?page=employee" class="dropdown-link">
                            <i class="bi bi-person-badge"></i>
                            <span>บุคลากร</span>
                        </a>

                    <?php endif; ?>


                    <!-- ตำแหน่งกรรมการ -->
                    <?php if ($canAccess('position')): ?>

                        <a href="index.php?page=position" class="dropdown-link">
                            <i class="bi bi-person-vcard"></i>
                            <span>ตำแหน่งกรรมการ</span>
                        </a>

                    <?php endif; ?>


                    <!-- กลุ่มผู้รับผิดชอบโครงการ -->
                    <?php if ($canAccess('respgroup')): ?>

                        <a href="index.php?page=respgroup" class="dropdown-link">
                            <i class="bi bi-people"></i>
                            <span>กลุ่มผู้รับผิดชอบโครงการ</span>
                        </a>

                    <?php endif; ?>


                    <!-- แผนงาน -->
                    <?php if ($canAccess('workplan')): ?>

                        <a href="index.php?page=workplan" class="dropdown-link">
                            <i class="bi bi-diagram-3"></i>
                            <span>แผนงาน</span>
                        </a>

                    <?php endif; ?>


                    <!-- วิธีดำเนินการ -->
                    <?php if ($canAccess('imple')): ?>

                        <a href="index.php?page=imple" class="dropdown-link">
                            <i class="bi bi-list-check"></i>
                            <span>วิธีดำเนินการ</span>
                        </a>

                    <?php endif; ?>


                    <!-- ประเภทงบประมาณ -->
                    <?php if ($canAccess('budgettype')): ?>

                        <a href="index.php?page=budgettype" class="dropdown-link">
                            <i class="bi bi-tags"></i>
                            <span>ประเภทงบประมาณ</span>
                        </a>

                    <?php endif; ?>


                    <!-- สถานะโครงการ -->
                    <?php if ($canAccess('statusproject')): ?>

                        <a href="index.php?page=statusproject" class="dropdown-link">
                            <i class="bi bi-flag"></i>
                            <span>สถานะโครงการ</span>
                        </a>

                    <?php endif; ?>

                </div>

            </div>


            <!-- ----------------------------------------
                 09.5 ข้อมูลเพิ่มเติม
            ---------------------------------------- -->


            <!-- กลุ่มโครงการ -->
            <?php if ($canAccess('projectgroups')): ?>

                <a href="index.php?page=projectgroups" class="nav-link">
                    <i class="bi bi-collection"></i>
                    <span>กลุ่มโครงการ</span>
                </a>

            <?php endif; ?>


            <!-- ผู้ประกอบการ -->
            <?php if ($canAccess('company')): ?>

                <a href="index.php?page=company" class="nav-link">
                    <i class="bi bi-buildings"></i>
                    <span>ผู้ประกอบการ</span>
                </a>

            <?php endif; ?>


            <!-- ผู้ใช้งาน -->
            <?php if ($canAccess('user')): ?>

                <a href="index.php?page=user" class="nav-link">
                    <i class="bi bi-person"></i>
                    <span>ผู้ใช้งาน</span>
                </a>

            <?php endif; ?>

        <?php endif; ?>

    </nav>


    <!-- ========================================
         10. ข้อมูลผู้ใช้งานด้านล่าง Sidebar
    ======================================== -->

    <div class="sidebar-bottom">

        <div class="user-info">


            <!-- User Avatar -->
            <div class="user-avatar">

                <?= htmlspecialchars(
                    strtoupper(substr($current_username, 0, 2)),
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>

            </div>


            <!-- User Detail -->
            <div class="user-detail">

                <strong>
                    <?= htmlspecialchars(
                        $current_username,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </strong>

                <small>
                    <?= htmlspecialchars(
                        $role_name,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </small>

            </div>

        </div>


        <!-- System Status -->
        <div class="system-status">

            <span class="status-dot"></span>

            ระบบพร้อมใช้งาน

            <small>Version 1.0</small>

        </div>

    </div>

</div>