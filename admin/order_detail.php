<?php
$page_title = 'Détail Commande';
require_once __DIR__ . '/includes/admin_header.php';

$db = getDB();
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$order = getOrderById($order_id);

if (!$order) {
    setFlashMessage('error', 'Commande introuvable.');
    redirect(SITE_URL . '/admin/orders.php');
}

$items = getOrderItems($order_id);
$status_history = getOrderStatusHistory($order_id);

// Paiement associé
$stmt = $db->prepare("SELECT * FROM payments WHERE order_id = :id ORDER BY created_at DESC LIMIT 1");
$stmt->execute([':id' => $order_id]);
$payment = $stmt->fetch();
?>

<div class="page-header">
    <h1>Commande #<?= $order['order_number'] ?></h1>
    <a href="<?= SITE_URL ?>/admin/orders.php" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i> Retour aux commandes
    </a>
</div>

<div class="dashboard-row">
    <div class="dashboard-card">
        <h2>Informations client</h2>
        <div class="detail-grid">
            <div class="detail-item">
                <label>Nom complet</label>
                <p><?= htmlspecialchars($order['first_name'] . ' ' . $order['last_name']) ?></p>
            </div>
            <div class="detail-item">
                <label>Email</label>
                <p><?= htmlspecialchars($order['email']) ?></p>
            </div>
            <div class="detail-item">
                <label>Téléphone</label>
                <p><?= htmlspecialchars($order['phone']) ?></p>
            </div>
            <div class="detail-item">
                <label>Adresse</label>
                <p><?= htmlspecialchars($order['address']) ?></p>
            </div>
            <div class="detail-item">
                <label>Ville</label>
                <p><?= htmlspecialchars($order['city']) ?></p>
            </div>
            <?php if ($order['notes']): ?>
            <div class="detail-item">
                <label>Notes</label>
                <p><?= htmlspecialchars($order['notes']) ?></p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="dashboard-card">
        <h2>Informations commande</h2>
        <div class="detail-grid">
            <div class="detail-item">
                <label>N° Commande</label>
                <p><strong><?= $order['order_number'] ?></strong></p>
            </div>
            <div class="detail-item">
                <label>Date</label>
                <p><?= date('d/m/Y à H:i', strtotime($order['created_at'])) ?></p>
            </div>
            <div class="detail-item">
                <label>Statut commande</label>
                <p><span class="order-status status-<?= $order['order_status'] ?>"><?= ucfirst($order['order_status']) ?></span></p>
            </div>
            <div class="detail-item">
                <label>Méthode de paiement</label>
                <p><span class="payment-badge <?= $order['payment_method'] == 'wave' ? 'wave' : 'om' ?>"><?= $order['payment_method'] == 'wave' ? 'Wave' : 'Orange Money' ?></span></p>
            </div>
            <div class="detail-item">
                <label>Statut paiement</label>
                <p><span class="badge badge-<?= $order['payment_status'] == 'paid' ? 'success' : ($order['payment_status'] == 'failed' ? 'danger' : 'warning') ?>"><?= ucfirst($order['payment_status']) ?></span></p>
            </div>
            <?php if ($payment && $payment['transaction_id']): ?>
            <div class="detail-item">
                <label>ID Transaction</label>
                <p><code><?= htmlspecialchars($payment['transaction_id']) ?></code></p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="dashboard-card full-width">
    <h2>Historique du statut</h2>
    <?php if (!empty($status_history)): ?>
    <ul class="status-history">
        <?php foreach ($status_history as $entry): ?>
        <li class="status-history-item">
            <div class="status-history-dot"></div>
            <div>
                <strong><?= ucfirst($entry['new_status']) ?></strong>
                <div class="text-muted">
                    <?= date('d/m/Y à H:i', strtotime($entry['changed_at'])) ?>
                    <?php if (!empty($entry['changed_by'])): ?>
                    • <?= htmlspecialchars($entry['changed_by']) ?>
                    <?php endif; ?>
                </div>
                <?php if (!empty($entry['old_status'])): ?>
                <div class="text-muted">De <?= ucfirst($entry['old_status']) ?></div>
                <?php endif; ?>
            </div>
        </li>
        <?php endforeach; ?>
    </ul>
    <?php else: ?>
    <p class="text-muted">Aucun historique disponible pour cette commande.</p>
    <?php endif; ?>
</div>

<div class="dashboard-card full-width">
    <h2>Articles commandés</h2>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Produit</th>
                <th>Prix unitaire</th>
                <th>Quantité</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['product_name']) ?></td>
                <td><?= formatPrice($item['price']) ?></td>
                <td><?= $item['quantity'] ?></td>
                <td><strong><?= formatPrice($item['total']) ?></strong></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="text-right">Sous-total</td>
                <td><?= formatPrice($order['subtotal']) ?></td>
            </tr>
            <tr>
                <td colspan="3" class="text-right">Livraison</td>
                <td><?= $order['shipping_fee'] > 0 ? formatPrice($order['shipping_fee']) : 'Gratuite' ?></td>
            </tr>
            <tr class="total-row">
                <td colspan="3" class="text-right"><strong>Total</strong></td>
                <td><strong><?= formatPrice($order['total']) ?></strong></td>
            </tr>
        </tfoot>
    </table>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
