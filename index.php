<?php
$page_title = 'Accueil';
require_once __DIR__ . '/includes/header.php';

$featured_products = getProducts(6, 0, null, true);
$all_categories = getCategories();
?>

<!-- Hero Slider -->
<section class="hero-slider">
    <div class="slider-container" id="heroSlider">
        <div class="slide active" style="background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);">
            <div class="container">
                <div class="slide-content">
                    <span class="slide-tag">Nouveauté</span>
                    <h1>Boostez votre <span class="gold-text">Énergie</span> naturellement</h1>
                    <p>Découvrez notre gamme de Maca bio pour une vitalité au quotidien</p>
                    <a href="<?= SITE_URL ?>/pages/shop.php?category=energie-vitalite" class="btn btn-gold">Découvrir</a>
                </div>
            </div>
        </div>
        <div class="slide" style="background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);">
            <div class="container">
                <div class="slide-content">
                    <span class="slide-tag">Best-seller</span>
                    <h1>Sublimez votre <span class="gold-text">Visage</span></h1>
                    <p>Masques premium pour une peau éclatante et affinée</p>
                    <a href="<?= SITE_URL ?>/pages/shop.php?category=soins-visage" class="btn btn-gold">Voir les soins</a>
                </div>
            </div>
        </div>
        <div class="slide" style="background: linear-gradient(135deg, #0d0d0d 0%, #1a1a1a 100%);">
            <div class="container">
                <div class="slide-content">
                    <span class="slide-tag">Performance</span>
                    <h1>Récupération <span class="gold-text">Optimale</span></h1>
                    <p>Bandes kinesiology professionnelles pour sportifs exigeants</p>
                    <a href="<?= SITE_URL ?>/pages/shop.php?category=sport-recuperation" class="btn btn-gold">Explorer</a>
                </div>
            </div>
        </div>
    </div>
    <div class="slider-controls">
        <button class="slider-btn prev" id="sliderPrev"><i class="fas fa-chevron-left"></i></button>
        <div class="slider-dots" id="sliderDots"></div>
        <button class="slider-btn next" id="sliderNext"><i class="fas fa-chevron-right"></i></button>
    </div>
</section>

<!-- Avantages -->
<section class="features-section">
    <div class="container">
        <div class="features-grid">
            <div class="feature-item">
                <i class="fas fa-truck"></i>
                <h3>Livraison Rapide</h3>
                <p>Partout au Sénégal</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-shield-alt"></i>
                <h3>Paiement Sécurisé</h3>
                <p>Wave & Orange Money</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-star"></i>
                <h3>Qualité Premium</h3>
                <p>Produits sélectionnés</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-headset"></i>
                <h3>Support 24/7</h3>
                <p>À votre écoute</p>
            </div>
        </div>
    </div>
</section>

<!-- Catégories -->
<section class="categories-section">
    <div class="container">
        <div class="section-header">
            <h2>Nos <span class="gold-text">Catégories</span></h2>
            <p>Explorez notre sélection de produits de qualité</p>
        </div>
        <div class="categories-grid">
            <?php foreach ($all_categories as $cat): ?>
            <a href="<?= SITE_URL ?>/pages/shop.php?category=<?= $cat['slug'] ?>" class="category-card">
                <div class="category-icon">
                    <?php if ($cat['slug'] == 'energie-vitalite'): ?>
                    <i class="fas fa-bolt"></i>
                    <?php elseif ($cat['slug'] == 'soins-visage'): ?>
                    <i class="fas fa-spa"></i>
                    <?php else: ?>
                    <i class="fas fa-running"></i>
                    <?php endif; ?>
                </div>
                <h3><?= htmlspecialchars($cat['name']) ?></h3>
                <p><?= htmlspecialchars($cat['description']) ?></p>
                <span class="category-link">Voir les produits <i class="fas fa-arrow-right"></i></span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Produits Vedettes -->
<section class="featured-section">
    <div class="container">
        <div class="section-header">
            <h2>Produits <span class="gold-text">Vedettes</span></h2>
            <p>Les favoris de nos clients</p>
        </div>
        <div class="products-grid">
            <?php foreach ($featured_products as $product): ?>
            <div class="product-card">
                <?php if ($product['old_price']): ?>
                <span class="product-badge">-<?= round((($product['old_price'] - $product['price']) / $product['old_price']) * 100) ?>%</span>
                <?php endif; ?>
                <div class="product-image">
                    <img src="<?= SITE_URL ?>/assets/uploads/<?= $product['image'] ?>" alt="<?= htmlspecialchars($product['name']) ?>" onerror="this.src='<?= SITE_URL ?>/assets/images/placeholder.svg'">
                    <div class="product-overlay">
                        <a href="<?= SITE_URL ?>/pages/product.php?slug=<?= $product['slug'] ?>" class="btn-icon" title="Voir le produit"><i class="fas fa-eye"></i></a>
                        <button class="btn-icon add-to-cart-btn" data-id="<?= $product['id'] ?>" title="Ajouter au panier"><i class="fas fa-shopping-bag"></i></button>
                    </div>
                </div>
                <div class="product-info">
                    <span class="product-category"><?= htmlspecialchars($product['category_name']) ?></span>
                    <h3><a href="<?= SITE_URL ?>/pages/product.php?slug=<?= $product['slug'] ?>"><?= htmlspecialchars($product['name']) ?></a></h3>
                    <div class="product-price">
                        <span class="current-price"><?= formatPrice($product['price']) ?></span>
                        <?php if ($product['old_price']): ?>
                        <span class="old-price"><?= formatPrice($product['old_price']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="section-footer">
            <a href="<?= SITE_URL ?>/pages/shop.php" class="btn btn-outline-gold">Voir tous les produits</a>
        </div>
    </div>
</section>

<!-- Bannière promo -->
<section class="promo-banner">
    <div class="container">
        <div class="promo-content">
            <h2>Livraison <span class="gold-text">Gratuite</span></h2>
            <p>Pour toute commande supérieure à <?= formatPrice(FREE_SHIPPING_THRESHOLD) ?></p>
            <a href="<?= SITE_URL ?>/pages/shop.php" class="btn btn-white">Commander maintenant</a>
        </div>
    </div>
</section>

<!-- Newsletter -->
<section class="newsletter-section">
    <div class="container">
        <div class="newsletter-content">
            <h2>Restez <span class="gold-text">Informé</span></h2>
            <p>Inscrivez-vous pour recevoir nos offres exclusives et nouveautés</p>
            <form class="newsletter-form" id="newsletterForm">
                <input type="email" placeholder="Votre adresse email" required>
                <button type="submit" class="btn btn-gold">S'inscrire</button>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
