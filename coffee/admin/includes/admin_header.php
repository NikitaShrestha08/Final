<?php


require_once dirname(dirname(__DIR__)) . '/config/db.php';
require_once dirname(dirname(__DIR__)) . '/includes/functions.php';

initSession();


if (!isAdmin()) {
    redirect(WEB_ROOT . '/admin/login.php');
}

$adminUser = getCurrentUser();
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= isset($pageTitle) ? h($pageTitle) . ' | ' : '' ?>Admin -
        <?= SITE_NAME ?>
    </title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="<?= WEB_ROOT ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= WEB_ROOT ?>/assets/css/admin.css">
</head>

<body>
    <div class="admin-container">

        <aside class="admin-sidebar">
            <a href="<?= WEB_ROOT ?>/admin/index.php" class="admin-logo">
                <span class="logo-icon">☕</span>
                <span>
                    <?= SITE_NAME ?>
                </span>
            </a>

            <nav class="admin-nav">
                <div class="admin-nav-title">Main</div>
                <a href="<?= WEB_ROOT ?>/admin/index.php"
                    class="admin-nav-link <?= $currentPage === 'index' ? 'active' : '' ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="7"></rect>
                        <rect x="14" y="3" width="7" height="7"></rect>
                        <rect x="14" y="14" width="7" height="7"></rect>
                        <rect x="3" y="14" width="7" height="7"></rect>
                    </svg>
                    Dashboard
                </a>
                <a href="<?= WEB_ROOT ?>/admin/orders.php"
                    class="admin-nav-link <?= $currentPage === 'orders' ? 'active' : '' ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"></path>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <path d="M16 10a4 4 0 01-8 0"></path>
                    </svg>
                    Orders
                </a>
            </nav>

            <nav class="admin-nav">
                <div class="admin-nav-title">Catalog</div>
                <a href="<?= WEB_ROOT ?>/admin/products.php"
                    class="admin-nav-link <?= $currentPage === 'products' ? 'active' : '' ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"></path>
                        <line x1="7" y1="7" x2="7.01" y2="7"></line>
                    </svg>
                    Products
                </a>
                <a href="<?= WEB_ROOT ?>/admin/categories.php"
                    class="admin-nav-link <?= $currentPage === 'categories' ? 'active' : '' ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="8" y1="6" x2="21" y2="6"></line>
                        <line x1="8" y1="12" x2="21" y2="12"></line>
                        <line x1="8" y1="18" x2="21" y2="18"></line>
                        <line x1="3" y1="6" x2="3.01" y2="6"></line>
                        <line x1="3" y1="12" x2="3.01" y2="12"></line>
                        <line x1="3" y1="18" x2="3.01" y2="18"></line>
                    </svg>
                    Categories
                </a>
            </nav>

            <nav class="admin-nav">
                <div class="admin-nav-title">Quick Links</div>
                <a href="<?= WEB_ROOT ?>/public/index.php" class="admin-nav-link" target="_blank">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"></path>
                        <polyline points="15 3 21 3 21 9"></polyline>
                        <line x1="10" y1="14" x2="21" y2="3"></line>
                    </svg>
                    View Store
                </a>
            </nav>

            <div class="admin-user">
                <div class="admin-user-info">
                    <div class="admin-user-avatar">
                        <?= strtoupper(substr($adminUser['name'], 0, 1)) ?>
                    </div>
                    <div>
                        <div class="admin-user-name">
                            <?= h($adminUser['name']) ?>
                        </div>
                        <div class="admin-user-role">Administrator</div>
                    </div>
                </div>
                <a href="<?= WEB_ROOT ?>/api/auth.php?action=logout" class="btn btn-sm btn-secondary"
                    style="width: 100%;">
                    Logout
                </a>
            </div>
        </aside>


        <main class="admin-main">