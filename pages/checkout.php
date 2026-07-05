<?php
$page_title = 'Commander';
require_once __DIR__ . '/../includes/functions.php';

$cart = getCart();
if (empty($cart)) {
    redirect(SITE_URL . '/pages/cart.php');
}

$errors = [];
$old_data = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérification CSRF
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Token de sécurité invalide. Veuillez réessayer.';
    }
    
    // Validation
    $first_name = sanitize($_POST['first_name'] ?? '');
    $last_name = sanitize($_POST['last_name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $city = sanitize($_POST['city'] ?? '');
    $notes = sanitize($_POST['notes'] ?? '');
    $payment_method = sanitize($_POST['payment_method'] ?? '');
    
    $old_data = $_POST;
    
    if (empty($first_name)) $errors[] = 'Le prénom est requis.';
    if (empty($last_name)) $errors[] = 'Le nom est requis.';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email invalide.';
    if (empty($phone)) $errors[] = 'Le téléphone est requis.';
    if (empty($address)) $errors[] = 'L\'adresse est requise.';
    if (empty($city)) $errors[] = 'La ville est requise.';
    if (!in_array($payment_method, ['wave', 'orange_money'])) $errors[] = 'Méthode de paiement invalide.';
    
    if (empty($errors)) {
        $order_data = [
            'first_name' => $first_name,
            'last_name' => $last_name,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
            'city' => $city,
            'notes' => $notes,
            'payment_method' => $payment_method
        ];
        
        $order = createOrder($order_data);
        
        if ($order) {
            ensurePaymentRecord($order['id'], $payment_method, $order['total']);
            
            // Vider le panier
            clearCart();
            
            // Rediriger vers la page de paiement
            $_SESSION['pending_order'] = $order;
            
            if ($payment_method === 'wave') {
                redirect(SITE_URL . '/payments/wave_pay.php?order_id=' . $order['id']);
            } else {
                redirect(SITE_URL . '/payments/om_pay.php?order_id=' . $order['id']);
            }
        } else {
            $errors[] = 'Erreur lors de la création de la commande. Veuillez réessayer.';
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
$subtotal = getCartTotal();
$shipping = getShippingFee();
$total = $subtotal + $shipping;

// Pré-remplir si connecté
$user = null;
if (isLoggedIn()) {
    $user = getUserById($_SESSION['user_id']);
}
?>

<!-- Breadcrumb -->
<section class="breadcrumb-section">
    <div class="container">
        <nav class="breadcrumb">
            <a href="<?= SITE_URL ?>/index.php">Accueil</a>
            <span>/</span>
            <a href="<?= SITE_URL ?>/pages/cart.php">Panier</a>
            <span>/</span>
            <span>Commander</span>
        </nav>
        <h1>Finaliser la commande</h1>
    </div>
</section>

<section class="checkout-section">
    <div class="container">
        <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $error): ?>
                <li><?= $error ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <form method="POST" class="checkout-form" id="checkoutForm">
            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
            
            <div class="checkout-layout">
                <div class="checkout-info">
                    <h2>Informations de livraison</h2>
                    
                    <?php if (!isLoggedIn()): ?>
                    <p class="login-notice">
                        <a href="<?= SITE_URL ?>/pages/login.php?redirect=checkout">Connectez-vous</a> pour pré-remplir vos informations.
                    </p>
                    <?php endif; ?>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="first_name">Prénom *</label>
                            <input type="text" id="first_name" name="first_name" value="<?= htmlspecialchars($old_data['first_name'] ?? $user['first_name'] ?? '') ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="last_name">Nom *</label>
                            <input type="text" id="last_name" name="last_name" value="<?= htmlspecialchars($old_data['last_name'] ?? $user['last_name'] ?? '') ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" value="<?= htmlspecialchars($old_data['email'] ?? $user['email'] ?? '') ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Téléphone *</label>
                            <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($old_data['phone'] ?? $user['phone'] ?? '') ?>" placeholder="+221 7X XXX XX XX" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Adresse complète *</label>
                        <textarea id="address" name="address" rows="3" required><?= htmlspecialchars($old_data['address'] ?? $user['address'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="city">Ville *</label>
                        <select id="city" name="city" required>
                            <option value="">Sélectionnez votre ville</option>
                            <?php 
                            $cities = ['Dakar', 'Thiès', 'Saint-Louis', 'Kaolack', 'Ziguinchor', 'Tambacounda', 'Louga', 'Fatick', 'Kolda', 'Matam', 'Kaffrine', 'Kédougou', 'Sédhiou', 'Diourbel'];
                            foreach ($cities as $c): 
                                $selected = (($old_data['city'] ?? $user['city'] ?? '') == $c) ? 'selected' : '';
                            ?>
                            <option value="<?= $c ?>" <?= $selected ?>><?= $c ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="notes">Notes (optionnel)</label>
                        <textarea id="notes" name="notes" rows="2" placeholder="Instructions spéciales pour la livraison..."><?= htmlspecialchars($old_data['notes'] ?? '') ?></textarea>
                    </div>

                    <h2>Méthode de paiement</h2>
                    <div class="payment-options">
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="wave" <?= ($old_data['payment_method'] ?? '') == 'wave' ? 'checked' : '' ?> required>
                            <div class="payment-option-content">
                                <div class="payment-option-header">
                                    <span class="payment-badge wave">Wave</span>
                                    <span class="payment-name">Payer avec Wave</span>
                                </div>
                                <p>Paiement instantané via votre compte Wave</p>
                            </div>
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="orange_money" <?= ($old_data['payment_method'] ?? '') == 'orange_money' ? 'checked' : '' ?>>
                            <div class="payment-option-content">
                                <div class="payment-option-header">
                                    <span class="payment-badge om">Orange Money</span>
                                    <span class="payment-name">Payer avec Orange Money</span>
                                </div>
                                <p>Paiement sécurisé via Orange Money</p>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="checkout-summary">
                    <h2>Votre commande</h2>
                    <div class="order-summary">
                        <?php foreach ($cart as $item): ?>
                        <div class="order-item">
                            <img src="<?= SITE_URL ?>/assets/uploads/<?= $item['image'] ?>" alt="" onerror="this.src='<?= SITE_URL ?>/assets/images/placeholder.svg'">
                            <div class="order-item-info">
                                <span class="item-name"><?= htmlspecialchars($item['name']) ?></span>
                                <span class="item-qty">x<?= $item['quantity'] ?></span>
                            </div>
                            <span class="item-total"><?= formatPrice($item['price'] * $item['quantity']) ?></span>
                        </div>
                        <?php endforeach; ?>
                        
                        <div class="summary-divider"></div>
                        
                        <div class="summary-row">
                            <span>Sous-total</span>
                            <span><?= formatPrice($subtotal) ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Livraison</span>
                            <span><?= $shipping > 0 ? formatPrice($shipping) : 'Gratuite' ?></span>
                        </div>
                        <div class="summary-row total">
                            <span>Total</span>
                            <span><?= formatPrice($total) ?></span>
                        </div>
                        
                        <button type="submit" class="btn btn-gold btn-block btn-lg">
                            Confirmer et payer <?= formatPrice($total) ?>
                        </button>
                        
                        <p class="checkout-secure">
                            <i class="fas fa-lock"></i> Paiement 100% sécurisé
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
