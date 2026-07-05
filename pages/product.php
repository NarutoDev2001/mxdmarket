<?php
require_once __DIR__ . '/../includes/functions.php';

$slug = isset($_GET['slug']) ? sanitize($_GET['slug']) : '';
$product = getProductBySlug($slug);

if (!$product) {
    header('HTTP/1.0 404 Not Found');
    $page_title = 'Produit non trouvé';
    require_once __DIR__ . '/../includes/header.php';
    echo '<section class="error-section"><div class="container"><h1>Produit non trouvé</h1><p>Le produit que vous recherchez n\'existe pas.</p><a href="' . SITE_URL . '/pages/shop.php" class="btn btn-gold">Retour à la boutique</a></div></section>';
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

$page_title = $product['name'];
$page_description = $product['short_description'];
$related_products = getRelatedProducts($product['id'], $product['category_id']);

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Breadcrumb -->
<section class="breadcrumb-section">
    <div class="container">
        <nav class="breadcrumb">
            <a href="<?= SITE_URL ?>/index.php">Accueil</a>
            <span>/</span>
            <a href="<?= SITE_URL ?>/pages/shop.php">Boutique</a>
            <span>/</span>
            <span><?= htmlspecialchars($product['name']) ?></span>
        </nav>
    </div>
</section>

<!-- Détail Produit -->
<section class="product-detail-section">
    <div class="container">
        <div class="product-detail">
            <div class="product-gallery">
                <div class="main-image">
                    <img src="<?= SITE_URL ?>/assets/uploads/<?= $product['image'] ?>" alt="<?= htmlspecialchars($product['name']) ?>" id="mainProductImage" onerror="this.src='<?= SITE_URL ?>/assets/images/placeholder.svg'">
                    <?php if ($product['old_price']): ?>
                    <span class="product-badge">-<?= round((($product['old_price'] - $product['price']) / $product['old_price']) * 100) ?>%</span>
                    <?php endif; ?>
                </div>
                <?php if ($product['image2'] || $product['image3']): ?>
                <div class="thumbnail-images">
                    <img src="<?= SITE_URL ?>/assets/uploads/<?= $product['image'] ?>" alt="" class="thumbnail active" onclick="changeImage(this)" onerror="this.style.display='none'">
                    <?php if ($product['image2']): ?>
                    <img src="<?= SITE_URL ?>/assets/uploads/<?= $product['image2'] ?>" alt="" class="thumbnail" onclick="changeImage(this)" onerror="this.style.display='none'">
                    <?php endif; ?>
                    <?php if ($product['image3']): ?>
                    <img src="<?= SITE_URL ?>/assets/uploads/<?= $product['image3'] ?>" alt="" class="thumbnail" onclick="changeImage(this)" onerror="this.style.display='none'">
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>

            <div class="product-info-detail">
                <span class="product-category-tag"><?= htmlspecialchars($product['category_name']) ?></span>
                <h1><?= htmlspecialchars($product['name']) ?></h1>
                
                <div class="product-price-detail">
                    <span class="current-price"><?= formatPrice($product['price']) ?></span>
                    <?php if ($product['old_price']): ?>
                    <span class="old-price"><?= formatPrice($product['old_price']) ?></span>
                    <span class="discount-tag">Économisez <?= formatPrice($product['old_price'] - $product['price']) ?></span>
                    <?php endif; ?>
                </div>

                <p class="product-short-desc"><?= htmlspecialchars($product['short_description']) ?></p>

                <div class="product-stock">
                    <?php if ($product['stock'] > 0): ?>
                    <span class="in-stock"><i class="fas fa-check-circle"></i> En stock (<?= $product['stock'] ?> disponibles)</span>
                    <?php else: ?>
                    <span class="out-of-stock"><i class="fas fa-times-circle"></i> Rupture de stock</span>
                    <?php endif; ?>
                </div>

                <?php if ($product['stock'] > 0): ?>
                <div class="product-actions">
                    <div class="quantity-selector">
                        <button class="qty-btn minus" id="qtyMinus">-</button>
                        <input type="number" id="productQty" value="1" min="1" max="<?= $product['stock'] ?>">
                        <button class="qty-btn plus" id="qtyPlus">+</button>
                    </div>
                    <button class="btn btn-gold btn-lg add-to-cart-detail" data-id="<?= $product['id'] ?>">
                        <i class="fas fa-shopping-bag"></i> Ajouter au panier
                    </button>
                </div>
                <?php endif; ?>

                <div class="product-meta">
                    <div class="meta-item">
                        <i class="fas fa-truck"></i>
                        <span>Livraison rapide partout au Sénégal</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-shield-alt"></i>
                        <span>Paiement sécurisé Wave & Orange Money</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-undo"></i>
                        <span>Satisfait ou remboursé sous 7 jours</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Description complète -->
        <div class="product-tabs">
            <div class="tabs-header">
                <button class="tab-btn active" data-tab="description">Description</button>
                <button class="tab-btn" data-tab="shipping">Livraison</button>
            </div>
            <div class="tabs-content">
                <div class="tab-panel active" id="description">
                    <div class="description-content">
                        <?= nl2br(htmlspecialchars($product['description'])) ?>
                    </div>
                </div>
                <div class="tab-panel" id="shipping">
                    <h3>Informations de livraison</h3>
                    <ul>
                        <li>Livraison sous 2-5 jours ouvrables</li>
                        <li>Frais de livraison : <?= formatPrice(SHIPPING_FEE) ?></li>
                        <li>Livraison gratuite à partir de <?= formatPrice(FREE_SHIPPING_THRESHOLD) ?></li>
                        <li>Livraison disponible dans toutes les régions du Sénégal</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Produits similaires -->
<?php if (!empty($related_products)): ?>
<section class="related-section">
    <div class="container">
        <div class="section-header">
            <h2>Produits <span class="gold-text">Similaires</span></h2>
        </div>
        <div class="products-grid">
            <?php foreach ($related_products as $rp): ?>
            <div class="product-card">
                <?php if ($rp['old_price']): ?>
                <span class="product-badge">-<?= round((($rp['old_price'] - $rp['price']) / $rp['old_price']) * 100) ?>%</span>
                <?php endif; ?>
                <div class="product-image">
                    <img src="<?= SITE_URL ?>/assets/uploads/<?= $rp['image'] ?>" alt="<?= htmlspecialchars($rp['name']) ?>" onerror="this.src='<?= SITE_URL ?>/assets/images/placeholder.svg'">
                    <div class="product-overlay">
                        <a href="<?= SITE_URL ?>/pages/product.php?slug=<?= $rp['slug'] ?>" class="btn-icon"><i class="fas fa-eye"></i></a>
                        <button class="btn-icon add-to-cart-btn" data-id="<?= $rp['id'] ?>"><i class="fas fa-shopping-bag"></i></button>
                    </div>
                </div>
                <div class="product-info">
                    <h3><a href="<?= SITE_URL ?>/pages/product.php?slug=<?= $rp['slug'] ?>"><?= htmlspecialchars($rp['name']) ?></a></h3>
                    <div class="product-price">
                        <span class="current-price"><?= formatPrice($rp['price']) ?></span>
                        <?php if ($rp['old_price']): ?>
                        <span class="old-price"><?= formatPrice($rp['old_price']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<script>
function changeImage(thumb) {
    document.getElementById('mainProductImage').src = thumb.src;
    document.querySelectorAll('.thumbnail').forEach(t => t.classList.remove('active'));
    thumb.classList.add('active');
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
