<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/auth.php';
$loggedIn = isLoggedIn();
$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="เว็บไซต์วางแผนการเรียน 4 ปี สาขาวิทยาการคอมพิวเตอร์ มหาวิทยาลัยเชียงใหม่ (CMU Computer Science Study Planner)">
    <title>CMU Computer Science Study Planner | วางแผนการเรียน วศ.คอมฯ มช.</title>

    <!-- Google Fonts: IBM Plex Sans Thai + Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai:wght@300;400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="CSCMU-LOGO.png">

    <!-- Custom CSS -->
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

    <?php
    $currentPage = basename($_SERVER['SCRIPT_NAME']);
    $navActive = fn(string $page): string => $currentPage === $page ? ' active' : '';
    ?>
    <!-- Top Navbar (minimal: แถบขาวโปร่ง เส้นขอบบาง เมนูเป็นลิงก์ตัวอักษร) -->
    <nav class="navbar navbar-expand-lg site-nav">
        <div class="container-xl">
            <a class="nav-brand" href="index.php" title="สาขาวิทยาการคอมพิวเตอร์ มหาวิทยาลัยเชียงใหม่ (หลักสูตรปรับปรุง 2569)">
                <img src="CSCMU-LOGO.png" alt="CS CMU Logo" class="nav-brand-logo">
                <span class="nav-brand-text">
                    <span class="nav-brand-name">CMU CS <span>Study Planner</span></span>
                    <span class="nav-brand-sub d-none d-xl-block">วิทยาการคอมพิวเตอร์ มช. · หลักสูตร 2569</span>
                </span>
            </a>

            <button class="navbar-toggler nav-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <i class="bi bi-list"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="nav-links ms-lg-auto">
                    <li><a href="index.php" class="<?= trim($navActive('index.php')) ?>"><i class="bi bi-calendar3"></i> แผนการเรียน</a></li>
                    <li><a href="create-course.php" class="<?= trim($navActive('create-course.php')) ?>" title="เพิ่มรายวิชาใหม่เข้าสู่ฐานข้อมูลส่วนกลางเพื่อแบ่งปันเพื่อนๆ"><i class="bi bi-plus-circle"></i> เพิ่มรายวิชา</a></li>
                    <li><a href="reg-search.php" class="<?= trim($navActive('reg-search.php')) ?>" title="ค้นหากระบวนวิชาที่เปิดสอนจากระบบสำนักทะเบียน มช. (REG CMU)"><i class="bi bi-search"></i> ค้นหา REG</a></li>
                    <li><a href="/python-online" title="เขียนและรัน Python ออนไลน์"><i class="bi bi-filetype-py"></i> Python</a></li>
                    <li><a href="haskell-online/" title="เขียนและรัน Haskell ออนไลน์ (ผ่าน play.haskell.org)"><i class="bi bi-file-earmark-code"></i> Haskell</a></li>
                    <li><a href="/capcode/index.php" title="CAPCODE"><i class="bi bi-braces"></i> CAPCODE</a></li>

                    <?php if (isAdmin()): ?>
                        <li><a href="admin.php" class="is-admin<?= $navActive('admin.php') ?>" title="แผงควบคุมผู้ดูแลระบบ (เฉพาะ 690510692)"><i class="bi bi-shield-lock"></i> แอดมิน</a></li>
                    <?php endif; ?>

                    <?php if ($currentPage === 'index.php' && $loggedIn): ?>
                        <!-- เครื่องมือของหน้าแผนการเรียน: ปุ่มไอคอนอย่างเดียว -->
                        <li class="nav-sep d-none d-lg-flex" aria-hidden="true"></li>
                        <li><button type="button" class="nav-icon-btn" id="btnExpandAll" title="ขยายทุกภาคการศึกษา" aria-label="ขยายทั้งหมด"><i class="bi bi-arrows-expand"></i><span class="d-lg-none">ขยายทั้งหมด</span></button></li>
                        <li><button type="button" class="nav-icon-btn" id="btnCollapseAll" title="ย่อทุกภาคการศึกษา" aria-label="ย่อทั้งหมด"><i class="bi bi-arrows-collapse"></i><span class="d-lg-none">ย่อทั้งหมด</span></button></li>
                        <li><a href="https://www.cs.science.cmu.ac.th/bachelor_curriculum69/" class="nav-icon-btn" target="_blank" rel="noopener" title="เว็บหลักสูตรกลาง CS" aria-label="เว็บหลักสูตรกลาง CS"><i class="bi bi-box-arrow-up-right"></i><span class="d-lg-none">เว็บหลักสูตรกลาง CS</span></a></li>
                    <?php endif; ?>

                    <?php if ($loggedIn): ?>
                        <li class="dropdown ms-lg-2">
                            <button class="nav-user dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle"></i>
                                <span><?= htmlspecialchars($user['full_name']) ?></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end mt-2">
                                <li class="px-3 py-2 border-bottom">
                                    <div class="fw-semibold small text-dark"><?= htmlspecialchars($user['full_name']) ?></div>
                                    <div class="text-muted small">รหัส นศ: <?= htmlspecialchars($user['student_id']) ?></div>
                                </li>
                                <?php if (isAdmin()): ?>
                                    <li>
                                        <a class="dropdown-item py-2 small d-flex align-items-center gap-2" href="admin.php">
                                            <i class="bi bi-shield-lock"></i> แผงควบคุมระบบ (Admin)
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider my-1"></li>
                                <?php endif; ?>
                                <li>
                                    <a class="dropdown-item py-2 text-danger small d-flex align-items-center gap-2" href="logout.php">
                                        <i class="bi bi-box-arrow-right"></i> ออกจากระบบ
                                    </a>
                                </li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="ms-lg-2"><a href="login.php"><i class="bi bi-box-arrow-in-right"></i> เข้าสู่ระบบ</a></li>
                        <li><a href="register.php" class="btn-nav-primary">สมัครสมาชิก</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Toast Notification Container -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3" id="toastContainer"></div>
