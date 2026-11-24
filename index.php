<?php

// Session

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/permissions.php';


// กำหนดหน้าที่เรียกใช้งาน

$pages = [
    "dashboard" => "pages/Dashboard.php",

    // โครงการ
    "projects" => "pages/projects/Project.php",
    "insertproject" => "pages/projects/Insertproject.php",
    "editproject" => "pages/projects/Editproject.php",

    // รายระเอียดโครงการ
    "projectview" => "pages/projectview/ProjectView.php",

    // จัดสรรงบประมาณ
    "budgetallocation" => "pages/budget-allocation/Budgetallocation.php",
    "editbudgetallocation" => "pages/budget-allocation/Editbudgetallocation.php",

    // คณะกรรมการ
    "projectcommittee" => "pages/project-committee/Projectcommittee.php",
    "insertcommittee" => "pages/project-committee/Insertcommittee.php",
    "editcommittee" => "pages/project-committee/Editcommittee.php",

    // จัดซื้อจัดจ้าง
    "procurement" => "pages/procurement-plan/Procurement.php",
    "insertprocurement" => "pages/procurement-plan/Insertprocurement.php",
    "editprocurement" => "pages/procurement-plan/Editprocurement.php",

    // ทำสัญญา
    "contract" => "pages/contract/Contract.php",
    "insertcontract" => "pages/contract/Insertcontract.php",
    "editcontract" => "pages/contract/Editcontract.php",

    // เบิกจ่ายรายปี
    "yearly" => "pages/yearly-disbursement/Yearly.php",
    "insertyearly" => "pages/yearly-disbursement/Insertyearly.php",
    "edityearly" => "pages/yearly-disbursement/Edityearly.php",

    // เหลือจ่าย
    "residual" => "pages/residual-budget/Residual.php",
    "insertresidual" => "pages/residual-budget/Insertresidual.php",
    "editresidual" => "pages/residual-budget/Editresidual.php",

    // คืนคลัง
    "returned" => "pages/returned-budget/Returned.php",
    "insertreturned" => "pages/returned-budget/Insertreturned.php",
    "editreturned" => "pages/returned-budget/Editreturned.php",

    // กลุ่มโครงการ
    "projectgroups" => "pages/project-group/Projectgroup.php",
    "editprojectgroup" => "pages/project-group/EditProjectgroup.php",

    // แผนงาน
    "workplan" => "pages/Work-plan/Workplan.php",
    "editworkplan" => "pages/Work-plan/Editworkplan.php",

    // วิธีดำเนินการ
    "imple" => "pages/imple-method/ImpleMethod.php",
    "editimple" => "pages/imple-method/EditimpleMethod.php",

    // ประเภทงบประมาณ
    "budgettype" => "pages/budget-type/budgettype.php",
    "editbudgettype" => "pages/budget-type/Editbudgettype.php",

    // สถานะโครงการ
    "statusproject" => "pages/status-project/Statusproject.php",
    "editstatus" => "pages/status-project/Editstatus.php",

    // กลุ่มผู้รับผิดชอบโครงการ
    "respgroup" => "pages/resp-group/Respgroup.php",
    "editrespgroup" => "pages/resp-group/Editrespgroup.php",

    // ตำแหน่งกรรมการ
    "position" => "pages/committee-position/Position.php",
    "editposition" => "pages/committee-position/Editposition.php",

    // บุคลากร
    "employee" => "pages/employees/Employees.php",
    "insertemployee" => "pages/employees/Insertemployees.php",
    "editemployee" => "pages/employees/Editemployees.php",

    // บริษัท
    "company" => "pages/company/Company.php",
    "insertcompany" => "pages/company/Insertcompany.php",
    "editcompany" => "pages/company/Editcompany.php",

    // บริษัท
    "user" => "pages/user/User.php",
];

// ตรวจสอบหน้าที่เรียกใช้งาน

$page = $_GET['page'] ?? 'dashboard';

// ตรวจสอบว่ามีหน้าดังกล่าวหรือไม่
if (!array_key_exists($page, $pages)) {
    http_response_code(404);
    exit("ไม่พบหน้าที่ต้องการ");
}

// ตรวจสอบ Authentication

if (
    !isset($_SESSION['admin_login']) &&
    !isset($_SESSION['user_login'])
) {
    $_SESSION['error'] = 'กรุณาเข้าสู่ระบบก่อน';
    header("Location: auth/login.php");
    exit;
}

// ตรวจสอบ Authorization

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

// โหลดหน้า Layout

$content = $pages[$page];

include __DIR__ . "/layout.php";