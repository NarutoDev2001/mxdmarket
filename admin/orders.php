<?php
$page_title = 'Gestion des Commandes';
require_once __DIR__ . '/includes/admin_header.php';

$db = getDB();

// Mise à jour du statut
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $new_status = sanitize($_POST['order_status']);
    $valid_statuses = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];
    
    if (in_array($new_status, $valid_statuses)) {
        $stmt = $db->prepare("SELECT order_status FROM orders WHERE id = :id");
        $stmt->execute([':id' => $order_id]);
        $previous_status = $stmt->fetchColumn();

        $stmt = $db->prepare("UPDATE orders SET order_status = :status WHERE id = :id");
        $stmt->execute([':status' => $new_status, ':id' => $order_id]);
        
        // Si annulé, marquer le paiement comme annulé aussi
        if ($new_status === 'cancelled') {
            $stmt = $db->prepare("UPDATE orders SET payment_status = 'failed' WHERE id = :id AND payment_status = 'pending'");
            $stmt->execute([':id' => $order_id]);
        }

        logOrderStatusChange($order_id, $previous_status, $new_status, 'admin');
        
        setFlashMessage('success', 'Statut de la commande mis à jour.');
    }
    redirect(SITE_URL . '/admin/orders.php');
}

// Filtrage
$status_filter = isset($_GET['status']) ? sanitize($_GET['status']) : '';
$payment_filter = isset($_GET['payment']) ? sanitize($_GET['payment']) : '';
$sql = "SELECT * FROM orders";
$params = [];
$where = [];

if ($status_filter) {
    $where[] = "order_status = :status";
    $params[':status'] = $status_filter;
}

if ($payment_filter) {
    $where[] = "payment_status = :payment";
    $params[':payment'] = $payment_filter;
}

if (!empty($where)) {
    $sql .= " WHERE " . implode(' AND ', $where);
}

$sql .= " ORDER BY created_at DESC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

$summaryStmt = $db->prepare("SELECT order_status, COUNT(*) AS total FROM orders GROUP BY order_status");
$summaryStmt->execute();
$summaryCounts = [];
while ($row = $summaryStmt->fetch()) {
    $summaryCounts[$row['order_status']] = (int)$row['total'];
}

$pending_count = $summaryCounts['pending'] ?? 0;
$confirmed_count = $summaryCounts['confirmed'] ?? 0;
$paid_count = (int)$db->query("SELECT COUNT(*) FROM orders WHERE payment_status = 'paid'")->fetchColumn();
?>

<div class="page-header">
    <h1>Gestion des Commandes</h1>
    <div class="filter-bar">
        <a href="?status=&payment=" class="btn btn-sm <?= !$status_filter && !$payment_filter ? 'active' : '' ?>">Toutes</a>
        <a href="?status=pending&payment=" class="btn btn-sm <?= $status_filter == 'pending' ? 'active' : '' ?>">En attente</a>
        <a href="?status=confirmed&payment=" class="btn btn-sm <?= $status_filter == 'confirmed' ? 'active' : '' ?>">Confirmées</a>
        <a href="?status=&payment=paid" class="btn btn-sm <?= $payment_filter == 'paid' ? 'active' : '' ?>">Payées</a>
        <a href="?status=&payment=pending" class="btn btn-sm <?= $payment_filter == 'pending' ? 'active' : '' ?>">Paiement en cours</a>
    </div>
</div>

<div class="dashboard-row">
    <div class="dashboard-card summary-card">
        <div class="summary-icon warning"><i class="fas fa-clock"></i></div>
        <div>
            <h3><?= $pending_count ?></h3>
            <p>Commandes en attente</p>
        </div>
    </div>
    <div class="dashboard-card summary-card">
        <div class="summary-icon info"><i class="fas fa-check-circle"></i></div>
        <div>
            <h3><?= $confirmed_count ?></h3>
            <p>Commandes confirmées</p>
        </div>
    </div>
    <div class="dashboard-card summary-card">
        <div class="summary-icon success"><i class="fas fa-wallet"></i></div>
        <div>
            <h3><?= $paid_count ?></h3>
            <p>Paiements réussis</p>
        </div>
    </div>
</div>

<div class="dashboard-card full-width">
    <?php if (empty($orders)): ?>
    <p class="text-muted">Aucune commande trouvée.</p>
    <?php else: ?>
    <table class="admin-table">
        <thead>
            <tr>
                <th>N° Commande</th>
                <th>Client</th>
                <th>Téléphone</th>
                <th>Ville</th>
                <th>Total</th>
                <th>Paiement</th>
                <th>Statut commande</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
            <tr>
                <td><strong><?= $order['order_number'] ?></strong></td>
                <td><?= htmlspecialchars($order['first_name'] . ' ' . $order['last_name']) ?></td>
                <td><?= htmlspecialchars($order['phone']) ?></td>
                <td><?= htmlspecialchars($order['city']) ?></td>
                <td><?= formatPrice($order['total']) ?></td>
                <td>
                    <span class="payment-badge <?= $order['payment_method'] == 'wave' ? 'wave' : 'om' ?> small">
                        <?= $order['payment_method'] == 'wave' ? 'Wave' : 'OM' ?>
                    </span>
                    <br><small class="status-<?= $order['payment_status'] ?>"><?= ucfirst($order['payment_status']) ?></small>
                </td>
                <td>
                    <div class="quick-status-actions">
                        <form method="POST" class="inline-form">
                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                            <input type="hidden" name="update_status" value="1">
                            <button type="submit" name="order_status" value="confirmed" class="quick-status-btn confirmed" <?= $order['order_status'] == 'confirmed' ? 'disabled' : '' ?>>Confirmer</button>
                        </form>
                        <form method="POST" class="inline-form">
                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                            <input type="hidden" name="update_status" value="1">
                            <button type="submit" name="order_status" value="shipped" class="quick-status-btn shipped" <?= in_array($order['order_status'], ['shipped', 'delivered', 'cancelled']) ? 'disabled' : '' ?>>Expédier</button>
                        </form>
                        <form method="POST" class="inline-form">
                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                            <input type="hidden" name="update_status" value="1">
                            <button type="submit" name="order_status" value="delivered" class="quick-status-btn delivered" <?= $order['order_status'] == 'delivered' ? 'disabled' : '' ?>>Livrer</button>
                        </form>
                    </div>
                    <form method="POST" class="inline-form status-select-form">
                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                        <input type="hidden" name="update_status" value="1">
                        <select name="order_status" onchange="this.form.submit()" class="status-select status-<?= $order['order_status'] ?>">
                            <option value="pending" <?= $order['order_status'] == 'pending' ? 'selected' : '' ?>>En attente</option>
                            <option value="confirmed" <?= $order['order_status'] == 'confirmed' ? 'selected' : '' ?>>Confirmée</option>
                            <option value="processing" <?= $order['order_status'] == 'processing' ? 'selected' : '' ?>>En traitement</option>
                            <option value="shipped" <?= $order['order_status'] == 'shipped' ? 'selected' : '' ?>>Expédiée</option>
                            <option value="delivered" <?= $order['order_status'] == 'delivered' ? 'selected' : '' ?>>Livrée</option>
                            <option value="cancelled" <?= $order['order_status'] == 'cancelled' ? 'selected' : '' ?>>Annulée</option>
                        </select>
                    </form>
                </td>
                <td><?= date('d/m/Y', strtotime($order['created_at'])) ?></td>
                <td>
                    <a href="<?= SITE_URL ?>/admin/order_detail.php?id=<?= $order['id'] ?>" class="btn-action edit" title="Détails">
                        <i class="fas fa-eye"></i>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
