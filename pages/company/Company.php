<?php

$stmt = $conn->prepare("
    SELECT
        company_id,
        company_name,
        address,
        contact_phone
    FROM companies
    ORDER BY company_id ASC
");

$stmt->execute();
$companies = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalCompanies = count($companies);
?>

<section class="group-page">

    <div class="page-header">
        <div>
            <h2>จัดการข้อมูลผู้ประกอบการ</h2>
            <p>จัดการข้อมูลพื้นฐานของผู้ประกอบการในระบบ</p>
        </div>

        <div class="page-breadcrumb">
            ข้อมูลพื้นฐาน / ผู้ประกอบการ
        </div>
    </div>

    <div class="card group-table-card">

        <div class="section-heading">
            <div>
                <h3>รายการผู้ประกอบการ</h3>
                <p>ข้อมูลผู้ประกอบการที่บันทึกไว้ในระบบ</p>
            </div>

            <div class="form-actions">

                <span class="group-count">
                    <?= $totalCompanies ?> รายการ
                </span>

                <a href="index.php?page=insertcompany" class="btn-save">
                    + เพิ่มผู้ประกอบการ
                </a>

            </div>
        </div>

        <div class="table-responsive">
            <table class="group-table">

                <thead>
                    <tr>
                        <th width="70">ลำดับ</th>
                        <th>รหัสผู้ประกอบการ</th>
                        <th>ชื่อผู้ประกอบการ</th>
                        <th>เบอร์โทรศัพท์</th>
                        <th width="150">จัดการ</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($companies): ?>

                        <?php foreach ($companies as $index => $company): ?>

                            <tr>

                                <td>
                                    <?= $index + 1 ?>
                                </td>

                                <td>
                                    <span class="group-id">
                                        <?= htmlspecialchars($company['company_id']) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= htmlspecialchars($company['company_name']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($company['contact_phone'] ?? '-') ?>
                                </td>

                                <td>

                                    <a
                                        href="index.php?page=editcompany&id=<?= urlencode($company['company_id']) ?>"
                                        class="btn-edit">
                                        แก้ไข
                                    </a>

                                    <form
                                        action="actions/company/delete.php"
                                        method="POST"
                                        onsubmit="return confirmDelete(event)">

                                        <input
                                            type="hidden"
                                            name="company_id"
                                            value="<?= htmlspecialchars($company['company_id']) ?>">

                                        <button type="submit" class="btn-delete">
                                            ลบ
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="empty-data">
                                ยังไม่มีข้อมูลผู้ประกอบการ
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>
        </div>

    </div>

</section>
