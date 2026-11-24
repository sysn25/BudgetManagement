<?php

$pages = [
    "dashboard" => "pages/Dashboard.php",
    "projects" => "pages/projects/OPSBudget.php",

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


];

$page = $_GET['page'] ?? "dashboard";

if (!array_key_exists($page, $pages)) {
    http_response_code(404);
    exit("ไม่พบหน้าที่ต้องการ");
}

$content = $pages[$page];

include __DIR__ . "/layout.php";
