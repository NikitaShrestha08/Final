<?php


require_once dirname(__DIR__) . '/config/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';

initSession();
$currentUser = getCurrentUser();
$cartCount = isLoggedIn() ? getCartCount(getCurrentUserId()) : 0;


$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? h($pageTitle) . ' | ' : '' ?><?= SITE_NAME ?></title>
    <meta name="description"
        content="<?= isset($pageDescription) ? h($pageDescription) : 'Premium coffee and beverages crafted with passion' ?>">


    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">


    <link rel="stylesheet" href="<?= WEB_ROOT ?>/assets/css/style.css?v=1.1">


    <link rel="icon" type="image/png" href="<?= WEB_ROOT ?>/assets/images/favicon.png">
</head>

<body>

    <div data-auth-status="<?= isLoggedIn() ? 'true' : 'false' ?>" style="display:none;"></div>


    <header class="header">
        <div class="container">
            <div class="header-inner">

                <a href="<?= WEB_ROOT ?>/public/index.php" class="logo">
                    <span class="logo-icon">☕</span>
                    <span><?= SITE_NAME ?></span>
                </a>


                <nav class="nav">
                    <ul class="nav-links">
                        <li>
                            <a href="<?= WEB_ROOT ?>/public/index.php"
                                class="nav-link <?= $currentPage === 'index' ? 'active' : '' ?>">Home</a>
                        </li>
                        <li>
                            <a href="<?= WEB_ROOT ?>/public/menu.php"
                                class="nav-link <?= $currentPage === 'menu' ? 'active' : '' ?>">Menu</a>
                        </li>
                        <?php if (isLoggedIn()): ?>
                            <li>
                                <a href="<?= WEB_ROOT ?>/public/orders.php"
                                    class="nav-link <?= $currentPage === 'orders' ? 'active' : '' ?>">My Orders</a>
                            </li>
                        <?php endif; ?>
                        <li>
                            <a href="<?= WEB_ROOT ?>/public/contact.php"
                                class="nav-link <?= $currentPage === 'contact' ? 'active' : '' ?>">Contact Us</a>
                        </li>
                    </ul>


                    <div class="nav-actions">
                        <?php if (isLoggedIn()): ?>

                            <a href="<?= WEB_ROOT ?>/public/cart.php" class="cart-icon" title="Shopping Cart">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <circle cx="9" cy="21" r="1"></circle>
                                    <circle cx="20" cy="21" r="1"></circle>
                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                </svg>
                                <?php if ($cartCount > 0): ?>
                                    <span class="cart-count"><?= $cartCount ?></span>
                                <?php endif; ?>
                            </a>


                            <div class="profile-dropdown">
                                <button class="profile-trigger">
                                    <span
                                        class="profile-avatar"><?= strtoupper(substr($currentUser['name'], 0, 1)) ?></span>
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </button>
                                <div class="profile-menu">
                                    <div class="profile-menu-item" style="border-bottom: 1px solid #eee; cursor: default;">
                                        <strong><?= h($currentUser['name']) ?></strong>
                                        <div style="font-size: 0.8rem; color: #666;"><?= h($currentUser['email']) ?></div>
                                    </div>
                                    <a href="<?= WEB_ROOT ?>/public/orders.php" class="profile-menu-item">My Orders</a>
                                    <a href="<?= WEB_ROOT ?>/api/auth.php?action=logout"
                                        class="profile-menu-item">Logout</a>
                                </div>
                            </div>
                        <?php else: ?>

                            <div class="guest-nav">
                                <button class="btn btn-primary" data-auth-trigger>Sign In</button>
                            </div>
                        <?php endif; ?>
                    </div>
                </nav>


                <button class="menu-toggle" aria-label="Toggle Menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </header>


    <main>