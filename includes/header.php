<?php
require_once __DIR__ . '/functions.php';
$cart_count = getCartItemCount();
$categories = getCategories();
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title . ' - ' . SITE_NAME : SITE_NAME . ' - ' . SITE_SLOGAN ?></title>
    <meta name="description" content="<?= isset($page_description) ? $page_description : 'Mxd Market - Boutique en ligne de produits de bien-être et beauté au Sénégal. Maca, masques visage, bandes kinesiology.' ?>">
    <link rel="icon" href="<?= SITE_URL ?>/assets/images/logo.jpg" type="image/jpeg">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="top-bar-content">
                <div class="top-bar-left">
                    <span><i class="fas fa-phone"></i> <?= SITE_PHONE ?></span>
                    <span><i class="fas fa-envelope"></i> <?= SITE_EMAIL ?></span>
                </div>
                <div class="top-bar-right">
                    <span><i class="fas fa-truck"></i> Livraison rapide partout au Sénégal</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="<?= SITE_URL ?>/index.php">
                        <img src="<?= SITE_URL ?>/assets/images/logo.jpg" alt="<?= SITE_NAME ?>">
                    </a>
                </div>
                
                <nav class="main-nav" id="mainNav">
                    <ul>
                        <li><a href="<?= SITE_URL ?>/index.php" class="<?= $current_page == 'index' ? 'active' : '' ?>">Accueil</a></li>
                        <li class="has-dropdown">
                            <a href="<?= SITE_URL ?>/pages/shop.php" class="<?= $current_page == 'shop' ? 'active' : '' ?>">Boutique <i class="fas fa-chevron-down"></i></a>
                            <ul class="dropdown">
                                <li><a href="<?= SITE_URL ?>/pages/shop.php">Tous les produits</a></li>
                                <?php foreach ($categories as $cat): ?>
                                <li><a href="<?= SITE_URL ?>/pages/shop.php?category=<?= $cat['slug'] ?>"><?= htmlspecialchars($cat['name']) ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                        <li><a href="<?= SITE_URL ?>/pages/about.php" class="<?= $current_page == 'about' ? 'active' : '' ?>">À propos</a></li>
                        <li><a href="<?= SITE_URL ?>/pages/contact.php" class="<?= $current_page == 'contact' ? 'active' : '' ?>">Contact</a></li>
                    </ul>
                </nav>

                <div class="header-actions">
                    <a href="<?= SITE_URL ?>/pages/cart.php" class="cart-icon" title="Panier">
                        <i class="fas fa-shopping-bag"></i>
                        <?php if ($cart_count > 0): ?>
                        <span class="cart-badge"><?= $cart_count ?></span>
                        <?php endif; ?>
                    </a>
                    
                    <?php if (isLoggedIn()): ?>
                    <div class="user-menu">
                        <a href="#" class="user-icon" title="Mon compte"><i class="fas fa-user"></i></a>
                        <ul class="user-dropdown">
                            <li><a href="<?= SITE_URL ?>/pages/account.php"><i class="fas fa-user-circle"></i> Mon compte</a></li>
                            <li><a href="<?= SITE_URL ?>/pages/orders.php"><i class="fas fa-box"></i> Mes commandes</a></li>
                            <?php if (isAdmin()): ?>
                            <li><a href="<?= SITE_URL ?>/admin/index.php"><i class="fas fa-cog"></i> Administration</a></li>
                            <?php endif; ?>
                            <li><a href="<?= SITE_URL ?>/pages/logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
                        </ul>
                    </div>
                    <?php else: ?>
                    <a href="<?= SITE_URL ?>/pages/login.php" class="user-icon" title="Connexion"><i class="fas fa-user"></i></a>
                    <?php endif; ?>
                    
                    <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Menu">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Flash Messages -->
    <?php $flash = getFlashMessage(); if ($flash): ?>
    <div class="flash-message flash-<?= $flash['type'] ?>">
        <div class="container">
            <p><?= $flash['message'] ?></p>
            <button class="flash-close">&times;</button>
        </div>
    </div>
    <?php endif; ?>

    <main class="main-content">
