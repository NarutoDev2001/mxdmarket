<?php
$page_title = 'À propos';
require_once __DIR__ . '/../includes/header.php';
?>

<!-- Breadcrumb -->
<section class="breadcrumb-section">
    <div class="container">
        <nav class="breadcrumb">
            <a href="<?= SITE_URL ?>/index.php">Accueil</a>
            <span>/</span>
            <span>À propos</span>
        </nav>
        <h1>À propos de nous</h1>
    </div>
</section>

<!-- About Section -->
<section class="about-section">
    <div class="container">
        <div class="about-intro">
            <div class="about-text">
                <h2>Bienvenue chez <span class="gold-text">Mxd Market</span></h2>
                <p class="lead">Votre boutique en ligne de confiance pour les produits de bien-être et de beauté au Sénégal.</p>
                <p>Mxd Market est née de la volonté d'offrir aux Sénégalais et Sénégalaises des produits de qualité pour prendre soin d'eux au quotidien. Nous croyons que le bien-être et la beauté ne sont pas un luxe, mais un droit pour tous.</p>
                <p>Notre équipe sélectionne rigoureusement chaque produit pour vous garantir efficacité, qualité et sécurité. De la maca bio pour votre énergie aux masques premium pour votre visage, en passant par les bandes kinesiology pour votre récupération sportive, nous couvrons tous vos besoins.</p>
            </div>
            <div class="about-image">
                <img src="<?= SITE_URL ?>/assets/images/logo.jpg" alt="Mxd Market" class="about-logo-img">
            </div>
        </div>

        <!-- Valeurs -->
        <div class="values-section">
            <div class="section-header">
                <h2>Nos <span class="gold-text">Valeurs</span></h2>
            </div>
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-gem"></i>
                    </div>
                    <h3>Qualité</h3>
                    <p>Nous ne proposons que des produits soigneusement sélectionnés et testés pour leur efficacité.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>
                    <h3>Accessibilité</h3>
                    <p>Des prix justes pour rendre le bien-être et la beauté accessibles à tous.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3>Naturel</h3>
                    <p>Nous privilégions les produits naturels et biologiques respectueux de votre corps.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Proximité</h3>
                    <p>Un service client réactif et une livraison rapide partout au Sénégal.</p>
                </div>
            </div>
        </div>

        <!-- Chiffres -->
        <div class="stats-section">
            <div class="stat-item">
                <span class="stat-number">500+</span>
                <span class="stat-label">Clients satisfaits</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">50+</span>
                <span class="stat-label">Produits de qualité</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">14</span>
                <span class="stat-label">Régions livrées</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">24/7</span>
                <span class="stat-label">Support client</span>
            </div>
        </div>

        <!-- Engagement -->
        <div class="commitment-section">
            <h2>Notre <span class="gold-text">Engagement</span></h2>
            <div class="commitment-grid">
                <div class="commitment-item">
                    <i class="fas fa-truck"></i>
                    <h4>Livraison Rapide</h4>
                    <p>Nous assurons une livraison rapide dans les 2 à 5 jours ouvrables partout au Sénégal. Livraison gratuite à partir de <?= formatPrice(FREE_SHIPPING_THRESHOLD) ?>.</p>
                </div>
                <div class="commitment-item">
                    <i class="fas fa-undo"></i>
                    <h4>Satisfait ou Remboursé</h4>
                    <p>Si un produit ne vous convient pas, vous disposez de 7 jours pour nous le retourner et être remboursé.</p>
                </div>
                <div class="commitment-item">
                    <i class="fas fa-shield-alt"></i>
                    <h4>Paiement Sécurisé</h4>
                    <p>Payez en toute sécurité avec Wave ou Orange Money. Vos données sont protégées.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
