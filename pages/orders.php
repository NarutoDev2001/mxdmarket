<?php
$page_title = 'Mes Commandes';
require_once __DIR__ . '/../includes/functions.php';

if (!isLoggedIn()) {
    redirect(SITE_URL . '/pages/login.php');
}

$orders = getUserOrders($_SESSION['user_id']);
require_once __DIR__ . '/../includes/header.php';
?>

<section class="breadcrumb-section">
    <div class="container">
        <nav class="breadcrumb">
            <a href="<?= SITE_URL ?>/index.php">Accueil</a>
            <span>/</span>
            <a href="<?= SITE_URL ?>/pages/account.php">Mon Compte</a>
            <span>/</span>
            <span>Mes Commandes</span>
        </nav>
        <h1>Mes Commandes</h1>
    </div>
</section>

<section class="orders-section">
    <div class="container">
        <?php if (empty($orders)): ?>
        <div class="empty-state">
            <i class="fas fa-box-open"></i>
            <h3>Aucune commande</h3>
            <p>Vous n'avez pas encore passé de commande.</p>
            <a href="<?= SITE_URL ?>/pages/shop.php" class="btn btn-gold">Découvrir nos produits</a>
        </div>
        <?php else: ?>
        <div class="orders-table-wrapper">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>N° Commande</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Paiement</th>
                        <th>Statut</th>
                        <th>Détails</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><strong><?= $order['order_number'] ?></strong></td>
                        <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                        <td><?= formatPrice($order['total']) ?></td>
                        <td><?= $order['payment_method'] == 'wave' ? 'Wave' : 'Orange Money' ?></td>
                        <td><span class="order-status status-<?= $order['order_status'] ?>"><?= ucfirst($order['order_status']) ?></span></td>
                        <td>
                            <small><strong>Paiement :</strong> <?= $order['payment_status'] ?></small><br>
                            <small><strong>Montant :</strong> <?= formatPrice($order['total']) ?></small>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
