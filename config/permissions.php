<?php

// 1. กำหนดสิทธิ์ตาม Role

$permissions = [

    // ผู้ดูแลระบบ
    'admin' => [
        'dashboard',
        'projectview',
        'projects',
        'budgetallocation',
        'projectcommittee',
        'procurement',
        'contract',
        'yearly',
        'residual',
        'returned',
        'projectgroups',
        'workplan',
        'imple',
        'budgettype',
        'statusproject',
        'respgroup',
        'position',
        'employee',
        'company',
        'user',
    ],

    // ผู้บริหาร
    'executive' => [
        'dashboard',
        'projectview',
        'projects',
        'budgetallocation',
        'projectcommittee',
        'procurement',
        'contract',
        'yearly',
        'residual',
        'returned'
    ],

    // ฝ่ายการเงิน
    'finance' => [
        'dashboard',
        'projectview',
        'budgetallocation',
        'residual',
        'returned',
    ],

    // กลุ่มผู้รับผิดชอบโครงการ
    'respgroup' => [
        'dashboard',
        'projectview',
        'projects',
        'projectcommittee',
        'procurement',
        'yearly',
    ],

    // คณะกรรมการ
    'committee' => [
        'dashboard',
        'projectview',
        'projects',
        'projectcommittee',
        'procurement',
        'yearly'
    ],

    // ฝ่ายพัสดุ
    'procurement' => [
        'dashboard',
        'projectview',
        'projects',
        'projectcommittee',
        'procurement',
        'contract'
    ],

    // ผู้ใช้งานทั่วไป
    'user' => [
        'dashboard',
        'projectview'
    ]

];

// 2. จับคู่หน้าเว็บกับโมดูลหลัก

$page_modules = [

    // Dashboard
    'dashboard' => 'dashboard',

    //แสดงโครงการ
    'projectview' => 'projectview',

    // โครงการ
    'projects' => 'projects',
    'insertproject' => 'projects',
    'editproject' => 'projects',

    // จัดสรรงบประมาณ
    'budgetallocation' => 'budgetallocation',
    'editbudgetallocation' => 'budgetallocation',

    // คณะกรรมการ
    'projectcommittee' => 'projectcommittee',
    'insertcommittee' => 'projectcommittee',
    'editcommittee' => 'projectcommittee',

    // จัดซื้อจัดจ้าง
    'procurement' => 'procurement',
    'insertprocurement' => 'procurement',
    'editprocurement' => 'procurement',

    // สัญญา
    'contract' => 'contract',
    'insertcontract' => 'contract',
    'editcontract' => 'contract',

    // เบิกจ่าย
    'yearly' => 'yearly',
    'insertyearly' => 'yearly',
    'edityearly' => 'yearly',

    // เงินเหลือจ่าย
    'residual' => 'residual',
    'insertresidual' => 'residual',
    'editresidual' => 'residual',

    // คืนคลัง
    'returned' => 'returned',
    'insertreturned' => 'returned',
    'editreturned' => 'returned',

    // กลุ่มโครงการ
    'projectgroups' => 'projectgroups',
    'editprojectgroup' => 'projectgroups',

    // แผนงาน
    'workplan' => 'workplan',
    'editworkplan' => 'workplan',

    // วิธีดำเนินการ
    'imple' => 'imple',
    'editimple' => 'imple',

    // ประเภทงบประมาณ
    'budgettype' => 'budgettype',
    'editbudgettype' => 'budgettype',

    // สถานะโครงการ
    'statusproject' => 'statusproject',
    'editstatus' => 'statusproject',

    // กลุ่มผู้รับผิดชอบโครงการ
    'respgroup' => 'respgroup',
    'editrespgroup' => 'respgroup',

    // ตำแหน่งกรรมการ
    'position' => 'position',
    'editposition' => 'position',

    // บุคลากร
    'employee' => 'employee',
    'insertemployee' => 'employee',
    'editemployee' => 'employee',

    // บริษัท
    'company' => 'company',
    'insertcompany' => 'company',
    'editcompany' => 'company',

    // จัดการผู้ใช้งาน
    'user' => 'user',
    'signup' => 'user'
];
