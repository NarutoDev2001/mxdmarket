<?php
$page_title = 'Gestion des Clients';
require_once __DIR__ . '/includes/admin_header.php';

$db = getDB();
$customers = $db->query("SELECT u.*, 
    (SELECT COUNT(*) FROM orders WHERE user_id = u.id) as order_count,
    (SELECT COALESCE(SUM(total), 0) FROM orders WHERE user_id = u.id AND payment_status = 'paid') as total_spent
    FROM users u WHERE u.role = 'client' ORDER BY u.created_at DESC")->fetchAll();
?>

<div class="page-header">
    <h1>Gestion des Clients</h1>
    <span class="badge badge-info"><?= count($customers) ?> client<?= count($customers) > 1 ? 's' : '' ?></span>
</div>

<div class="dashboard-card full-width">
    <?php if (empty($customers)): ?>
    <p class="text-muted">Aucun client inscrit pour le moment.</p>
    <?php else: ?>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Ville</th>
                <th>Commandes</th>
                <th>Total dépensé</th>
                <th>Inscrit le</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($customers as $customer): ?>
            <tr>
                <td><strong><?= htmlspecialchars($customer['first_name'] . ' ' . $customer['last_name']) ?></strong></td>
                <td><?= htmlspecialchars($customer['email']) ?></td>
                <td><?= htmlspecialchars($customer['phone'] ?? '-') ?></td>
                <td><?= htmlspecialchars($customer['city'] ?? '-') ?></td>
                <td><?= $customer['order_count'] ?></td>
                <td><?= formatPrice($customer['total_spent']) ?></td>
                <td><?= date('d/m/Y', strtotime($customer['created_at'])) ?></td>
                <td>
                    <span class="badge <?= $customer['is_active'] ? 'badge-success' : 'badge-danger' ?>">
                        <?= $customer['is_active'] ? 'Actif' : 'Inactif' ?>
                    </span>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
