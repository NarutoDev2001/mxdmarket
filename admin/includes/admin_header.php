<?php
require_once __DIR__ . '/../../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect(SITE_URL . '/pages/login.php');
}

$admin_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title . ' - Admin' : 'Administration' ?> | <?= SITE_NAME ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/admin.css">
</head>
<body class="admin-body">
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="sidebar-header">
                <img src="<?= SITE_URL ?>/assets/images/logo.jpg" alt="<?= SITE_NAME ?>" class="admin-logo">
                <span class="admin-brand">Admin</span>
            </div>
            <nav class="sidebar-nav">
                <a href="<?= SITE_URL ?>/admin/index.php" class="<?= $admin_page == 'index' ? 'active' : '' ?>">
                    <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
                </a>
                <a href="<?= SITE_URL ?>/admin/products.php" class="<?= $admin_page == 'products' || $admin_page == 'product_form' ? 'active' : '' ?>">
                    <i class="fas fa-box"></i> <span>Produits</span>
                </a>
                <a href="<?= SITE_URL ?>/admin/categories.php" class="<?= $admin_page == 'categories' ? 'active' : '' ?>">
                    <i class="fas fa-tags"></i> <span>Catégories</span>
                </a>
                <a href="<?= SITE_URL ?>/admin/orders.php" class="<?= $admin_page == 'orders' || $admin_page == 'order_detail' ? 'active' : '' ?>">
                    <i class="fas fa-shopping-cart"></i> <span>Commandes</span>
                </a>
                <a href="<?= SITE_URL ?>/admin/customers.php" class="<?= $admin_page == 'customers' ? 'active' : '' ?>">
                    <i class="fas fa-users"></i> <span>Clients</span>
                </a>
                <div class="sidebar-divider"></div>
                <a href="<?= SITE_URL ?>/index.php" target="_blank">
                    <i class="fas fa-external-link-alt"></i> <span>Voir le site</span>
                </a>
                <a href="<?= SITE_URL ?>/pages/logout.php">
                    <i class="fas fa-sign-out-alt"></i> <span>Déconnexion</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="admin-main">
            <header class="admin-topbar">
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="topbar-right">
                    <span class="admin-user">
                        <i class="fas fa-user-circle"></i> <?= $_SESSION['user_name'] ?>
                    </span>
                </div>
            </header>
            
            <div class="admin-content">
                <?php $flash = getFlashMessage(); if ($flash): ?>
                <div class="alert alert-<?= $flash['type'] ?>">
                    <?= $flash['message'] ?>
                    <button class="alert-close">&times;</button>
                </div>
                <?php endif; ?>
