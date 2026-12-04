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

require_once __DIR__ . '/config/permissions.php';


// ========================================
// 03. กำหนดรายการหน้าที่เรียกใช้งาน
// ========================================

$pages = [

    // Dashboard
    "dashboard" => "pages/Dashboard.php",


    // ----------------------------------------
    // โครงการ
    // ----------------------------------------

    "projects" => "pages/projects/Project.php",
    "insertproject" => "pages/projects/Insertproject.php",
    "editproject" => "pages/projects/Editproject.php",


    // ----------------------------------------
    // รายละเอียดโครงการ
    // ----------------------------------------

    "projectview" => "pages/projectview/ProjectView.php",


    // ----------------------------------------
    // จัดสรรงบประมาณ
    // ----------------------------------------

    "budgetallocation" => "pages/budget-allocation/Budgetallocation.php",
    "editbudgetallocation" => "pages/budget-allocation/Editbudgetallocation.php",


    // ----------------------------------------
    // คณะกรรมการ
    // ----------------------------------------

    "projectcommittee" => "pages/project-committee/Projectcommittee.php",
    "insertcommittee" => "pages/project-committee/Insertcommittee.php",
    "editcommittee" => "pages/project-committee/Editcommittee.php",


    // ----------------------------------------
    // จัดซื้อจัดจ้าง
    // ----------------------------------------

    "procurement" => "pages/procurement-plan/Procurement.php",
    "insertprocurement" => "pages/procurement-plan/Insertprocurement.php",
    "editprocurement" => "pages/procurement-plan/Editprocurement.php",


    // ----------------------------------------
    // ทำสัญญา
    // ----------------------------------------

    "contract" => "pages/contract/Contract.php",
    "insertcontract" => "pages/contract/Insertcontract.php",
    "editcontract" => "pages/contract/Editcontract.php",


    // ----------------------------------------
    // เบิกจ่ายรายปี
    // ----------------------------------------

    "yearly" => "pages/yearly-disbursement/Yearly.php",
    "insertyearly" => "pages/yearly-disbursement/Insertyearly.php",
    "edityearly" => "pages/yearly-disbursement/Edityearly.php",


    // ----------------------------------------
    // เงินเหลือจ่าย
    // ----------------------------------------

    "residual" => "pages/residual-budget/Residual.php",
    "insertresidual" => "pages/residual-budget/Insertresidual.php",
    "editresidual" => "pages/residual-budget/Editresidual.php",


    // ----------------------------------------
    // ส่งคืนเงินคลัง
    // ----------------------------------------

    "returned" => "pages/returned-budget/Returned.php",
    "insertreturned" => "pages/returned-budget/Insertreturned.php",
    "editreturned" => "pages/returned-budget/Editreturned.php",


    // ----------------------------------------
    // กลุ่มโครงการ
    // ----------------------------------------

    "projectgroups" => "pages/project-group/Projectgroup.php",
    "editprojectgroup" => "pages/project-group/EditProjectgroup.php",


    // ----------------------------------------
    // แผนงาน
    // ----------------------------------------

    "workplan" => "pages/work-plan/Workplan.php",
    "editworkplan" => "pages/work-plan/Editworkplan.php",


    // ----------------------------------------
    // วิธีดำเนินการ
    // ----------------------------------------

    "imple" => "pages/imple-method/ImpleMethod.php",
    "editimple" => "pages/imple-method/EditimpleMethod.php",


    // ----------------------------------------
    // ประเภทงบประมาณ
    // ----------------------------------------

    "budgettype" => "pages/budget-type/Budgettype.php",
    "editbudgettype" => "pages/budget-type/Editbudgettype.php",


    // ----------------------------------------
    // สถานะโครงการ
    // ----------------------------------------

    "statusproject" => "pages/status-project/Statusproject.php",
    "editstatus" => "pages/status-project/Editstatus.php",


    // ----------------------------------------
    // กลุ่มผู้รับผิดชอบโครงการ
    // ----------------------------------------

    "respgroup" => "pages/resp-group/Respgroup.php",
    "editrespgroup" => "pages/resp-group/Editrespgroup.php",


    // ----------------------------------------
    // ตำแหน่งกรรมการ
    // ----------------------------------------

    "position" => "pages/committee-position/Position.php",
    "editposition" => "pages/committee-position/Editposition.php",


    // ----------------------------------------
    // บุคลากร
    // ----------------------------------------

    "employee" => "pages/employees/Employees.php",
    "insertemployee" => "pages/employees/Insertemployees.php",
    "editemployee" => "pages/employees/Editemployees.php",


    // ----------------------------------------
    // ผู้ประกอบการ
    // ----------------------------------------

    "company" => "pages/company/Company.php",
    "insertcompany" => "pages/company/Insertcompany.php",
    "editcompany" => "pages/company/Editcompany.php",


    // ----------------------------------------
    // ผู้ใช้งาน
    // ----------------------------------------

    "user" => "pages/user/User.php",

];


// ========================================
// 04. รับค่าหน้าปัจจุบัน
// ========================================

$page = $_GET['page'] ?? 'dashboard';


// ========================================
// 05. ตรวจสอบว่ามีหน้าที่เรียกใช้งานหรือไม่
// ========================================

if (!array_key_exists($page, $pages)) {
    http_response_code(404);
    exit("ไม่พบหน้าที่ต้องการ");
}


// ========================================
// 06. ตรวจสอบ Authentication
// ========================================

if (
    !isset($_SESSION['admin_login']) &&
    !isset($_SESSION['user_login'])
) {
    $_SESSION['error'] = 'กรุณาเข้าสู่ระบบก่อน';

    header("Location: auth/login.php");
    exit;
}


// ========================================
// 07. ตรวจสอบ Authorization
// ========================================

$current_role = $_SESSION['role_code'] ?? '';

$module = $page_modules[$page] ?? null;

if (
    !isset($permissions[$current_role]) ||
    $module === null ||
    !in_array($module, $permissions[$current_role], true)
) {
    $_SESSION['error'] = 'คุณไม่มีสิทธิ์เข้าถึงหน้านี้';

    header("Location: index.php?page=dashboard");
    exit;
}


// ========================================
// 08. โหลดหน้า Layout
// ========================================

$content = $pages[$page];

include __DIR__ . "/layout.php";
