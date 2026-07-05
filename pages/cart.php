<?php
$page_title = 'Panier';
require_once __DIR__ . '/../includes/functions.php';

// Traitement GET (fallback pour ajout au panier)
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'add') {
    $product_id = (int)$_GET['product_id'];
    $quantity = isset($_GET['quantity']) ? (int)$_GET['quantity'] : 1;
    if (addToCart($product_id, $quantity)) {
        setFlashMessage('success', 'Produit ajouté au panier !');
    }
    redirect(SITE_URL . '/pages/cart.php');
}

// Traitement des actions du panier
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $product_id = (int)$_POST['product_id'];
                $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
                if (addToCart($product_id, $quantity)) {
                    setFlashMessage('success', 'Produit ajouté au panier !');
                }
                break;
            case 'update':
                $product_id = (int)$_POST['product_id'];
                $quantity = (int)$_POST['quantity'];
                updateCartQuantity($product_id, $quantity);
                break;
            case 'remove':
                $product_id = (int)$_POST['product_id'];
                removeFromCart($product_id);
                setFlashMessage('success', 'Produit retiré du panier.');
                break;
            case 'clear':
                clearCart();
                setFlashMessage('success', 'Panier vidé.');
                break;
        }
    }
    
    // Si c'est un appel AJAX
    if (isset($_POST['ajax'])) {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'cart_count' => getCartItemCount(),
            'cart_total' => formatPrice(getCartTotal()),
            'shipping' => formatPrice(getShippingFee()),
            'grand_total' => formatPrice(getCartTotal() + getShippingFee())
        ]);
        exit;
    }
    
    redirect(SITE_URL . '/pages/cart.php');
}

require_once __DIR__ . '/../includes/header.php';
$cart = getCart();
$subtotal = getCartTotal();
$shipping = getShippingFee();
$total = $subtotal + $shipping;
?>

<!-- Breadcrumb -->
<section class="breadcrumb-section">
    <div class="container">
        <nav class="breadcrumb">
            <a href="<?= SITE_URL ?>/index.php">Accueil</a>
            <span>/</span>
            <span>Panier</span>
        </nav>
        <h1>Mon Panier</h1>
    </div>
</section>

<section class="cart-section">
    <div class="container">
        <?php if (empty($cart)): ?>
        <div class="empty-state">
            <i class="fas fa-shopping-bag"></i>
            <h3>Votre panier est vide</h3>
            <p>Découvrez nos produits et ajoutez-les à votre panier.</p>
            <a href="<?= SITE_URL ?>/pages/shop.php" class="btn btn-gold">Continuer mes achats</a>
        </div>
        <?php else: ?>
        <div class="cart-layout">
            <div class="cart-items">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Prix</th>
                            <th>Quantité</th>
                            <th>Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart as $item): ?>
                        <tr>
                            <td class="cart-product">
                                <img src="<?= SITE_URL ?>/assets/uploads/<?= $item['image'] ?>" alt="<?= htmlspecialchars($item['name']) ?>" onerror="this.src='<?= SITE_URL ?>/assets/images/placeholder.svg'">
                                <span><?= htmlspecialchars($item['name']) ?></span>
                            </td>
                            <td class="cart-price"><?= formatPrice($item['price']) ?></td>
                            <td class="cart-quantity">
                                <form method="POST" class="qty-form">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                    <div class="quantity-selector small">
                                        <button type="button" class="qty-btn minus" onclick="this.nextElementSibling.stepDown(); this.form.submit();">-</button>
                                        <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" max="99" onchange="this.form.submit()">
                                        <button type="button" class="qty-btn plus" onclick="this.previousElementSibling.stepUp(); this.form.submit();">+</button>
                                    </div>
                                </form>
                            </td>
                            <td class="cart-total"><?= formatPrice($item['price'] * $item['quantity']) ?></td>
                            <td class="cart-remove">
                                <form method="POST">
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                    <button type="submit" class="remove-btn" title="Supprimer"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <div class="cart-actions">
                    <a href="<?= SITE_URL ?>/pages/shop.php" class="btn btn-outline-dark">
                        <i class="fas fa-arrow-left"></i> Continuer mes achats
                    </a>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="action" value="clear">
                        <button type="submit" class="btn btn-outline-dark">
                            <i class="fas fa-trash"></i> Vider le panier
                        </button>
                    </form>
                </div>
            </div>

            <div class="cart-summary">
                <h3>Résumé de la commande</h3>
                <div class="summary-row">
                    <span>Sous-total</span>
                    <span><?= formatPrice($subtotal) ?></span>
                </div>
                <div class="summary-row">
                    <span>Livraison</span>
                    <span><?= $shipping > 0 ? formatPrice($shipping) : '<span class="free-shipping">Gratuite</span>' ?></span>
                </div>
                <?php if ($subtotal < FREE_SHIPPING_THRESHOLD): ?>
                <div class="shipping-notice">
                    <i class="fas fa-info-circle"></i>
                    Plus que <?= formatPrice(FREE_SHIPPING_THRESHOLD - $subtotal) ?> pour la livraison gratuite !
                </div>
                <?php endif; ?>
                <div class="summary-row total">
                    <span>Total</span>
                    <span><?= formatPrice($total) ?></span>
                </div>
                <a href="<?= SITE_URL ?>/pages/checkout.php" class="btn btn-gold btn-block">
                    Passer la commande <i class="fas fa-arrow-right"></i>
                </a>
                <div class="payment-methods-summary">
                    <p>Paiement sécurisé par :</p>
                    <div class="payment-icons">
                        <span class="payment-badge wave">Wave</span>
                        <span class="payment-badge om">Orange Money</span>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
