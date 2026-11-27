<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';


/* ========================================
   01. ตรวจสอบการส่งข้อมูล
======================================== */

if (isset($_POST['save_project'])) {

    /* ========================================
       02. รับค่าจากฟอร์ม
    ======================================== */

    $project_id = trim($_POST['project_id'] ?? '');
    $project_name = trim($_POST['project_name'] ?? '');
    $fiscal_year = trim($_POST['fiscal_year'] ?? '');

    $project_group_id = trim($_POST['project_group_id'] ?? '');
    $plan_id = trim($_POST['plan_id'] ?? '');
    $resp_group_id = trim($_POST['resp_group_id'] ?? '');

    $imple_method_id = trim($_POST['imple_method_id'] ?? '');
    $budget_type = trim($_POST['budget_type'] ?? '');

    $budget_request = trim($_POST['budget_request'] ?? '');

    $status_id = trim($_POST['status_id'] ?? '');
    $notes = trim($_POST['notes'] ?? '');


    /* ========================================
       03. ตรวจสอบข้อมูล
    ======================================== */

    if (
        $project_id !== '' &&
        $project_name !== '' &&
        $fiscal_year !== '' &&
        filter_var($fiscal_year, FILTER_VALIDATE_INT) !== false &&
        $fiscal_year >= 2500 &&
        $fiscal_year <= 2700 &&
        $budget_type !== '' &&
        $budget_request !== '' &&
        is_numeric($budget_request) &&
        $budget_request >= 0
    ) {

        try {

            /* ========================================
               04. เพิ่มข้อมูลโครงการ
            ======================================== */

            $stmt = $conn->prepare("
                INSERT INTO projects
                (
                    project_id,
                    project_name,
                    fiscal_year,
                    project_group_id,
                    plan_id,
                    resp_group_id,
                    imple_method_id,
                    budget_type,
                    budget_request,
                    status_id,
                    notes
                )
                VALUES
                (
                    :project_id,
                    :project_name,
                    :fiscal_year,
                    :project_group_id,
                    :plan_id,
                    :resp_group_id,
                    :imple_method_id,
                    :budget_type,
                    :budget_request,
                    :status_id,
                    :notes
                )
            ");

            $stmt->execute([

                ':project_id' => $project_id,
                ':project_name' => $project_name,
                ':fiscal_year' => (int)$fiscal_year,

                ':project_group_id' => $project_group_id !== '' ? $project_group_id : null,
                ':plan_id' => $plan_id !== '' ? $plan_id : null,
                ':resp_group_id' => $resp_group_id !== '' ? $resp_group_id : null,

                ':imple_method_id' => $imple_method_id !== '' ? $imple_method_id : null,
                ':budget_type' => $budget_type,

                ':budget_request' => $budget_request,

                ':status_id' => $status_id !== '' ? $status_id : null,
                ':notes' => $notes !== '' ? $notes : null

            ]);


            /* ========================================
               05. แจ้งเตือนเมื่อสำเร็จ
            ======================================== */

            $_SESSION['alert'] = [
                'icon' => 'success',
                'title' => 'สำเร็จ!',
                'text' => 'เพิ่มข้อมูลโครงการเรียบร้อยแล้ว'
            ];

        } catch (PDOException $e) {

            /* ========================================
               06. แจ้งเตือนเมื่อเกิดข้อผิดพลาด
            ======================================== */

            $_SESSION['alert'] = [
                'icon' => 'error',
                'title' => 'ไม่สำเร็จ!',
                'text' => 'ไม่สามารถเพิ่มข้อมูลได้ กรุณาตรวจสอบข้อมูลและรหัสโครงการ'
            ];

        }

    } else {

        /* ========================================
           07. ข้อมูลไม่ครบถ้วนหรือไม่ถูกต้อง
        ======================================== */

        $_SESSION['alert'] = [
            'icon' => 'warning',
            'title' => 'กรุณาตรวจสอบ!',
            'text' => 'กรุณากรอกข้อมูลให้ครบถ้วน และตรวจสอบปีงบประมาณ'
        ];

    }

} else {

    $_SESSION['alert'] = [
        'icon' => 'error',
        'title' => 'ไม่พบข้อมูล!',
        'text' => 'ไม่ได้รับข้อมูลจากแบบฟอร์ม'
    ];

}


/* ========================================
   08. กลับไปหน้ารายการโครงการ
======================================== */

header("Location: /budgetmanagement/index.php?page=projects");
exit;