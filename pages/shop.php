<?php
$page_title = 'Boutique';
require_once __DIR__ . '/../includes/header.php';

// Filtrage par catégorie
$category_slug = isset($_GET['category']) ? sanitize($_GET['category']) : null;
$current_category = null;
$category_id = null;

if ($category_slug) {
    $current_category = getCategoryBySlug($category_slug);
    if ($current_category) {
        $category_id = $current_category['id'];
        $page_title = $current_category['name'];
    }
}

// Pagination
$per_page = 9;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $per_page;
$total_products = getProductCount($category_id);
$total_pages = ceil($total_products / $per_page);

$products = getProducts($per_page, $offset, $category_id);
?>

<!-- Breadcrumb -->
<section class="breadcrumb-section">
    <div class="container">
        <nav class="breadcrumb">
            <a href="<?= SITE_URL ?>/index.php">Accueil</a>
            <span>/</span>
            <a href="<?= SITE_URL ?>/pages/shop.php">Boutique</a>
            <?php if ($current_category): ?>
            <span>/</span>
            <span><?= htmlspecialchars($current_category['name']) ?></span>
            <?php endif; ?>
        </nav>
        <h1><?= $current_category ? htmlspecialchars($current_category['name']) : 'Notre Boutique' ?></h1>
    </div>
</section>

<section class="shop-section">
    <div class="container">
        <div class="shop-layout">
            <!-- Sidebar Filtres -->
            <aside class="shop-sidebar">
                <div class="sidebar-widget">
                    <h3>Catégories</h3>
                    <ul class="category-list">
                        <li>
                            <a href="<?= SITE_URL ?>/pages/shop.php" class="<?= !$category_slug ? 'active' : '' ?>">
                                Tous les produits
                                <span>(<?= getProductCount() ?>)</span>
                            </a>
                        </li>
                        <?php foreach ($categories as $cat): ?>
                        <li>
                            <a href="<?= SITE_URL ?>/pages/shop.php?category=<?= $cat['slug'] ?>" class="<?= $category_slug == $cat['slug'] ? 'active' : '' ?>">
                                <?= htmlspecialchars($cat['name']) ?>
                                <span>(<?= getProductCount($cat['id']) ?>)</span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <div class="sidebar-widget">
                    <h3>Livraison</h3>
                    <p class="sidebar-info"><i class="fas fa-truck"></i> Livraison gratuite à partir de <?= formatPrice(FREE_SHIPPING_THRESHOLD) ?></p>
                    <p class="sidebar-info"><i class="fas fa-map-marker-alt"></i> Partout au Sénégal</p>
                </div>
            </aside>

            <!-- Grille Produits -->
            <div class="shop-content">
                <div class="shop-toolbar">
                    <p class="results-count"><?= $total_products ?> produit<?= $total_products > 1 ? 's' : '' ?> trouvé<?= $total_products > 1 ? 's' : '' ?></p>
                    <select id="sortProducts" class="sort-select">
                        <option value="newest">Plus récents</option>
                        <option value="price-asc">Prix croissant</option>
                        <option value="price-desc">Prix décroissant</option>
                        <option value="name">Nom A-Z</option>
                    </select>
                </div>

                <?php if (empty($products)): ?>
                <div class="empty-state">
                    <i class="fas fa-box-open"></i>
                    <h3>Aucun produit trouvé</h3>
                    <p>Essayez une autre catégorie ou revenez plus tard.</p>
                    <a href="<?= SITE_URL ?>/pages/shop.php" class="btn btn-gold">Voir tous les produits</a>
                </div>
                <?php else: ?>
                <div class="products-grid">
                    <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <?php if ($product['old_price']): ?>
                        <span class="product-badge">-<?= round((($product['old_price'] - $product['price']) / $product['old_price']) * 100) ?>%</span>
                        <?php endif; ?>
                        <div class="product-image">
                            <img src="<?= SITE_URL ?>/assets/uploads/<?= $product['image'] ?>" alt="<?= htmlspecialchars($product['name']) ?>" onerror="this.src='<?= SITE_URL ?>/assets/images/placeholder.svg'">
                            <div class="product-overlay">
                                <a href="<?= SITE_URL ?>/pages/product.php?slug=<?= $product['slug'] ?>" class="btn-icon" title="Voir"><i class="fas fa-eye"></i></a>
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

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                    <a href="?<?= $category_slug ? 'category=' . $category_slug . '&' : '' ?>page=<?= $page - 1 ?>" class="page-link"><i class="fas fa-chevron-left"></i></a>
                    <?php endif; ?>
                    
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?<?= $category_slug ? 'category=' . $category_slug . '&' : '' ?>page=<?= $i ?>" class="page-link <?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
                    <?php endfor; ?>
                    
                    <?php if ($page < $total_pages): ?>
                    <a href="?<?= $category_slug ? 'category=' . $category_slug . '&' : '' ?>page=<?= $page + 1 ?>" class="page-link"><i class="fas fa-chevron-right"></i></a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
