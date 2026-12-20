<?php
/**
 * Header Template for Bill Splitter
 * Integrated with Bootstrap 5.3.3, Bootstrap Icons, and Google Fonts (Prompt & Kanit).
 */
require_once __DIR__ . '/functions.php';
$appMeta = get_app_meta();
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
?>
<!DOCTYPE html>
<html lang="th" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? e($pageTitle) . ' | ' . e($appMeta['short_name']) : e($appMeta['name']); ?></title>
    <meta name="description" content="<?= e($appMeta['description']); ?>">
    
    <!-- Google Fonts: Prompt & Kanit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;500;600;700&family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5.3.3 CSS & Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Custom Modern Stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?= e($appMeta['version']); ?>">
    
    <!-- Theme initialiser script (Prevents flash of unstyled theme) -->
    <script>
        (function() {
            try {
                var raw = localStorage.getItem('BILL_SPLITTER_SETTINGS_V1');
                var theme = 'light';
                if (raw) {
                    var s = JSON.parse(raw);
                    if (s.theme === 'dark') theme = 'dark';
                    else if (s.theme === 'system' && window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) theme = 'dark';
                } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                    theme = 'dark';
                }
                document.documentElement.setAttribute('data-bs-theme', theme);
                document.documentElement.setAttribute('data-theme', theme);
            } catch (e) {}
        })();
    </script>
</head>
<body class="d-flex flex-column min-vh-100">
    <!-- Modern Sticky Navigation Bar -->
    <header class="navbar navbar-expand-lg sticky-top custom-navbar border-bottom shadow-sm">
        <div class="container py-1">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="index.php">
                <span class="brand-logo-icon">🍜</span>
                <span class="brand-title">Bill Splitter</span>
            </a>
            
            <div class="d-flex align-items-center gap-2">
                <a href="index.php" class="nav-link-custom <?= ($currentPage === 'index.php') ? 'active' : ''; ?>">
                    <i class="bi bi-collection-play-fill me-1"></i>
                    <span class="d-none d-sm-inline">ปาร์ตี้</span>
                </a>
                <a href="settings.php" class="nav-link-custom <?= ($currentPage === 'settings.php') ? 'active' : ''; ?>">
                    <i class="bi bi-gear-fill me-1"></i>
                    <span class="d-none d-sm-inline">ตั้งค่า</span>
                </a>
                <button type="button" class="theme-switcher-btn ms-1" id="themeToggleBtn" title="สลับโหมดมืด/สว่าง" aria-label="Toggle Theme">
                    <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
                </button>
            </div>
        </div>
    </header>
    
    <!-- Main Content Wrapper -->
    <main class="flex-grow-1 py-4">
        <div class="container">
