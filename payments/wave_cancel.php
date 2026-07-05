<?php
/**
 * Wave - Page d'annulation de paiement
 */
require_once __DIR__ . '/../includes/functions.php';

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$order = getOrderById($order_id);

if ($order) {
    finalizeOrderPayment($order_id, 'cancelled');
}

$page_title = 'Paiement Annulé';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="confirmation-section">
    <div class="container">
        <div class="confirmation-card">
            <div class="confirmation-icon error">
                <i class="fas fa-times-circle"></i>
            </div>
            <h1>Paiement annulé</h1>
            <p class="confirmation-text">Le paiement pour la commande <strong>#<?= $order['order_number'] ?? 'N/A' ?></strong> a été annulé.</p>
            <p class="confirmation-note">Votre commande est toujours en attente. Vous pouvez réessayer le paiement ou nous contacter pour assistance.</p>
            <div class="confirmation-actions">
                <a href="<?= SITE_URL ?>/pages/shop.php" class="btn btn-gold">Retour à la boutique</a>
                <a href="<?= SITE_URL ?>/pages/contact.php" class="btn btn-outline-gold">Nous contacter</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
