<?php
$page_title = 'Gestion des Catégories';
require_once __DIR__ . '/includes/admin_header.php';

$db = getDB();

// Suppression
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // Vérifier si des produits existent dans cette catégorie
    $stmt = $db->prepare("SELECT COUNT(*) FROM products WHERE category_id = :id");
    $stmt->execute([':id' => $id]);
    if ($stmt->fetchColumn() > 0) {
        setFlashMessage('error', 'Impossible de supprimer : des produits sont associés à cette catégorie.');
    } else {
        $stmt = $db->prepare("DELETE FROM categories WHERE id = :id");
        $stmt->execute([':id' => $id]);
        setFlashMessage('success', 'Catégorie supprimée.');
    }
    redirect(SITE_URL . '/admin/categories.php');
}

// Ajout / Modification
$errors = [];
$editing_cat = null;

if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $editing_cat = getCategoryById((int)$_GET['edit']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Token invalide.';
    }
    
    $name = sanitize($_POST['name'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $slug = createSlug($name);
    
    if (empty($name)) $errors[] = 'Le nom est requis.';
    
    if (empty($errors)) {
        if (isset($_POST['category_id']) && $_POST['category_id'] > 0) {
            // Modification
            $stmt = $db->prepare("UPDATE categories SET name=:name, slug=:slug, description=:desc, is_active=:active WHERE id=:id");
            $stmt->execute([':name' => $name, ':slug' => $slug, ':desc' => $description, ':active' => $is_active, ':id' => (int)$_POST['category_id']]);
            setFlashMessage('success', 'Catégorie mise à jour.');
        } else {
            // Ajout
            $stmt = $db->prepare("INSERT INTO categories (name, slug, description, is_active) VALUES (:name, :slug, :desc, :active)");
            $stmt->execute([':name' => $name, ':slug' => $slug, ':desc' => $description, ':active' => $is_active]);
            setFlashMessage('success', 'Catégorie ajoutée.');
        }
        redirect(SITE_URL . '/admin/categories.php');
    }
}

$all_categories = $db->query("SELECT c.*, (SELECT COUNT(*) FROM products WHERE category_id = c.id) as product_count FROM categories c ORDER BY c.name")->fetchAll();
?>

<div class="page-header">
    <h1>Gestion des Catégories</h1>
</div>

<div class="dashboard-row">
    <!-- Formulaire -->
    <div class="dashboard-card">
        <h2><?= $editing_cat ? 'Modifier la catégorie' : 'Ajouter une catégorie' ?></h2>
        
        <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $e): ?><p><?= $e ?></p><?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <form method="POST" class="admin-form">
            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
            <input type="hidden" name="category_id" value="<?= $editing_cat['id'] ?? 0 ?>">
            
            <div class="form-group">
                <label>Nom de la catégorie *</label>
                <input type="text" name="name" value="<?= htmlspecialchars($editing_cat['name'] ?? '') ?>" required>
            </div>
            
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="3"><?= htmlspecialchars($editing_cat['description'] ?? '') ?></textarea>
            </div>
            
            <div class="form-group checkbox-group">
                <label>
                    <input type="checkbox" name="is_active" <?= ($editing_cat['is_active'] ?? true) ? 'checked' : '' ?>>
                    Catégorie active
                </label>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-gold">
                    <i class="fas fa-save"></i> <?= $editing_cat ? 'Mettre à jour' : 'Ajouter' ?>
                </button>
                <?php if ($editing_cat): ?>
                <a href="<?= SITE_URL ?>/admin/categories.php" class="btn btn-outline">Annuler</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Liste -->
    <div class="dashboard-card">
        <h2>Catégories existantes</h2>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Produits</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($all_categories as $cat): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($cat['name']) ?></strong></td>
                    <td><?= $cat['product_count'] ?></td>
                    <td>
                        <span class="badge <?= $cat['is_active'] ? 'badge-success' : 'badge-danger' ?>">
                            <?= $cat['is_active'] ? 'Active' : 'Inactive' ?>
                        </span>
                    </td>
                    <td class="actions">
                        <a href="?edit=<?= $cat['id'] ?>" class="btn-action edit"><i class="fas fa-edit"></i></a>
                        <a href="?delete=<?= $cat['id'] ?>" class="btn-action delete" onclick="return confirm('Supprimer cette catégorie ?');"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
