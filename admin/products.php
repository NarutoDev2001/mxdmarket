<?php
$page_title = 'Gestion des Produits';
require_once __DIR__ . '/includes/admin_header.php';

// Suppression
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $db = getDB();
    $stmt = $db->prepare("DELETE FROM products WHERE id = :id");
    $stmt->execute([':id' => $id]);
    setFlashMessage('success', 'Produit supprimé avec succès.');
    redirect(SITE_URL . '/admin/products.php');
}

$db = getDB();
$products = $db->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC")->fetchAll();
?>

<div class="page-header">
    <h1>Gestion des Produits</h1>
    <a href="<?= SITE_URL ?>/admin/product_form.php" class="btn btn-gold">
        <i class="fas fa-plus"></i> Ajouter un produit
    </a>
</div>

<div class="dashboard-card full-width">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Image</th>
                <th>Nom</th>
                <th>Catégorie</th>
                <th>Prix</th>
                <th>Stock</th>
                <th>Vedette</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
            <tr>
                <td>
                    <img src="<?= SITE_URL ?>/assets/uploads/<?= $product['image'] ?>" alt="" class="table-img" onerror="this.src='<?= SITE_URL ?>/assets/images/placeholder.svg'">
                </td>
                <td><strong><?= htmlspecialchars($product['name']) ?></strong></td>
                <td><?= htmlspecialchars($product['category_name']) ?></td>
                <td>
                    <?= formatPrice($product['price']) ?>
                    <?php if ($product['old_price']): ?>
                    <br><small class="text-muted"><del><?= formatPrice($product['old_price']) ?></del></small>
                    <?php endif; ?>
                </td>
                <td>
                    <span class="<?= $product['stock'] <= 5 ? 'text-danger' : '' ?>"><?= $product['stock'] ?></span>
                </td>
                <td><?= $product['is_featured'] ? '<i class="fas fa-star text-gold"></i>' : '-' ?></td>
                <td>
                    <span class="badge <?= $product['is_active'] ? 'badge-success' : 'badge-danger' ?>">
                        <?= $product['is_active'] ? 'Actif' : 'Inactif' ?>
                    </span>
                </td>
                <td class="actions">
                    <a href="<?= SITE_URL ?>/admin/product_form.php?id=<?= $product['id'] ?>" class="btn-action edit" title="Modifier">
                        <i class="fas fa-edit"></i>
                    </a>
                    <a href="<?= SITE_URL ?>/admin/products.php?delete=<?= $product['id'] ?>" class="btn-action delete" title="Supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?');">
                        <i class="fas fa-trash"></i>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
