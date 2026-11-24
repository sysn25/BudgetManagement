
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (isset($_POST['save_committee'])) {

    // รับค่าข้อมูลหลัก
    $project_id = trim($_POST['project_id'] ?? '');
    $committee_type = trim($_POST['committee_type'] ?? '');

    // รับรายชื่อกรรมการหลายคน
    $employee_ids = $_POST['employee_id'] ?? [];
    $committee_ids = $_POST['committee_id'] ?? [];

    // รับข้อมูลคำสั่งแต่งตั้ง
    $appointment_order_no = trim($_POST['appointment_order_no'] ?? '');
    $notes = trim($_POST['notes'] ?? '');

    // ตรวจสอบข้อมูลที่จำเป็น
    if (
        $project_id !== '' &&
        $committee_type !== '' &&
        !empty($employee_ids) &&
        count($employee_ids) === count($committee_ids)
    ) {

        try {

            // เริ่ม Transaction
            $conn->beginTransaction();

            // ตรวจสอบว่ามีโครงการนี้หรือไม่
            $checkProject = $conn->prepare("
                SELECT project_id
                FROM projects
                WHERE project_id = :project_id
            ");

            $checkProject->execute([
                ':project_id' => $project_id
            ]);

            if (!$checkProject->fetch(PDO::FETCH_ASSOC)) {
                throw new Exception('ไม่พบข้อมูลโครงการ');
            }


            // เตรียมคำสั่ง INSERT
            $stmt = $conn->prepare("
                INSERT INTO project_committees
                (
                    project_id,
                    committee_type,
                    employee_id,
                    committee_id,
                    appointment_order_no,
                    notes
                )
                VALUES
                (
                    :project_id,
                    :committee_type,
                    :employee_id,
                    :committee_id,
                    :appointment_order_no,
                    :notes
                )
            ");


            // บันทึกกรรมการทีละคน
            $totalInserted = 0;

            foreach ($employee_ids as $index => $employee_id) {

                $employee_id = trim($employee_id);
                $committee_id = trim($committee_ids[$index] ?? '');

                // ตรวจสอบข้อมูลกรรมการแต่ละคน
                if ($employee_id === '' || $committee_id === '') {
                    throw new Exception('กรุณาเลือกบุคลากรและตำแหน่งกรรมการให้ครบทุกแถว');
                }

                $stmt->execute([
                    ':project_id' => $project_id,
                    ':committee_type' => $committee_type,
                    ':employee_id' => $employee_id,
                    ':committee_id' => $committee_id,
                    ':appointment_order_no' => $appointment_order_no !== ''
                        ? $appointment_order_no
                        : null,
                    ':notes' => $notes !== ''
                        ? $notes
                        : null
                ]);

                $totalInserted++;
            }


            // ยืนยันการบันทึกทั้งหมด
            $conn->commit();

            $_SESSION['alert'] = [
                'icon' => 'success',
                'title' => 'สำเร็จ!',
                'text' => 'เพิ่มข้อมูลคณะกรรมการเรียบร้อยแล้ว จำนวน ' . $totalInserted . ' คน'
            ];
        } catch (Exception $e) {

            // ยกเลิกการบันทึกทั้งหมดเมื่อเกิดข้อผิดพลาด
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            error_log($e->getMessage());

            $_SESSION['alert'] = [
                'icon' => 'error',
                'title' => 'ไม่สำเร็จ!',
                'text' => 'ไม่สามารถเพิ่มข้อมูลคณะกรรมการได้ กรุณาตรวจสอบข้อมูลอีกครั้ง'
            ];
        } catch (PDOException $e) {

            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            error_log($e->getMessage());

            $_SESSION['alert'] = [
                'icon' => 'error',
                'title' => 'ไม่สำเร็จ!',
                'text' => 'ไม่สามารถบันทึกข้อมูลได้ กรุณาตรวจสอบฐานข้อมูล'
            ];
        }
    } else {

        $_SESSION['alert'] = [
            'icon' => 'warning',
            'title' => 'กรุณาตรวจสอบ!',
            'text' => 'กรุณาเลือกโครงการ ประเภทคณะกรรมการ และรายชื่อกรรมการให้ครบถ้วน'
        ];
    }

    header("Location: /budgetmanagement/index.php?page=projectcommittee");
    exit;
}
