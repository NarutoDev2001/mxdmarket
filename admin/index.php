<?php
$page_title = 'Dashboard';
require_once __DIR__ . '/includes/admin_header.php';

$db = getDB();

// Statistiques
$total_orders = $db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_revenue = $db->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE payment_status = 'paid'")->fetchColumn();
$total_customers = $db->query("SELECT COUNT(*) FROM users WHERE role = 'client'")->fetchColumn();
$total_products = $db->query("SELECT COUNT(*) FROM products")->fetchColumn();

// Commandes récentes
$recent_orders = $db->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5")->fetchAll();

// Commandes par statut
$orders_pending = $db->query("SELECT COUNT(*) FROM orders WHERE order_status = 'pending'")->fetchColumn();
$orders_processing = $db->query("SELECT COUNT(*) FROM orders WHERE order_status = 'processing'")->fetchColumn();
$orders_delivered = $db->query("SELECT COUNT(*) FROM orders WHERE order_status = 'delivered'")->fetchColumn();

// Produits les plus vendus
$top_products = $db->query("SELECT oi.product_name, SUM(oi.quantity) as total_qty, SUM(oi.total) as total_revenue 
                            FROM order_items oi GROUP BY oi.product_name ORDER BY total_qty DESC LIMIT 5")->fetchAll();
?>

<div class="dashboard-header">
    <h1>Dashboard</h1>
    <p>Bienvenue dans votre espace d'administration, <?= $_SESSION['user_name'] ?></p>
</div>

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: #C5A028;">
            <i class="fas fa-shopping-cart"></i>
        </div>
        <div class="stat-info">
            <h3><?= $total_orders ?></h3>
            <p>Commandes</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: #28a745;">
            <i class="fas fa-money-bill-wave"></i>
        </div>
        <div class="stat-info">
            <h3><?= formatPrice($total_revenue) ?></h3>
            <p>Revenus</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: #17a2b8;">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-info">
            <h3><?= $total_customers ?></h3>
            <p>Clients</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: #6f42c1;">
            <i class="fas fa-box"></i>
        </div>
        <div class="stat-info">
            <h3><?= $total_products ?></h3>
            <p>Produits</p>
        </div>
    </div>
</div>

<!-- Order Status Overview -->
<div class="dashboard-row">
    <div class="dashboard-card">
        <h2>Statut des commandes</h2>
        <div class="status-overview">
            <div class="status-item">
                <span class="status-dot pending"></span>
                <span>En attente</span>
                <strong><?= $orders_pending ?></strong>
            </div>
            <div class="status-item">
                <span class="status-dot processing"></span>
                <span>En traitement</span>
                <strong><?= $orders_processing ?></strong>
            </div>
            <div class="status-item">
                <span class="status-dot delivered"></span>
                <span>Livrées</span>
                <strong><?= $orders_delivered ?></strong>
            </div>
        </div>
    </div>

    <div class="dashboard-card">
        <h2>Produits populaires</h2>
        <?php if (empty($top_products)): ?>
        <p class="text-muted">Aucune vente enregistrée.</p>
        <?php else: ?>
        <table class="admin-table compact">
            <thead>
                <tr><th>Produit</th><th>Vendus</th><th>Revenus</th></tr>
            </thead>
            <tbody>
                <?php foreach ($top_products as $tp): ?>
                <tr>
                    <td><?= htmlspecialchars($tp['product_name']) ?></td>
                    <td><?= $tp['total_qty'] ?></td>
                    <td><?= formatPrice($tp['total_revenue']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<!-- Recent Orders -->
<div class="dashboard-card full-width">
    <div class="card-header">
        <h2>Commandes récentes</h2>
        <a href="<?= SITE_URL ?>/admin/orders.php" class="btn btn-sm">Voir tout</a>
    </div>
    <?php if (empty($recent_orders)): ?>
    <p class="text-muted">Aucune commande pour le moment.</p>
    <?php else: ?>
    <table class="admin-table">
        <thead>
            <tr>
                <th>N° Commande</th>
                <th>Client</th>
                <th>Total</th>
                <th>Paiement</th>
                <th>Statut</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recent_orders as $order): ?>
            <tr>
                <td><strong><?= $order['order_number'] ?></strong></td>
                <td><?= htmlspecialchars($order['first_name'] . ' ' . $order['last_name']) ?></td>
                <td><?= formatPrice($order['total']) ?></td>
                <td>
                    <span class="payment-badge <?= $order['payment_method'] == 'wave' ? 'wave' : 'om' ?> small">
                        <?= $order['payment_method'] == 'wave' ? 'Wave' : 'OM' ?>
                    </span>
                </td>
                <td><span class="order-status status-<?= $order['order_status'] ?>"><?= ucfirst($order['order_status']) ?></span></td>
                <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
