<?php

/**
 * @var int $perPage
 * @var int $currentPage
 * @var int $offset
 */


// ========================================
// 01. นับจำนวนผู้ใช้งานทั้งหมด
// ========================================

$countStmt = $conn->prepare("
    SELECT COUNT(*)
    FROM users
");

$countStmt->execute();

$totalItems = (int)$countStmt->fetchColumn();


// ========================================
// 02. ดึงข้อมูลผู้ใช้งานตามหน้าปัจจุบัน
// ========================================

$stmt = $conn->prepare("
    SELECT
        u.id,
        u.username,
        u.email,
        u.role_id,
        r.role_name,
        r.role_code,
        u.created_at
    FROM users u
    LEFT JOIN roles r
        ON u.role_id = r.role_id
    ORDER BY u.id ASC
    LIMIT :limit OFFSET :offset
");

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);


// ========================================
// 03. กำหนดจำนวนผู้ใช้งานทั้งหมด
// ========================================

$totalUsers = $totalItems;

?>

<!-- ========================================
     04. ส่วนแสดงผลหน้าจัดการผู้ใช้งาน
======================================== -->

<section class="card table-panel group-page" id="users">

    <!-- Page Header -->
    <div class="panel-head">

        <div>
            <div class="panel-title">
                จัดการผู้ใช้งาน
            </div>

            <div class="panel-sub">
                ข้อมูลบัญชีผู้ใช้งานและสิทธิ์การเข้าใช้งานระบบ
            </div>
        </div>


        <!-- Table Tools -->
        <div class="table-tools">

            <input
                class="search"
                id="searchInput"
                placeholder="ค้นหาชื่อ Username หรือ Email..."
                oninput="filterTable()">

            <span class="group-count">
                <?= number_format($totalUsers) ?> รายการ
            </span>

        </div>

    </div>


    <!-- ========================================
         05. ตารางข้อมูลผู้ใช้งาน
    ======================================== -->

    <div class="table-wrap">

        <table>

            <thead>
                <tr>
                    <th>รหัสผู้ใช้งาน</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>วันที่สมัครสมาชิก</th>
                    <th>จัดการ</th>
                </tr>
            </thead>


            <tbody id="userRows">

                <?php if ($users): ?>

                    <?php foreach ($users as $user): ?>

                        <tr>

                            <!-- รหัสผู้ใช้งาน -->
                            <td>
                                <?= htmlspecialchars($user['id']) ?>
                            </td>


                            <!-- Username -->
                            <td class="project-name">
                                <?= htmlspecialchars($user['username']) ?>
                            </td>


                            <!-- Email -->
                            <td>
                                <?= htmlspecialchars($user['email']) ?>
                            </td>


                            <!-- Role -->
                            <td>
                                <span class="pill green">
                                    <?= htmlspecialchars(
                                        $user['role_name'] ?? 'ไม่พบ Role'
                                    ) ?>
                                </span>
                            </td>


                            <!-- วันที่สมัครสมาชิก -->
                            <td>
                                <?= !empty($user['created_at'])
                                    ? date(
                                        'd/m/Y',
                                        strtotime($user['created_at'])
                                    )
                                    : '-' ?>
                            </td>


                            <!-- จัดการผู้ใช้งาน -->
                            <td>

                                <!-- ปุ่มลบ -->
                                <form
                                    action="actions/user/delete.php"
                                    method="POST"
                                    onsubmit="return confirmDelete(event)">

                                    <input
                                        type="hidden"
                                        name="user_id"
                                        value="<?= htmlspecialchars($user['id']) ?>">

                                    <button type="submit" class="btn-delete">
                                        ลบ
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <!-- กรณีไม่มีข้อมูล -->
                    <tr>
                        <td colspan="6" style="text-align: center;">
                            ยังไม่มีข้อมูลผู้ใช้งาน
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>