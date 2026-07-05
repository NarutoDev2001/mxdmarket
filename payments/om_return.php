<?php
/**
 * Orange Money - Page de retour après paiement réussi
 */
require_once __DIR__ . '/../includes/functions.php';

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$order = getOrderById($order_id);

if (!$order) {
    setFlashMessage('error', 'Commande introuvable.');
    redirect(SITE_URL . '/index.php');
}

$status = isset($_GET['status']) ? $_GET['status'] : 'success';
$transaction_id = 'OM-' . strtoupper(bin2hex(random_bytes(8)));

if ($status === 'success') {
    finalizeOrderPayment($order_id, 'success', $transaction_id);
} else {
    finalizeOrderPayment($order_id, 'failed');
}

$page_title = 'Paiement Confirmé';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="confirmation-section">
    <div class="container">
        <div class="confirmation-card">
            <div class="confirmation-icon success">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1>Paiement réussi !</h1>
            <p class="confirmation-text">Votre commande <strong>#<?= $order['order_number'] ?></strong> a été confirmée via Orange Money.</p>
            <div class="confirmation-details">
                <div class="detail-row">
                    <span>Montant payé</span>
                    <strong><?= formatPrice($order['total']) ?></strong>
                </div>
                <div class="detail-row">
                    <span>Méthode</span>
                    <strong>Orange Money</strong>
                </div>
                <div class="detail-row">
                    <span>Livraison à</span>
                    <strong><?= htmlspecialchars($order['city']) ?></strong>
                </div>
            </div>
            <p class="confirmation-note">Vous recevrez une confirmation par email. Votre commande sera traitée dans les plus brefs délais.</p>
            <div class="confirmation-actions">
                <?php if (isLoggedIn()): ?>
                <a href="<?= SITE_URL ?>/pages/orders.php" class="btn btn-gold">Voir mes commandes</a>
                <?php endif; ?>
                <a href="<?= SITE_URL ?>/pages/shop.php" class="btn btn-outline-gold">Continuer mes achats</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
