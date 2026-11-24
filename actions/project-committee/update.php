
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/condb.php';

if (isset($_POST['update_committee'])) {

    // ข้อมูลกลุ่มเดิม
    $old_project_id = trim($_POST['old_project_id'] ?? '');
    $old_committee_type = trim($_POST['old_committee_type'] ?? '');

    // ข้อมูลกลุ่มใหม่
    $project_id = trim($_POST['project_id'] ?? '');
    $committee_type = trim($_POST['committee_type'] ?? '');

    // รายชื่อกรรมการ
    $row_ids = $_POST['row_id'] ?? [];
    $employee_ids = $_POST['employee_id'] ?? [];
    $committee_ids = $_POST['committee_id'] ?? [];

    // ข้อมูลเพิ่มเติม
    $appointment_order_no = trim($_POST['appointment_order_no'] ?? '');
    $notes = trim($_POST['notes'] ?? '');

    // ตรวจสอบข้อมูลเบื้องต้น
    if (
        $old_project_id !== '' &&
        $old_committee_type !== '' &&
        $project_id !== '' &&
        $committee_type !== '' &&
        !empty($employee_ids) &&
        count($row_ids) === count($employee_ids) &&
        count($employee_ids) === count($committee_ids)
    ) {

        try {

            // เริ่ม Transaction
            $conn->beginTransaction();


            // ตรวจสอบว่ามีโครงการใหม่หรือไม่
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


            // ดึง ID กรรมการเดิมทั้งหมดในกลุ่ม
            $checkExisting = $conn->prepare("
                SELECT id
                FROM project_committees
                WHERE project_id = :project_id
                AND committee_type = :committee_type
            ");

            $checkExisting->execute([
                ':project_id' => $old_project_id,
                ':committee_type' => $old_committee_type
            ]);

            $existingIds = $checkExisting->fetchAll(PDO::FETCH_COLUMN);

            if (empty($existingIds)) {
                throw new Exception('ไม่พบข้อมูลคณะกรรมการที่ต้องการแก้ไข');
            }


            // แปลง ID เดิมเป็น array สำหรับตรวจสอบ
            $existingMap = [];

            foreach ($existingIds as $existingId) {
                $existingMap[(string)$existingId] = true;
            }


            // เตรียมคำสั่งแก้ไขกรรมการเดิม
            $updateStmt = $conn->prepare("
                UPDATE project_committees
                SET
                    project_id = :project_id,
                    committee_type = :committee_type,
                    employee_id = :employee_id,
                    committee_id = :committee_id,
                    appointment_order_no = :appointment_order_no,
                    notes = :notes
                WHERE id = :id
                AND project_id = :old_project_id
                AND committee_type = :old_committee_type
            ");


            // เตรียมคำสั่งเพิ่มกรรมการใหม่
            $insertStmt = $conn->prepare("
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


            // เตรียมคำสั่งลบกรรมการ
            $deleteStmt = $conn->prepare("
                DELETE FROM project_committees
                WHERE id = :id
                AND project_id = :project_id
                AND committee_type = :committee_type
            ");


            // เก็บ ID ที่ยังต้องการใช้งาน
            $submittedIds = [];

            // ตรวจสอบ ID ซ้ำ
            $usedIds = [];

            $totalUpdated = 0;
            $totalInserted = 0;


            // วนบันทึกข้อมูลกรรมการ
            foreach ($employee_ids as $index => $employee_id) {

                $row_id = trim((string)($row_ids[$index] ?? ''));

                $employee_id = trim($employee_id);

                $committee_id = trim($committee_ids[$index] ?? '');


                // ตรวจสอบข้อมูลแต่ละคน
                if ($employee_id === '' || $committee_id === '') {
                    throw new Exception('กรุณาเลือกบุคลากรและตำแหน่งกรรมการให้ครบทุกคน');
                }


                // ข้อมูลกรรมการเดิม
                if ($row_id !== '') {

                    // ตรวจสอบว่า ID เป็นของกลุ่มเดิมจริงหรือไม่
                    if (!isset($existingMap[$row_id])) {
                        throw new Exception('พบข้อมูลกรรมการที่ไม่ถูกต้อง');
                    }

                    // ตรวจสอบ ID ซ้ำ
                    if (isset($usedIds[$row_id])) {
                        throw new Exception('พบรายการกรรมการซ้ำ');
                    }

                    $usedIds[$row_id] = true;

                    $updateStmt->execute([
                        ':project_id' => $project_id,
                        ':committee_type' => $committee_type,
                        ':employee_id' => $employee_id,
                        ':committee_id' => $committee_id,
                        ':appointment_order_no' => $appointment_order_no !== ''
                            ? $appointment_order_no
                            : null,
                        ':notes' => $notes !== ''
                            ? $notes
                            : null,
                        ':id' => $row_id,
                        ':old_project_id' => $old_project_id,
                        ':old_committee_type' => $old_committee_type
                    ]);

                    $submittedIds[] = $row_id;

                    $totalUpdated++;


                // กรรมการใหม่
                } else {

                    $insertStmt->execute([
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

            }


            // ลบกรรมการเดิมที่ถูกนำออกจากฟอร์ม
            foreach ($existingIds as $existingId) {

                if (!in_array((string)$existingId, $submittedIds, true)) {

                    $deleteStmt->execute([
                        ':id' => $existingId,
                        ':project_id' => $old_project_id,
                        ':committee_type' => $old_committee_type
                    ]);

                }

            }


            // ยืนยันการบันทึก
            $conn->commit();


            $_SESSION['alert'] = [
                'icon' => 'success',
                'title' => 'สำเร็จ!',
                'text' => 'แก้ไขข้อมูลคณะกรรมการเรียบร้อยแล้ว'
            ];


        } catch (PDOException $e) {

            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            error_log($e->getMessage());

            $_SESSION['alert'] = [
                'icon' => 'error',
                'title' => 'ไม่สำเร็จ!',
                'text' => 'ไม่สามารถแก้ไขข้อมูลได้ กรุณาตรวจสอบข้อมูลและฐานข้อมูล'
            ];


        } catch (Exception $e) {

            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            error_log($e->getMessage());

            $_SESSION['alert'] = [
                'icon' => 'warning',
                'title' => 'กรุณาตรวจสอบ!',
                'text' => $e->getMessage()
            ];

        }

    } else {

        $_SESSION['alert'] = [
            'icon' => 'warning',
            'title' => 'กรุณาตรวจสอบ!',
            'text' => 'กรุณากรอกข้อมูลที่จำเป็นให้ครบถ้วน และต้องมีกรรมการอย่างน้อย 1 คน'
        ];

    }

    header("Location: /budgetmanagement/index.php?page=projectcommittee");
    exit;
}
