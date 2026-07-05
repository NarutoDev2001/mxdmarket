<?php
$page_title = 'Produit';
require_once __DIR__ . '/includes/admin_header.php';

$db = getDB();
$categories_list = getCategories(false);
$product = null;
$editing = false;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $product = getProductById((int)$_GET['id']);
    if ($product) {
        $editing = true;
        $page_title = 'Modifier le produit';
    }
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Token de sécurité invalide.';
    }
    
    $name = sanitize($_POST['name'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    $description = sanitize($_POST['description'] ?? '');
    $short_description = sanitize($_POST['short_description'] ?? '');
    $price = (int)($_POST['price'] ?? 0);
    $old_price = !empty($_POST['old_price']) ? (int)$_POST['old_price'] : null;
    $stock = (int)($_POST['stock'] ?? 0);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    if (empty($name)) $errors[] = 'Le nom est requis.';
    if ($category_id <= 0) $errors[] = 'La catégorie est requise.';
    if ($price <= 0) $errors[] = 'Le prix doit être supérieur à 0.';
    
    $slug = createSlug($name);
    
    // Upload image
    $image = $product['image'] ?? '';
    $image2 = $product['image2'] ?? '';
    $image3 = $product['image3'] ?? '';
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploaded = uploadImage($_FILES['image']);
        if ($uploaded) $image = $uploaded;
        else $errors[] = 'Erreur lors de l\'upload de l\'image principale.';
    }
    if (isset($_FILES['image2']) && $_FILES['image2']['error'] === UPLOAD_ERR_OK) {
        $uploaded = uploadImage($_FILES['image2']);
        if ($uploaded) $image2 = $uploaded;
    }
    if (isset($_FILES['image3']) && $_FILES['image3']['error'] === UPLOAD_ERR_OK) {
        $uploaded = uploadImage($_FILES['image3']);
        if ($uploaded) $image3 = $uploaded;
    }
    
    if (empty($errors)) {
        if ($editing) {
            $stmt = $db->prepare("UPDATE products SET name=:name, slug=:slug, category_id=:cat, description=:desc, short_description=:sdesc, price=:price, old_price=:oprice, stock=:stock, image=:img, image2=:img2, image3=:img3, is_featured=:feat, is_active=:active WHERE id=:id");
            $stmt->execute([
                ':name' => $name, ':slug' => $slug, ':cat' => $category_id,
                ':desc' => $description, ':sdesc' => $short_description,
                ':price' => $price, ':oprice' => $old_price, ':stock' => $stock,
                ':img' => $image, ':img2' => $image2, ':img3' => $image3,
                ':feat' => $is_featured, ':active' => $is_active, ':id' => $product['id']
            ]);
            setFlashMessage('success', 'Produit mis à jour avec succès.');
        } else {
            $stmt = $db->prepare("INSERT INTO products (name, slug, category_id, description, short_description, price, old_price, stock, image, image2, image3, is_featured, is_active) VALUES (:name, :slug, :cat, :desc, :sdesc, :price, :oprice, :stock, :img, :img2, :img3, :feat, :active)");
            $stmt->execute([
                ':name' => $name, ':slug' => $slug, ':cat' => $category_id,
                ':desc' => $description, ':sdesc' => $short_description,
                ':price' => $price, ':oprice' => $old_price, ':stock' => $stock,
                ':img' => $image, ':img2' => $image2, ':img3' => $image3,
                ':feat' => $is_featured, ':active' => $is_active
            ]);
            setFlashMessage('success', 'Produit ajouté avec succès.');
        }
        redirect(SITE_URL . '/admin/products.php');
    }
}
?>

<div class="page-header">
    <h1><?= $editing ? 'Modifier le produit' : 'Ajouter un produit' ?></h1>
    <a href="<?= SITE_URL ?>/admin/products.php" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
</div>

<?php if (!empty($errors)): ?>
<div class="alert alert-error">
    <ul><?php foreach ($errors as $e): ?><li><?= $e ?></li><?php endforeach; ?></ul>
</div>
<?php endif; ?>

<div class="dashboard-card full-width">
    <form method="POST" enctype="multipart/form-data" class="admin-form">
        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
        
        <div class="form-row">
            <div class="form-group">
                <label>Nom du produit *</label>
                <input type="text" name="name" value="<?= htmlspecialchars($product['name'] ?? $_POST['name'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Catégorie *</label>
                <select name="category_id" required>
                    <option value="">Sélectionnez</option>
                    <?php foreach ($categories_list as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= ($product['category_id'] ?? $_POST['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        
        <div class="form-group">
            <label>Description courte</label>
            <input type="text" name="short_description" value="<?= htmlspecialchars($product['short_description'] ?? $_POST['short_description'] ?? '') ?>" maxlength="500">
        </div>
        
        <div class="form-group">
            <label>Description complète</label>
            <textarea name="description" rows="8"><?= htmlspecialchars($product['description'] ?? $_POST['description'] ?? '') ?></textarea>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label>Prix (FCFA) *</label>
                <input type="number" name="price" value="<?= $product['price'] ?? $_POST['price'] ?? '' ?>" min="0" required>
            </div>
            <div class="form-group">
                <label>Ancien prix (FCFA)</label>
                <input type="number" name="old_price" value="<?= $product['old_price'] ?? $_POST['old_price'] ?? '' ?>" min="0">
            </div>
            <div class="form-group">
                <label>Stock</label>
                <input type="number" name="stock" value="<?= $product['stock'] ?? $_POST['stock'] ?? 0 ?>" min="0">
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label>Image principale <?= $editing ? '' : '*' ?></label>
                <input type="file" name="image" accept="image/*" <?= $editing ? '' : '' ?>>
                <?php if ($editing && $product['image']): ?>
                <img src="<?= SITE_URL ?>/assets/uploads/<?= $product['image'] ?>" alt="" class="preview-img" onerror="this.style.display='none'">
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label>Image 2 (optionnel)</label>
                <input type="file" name="image2" accept="image/*">
                <?php if ($editing && $product['image2']): ?>
                <img src="<?= SITE_URL ?>/assets/uploads/<?= $product['image2'] ?>" alt="" class="preview-img" onerror="this.style.display='none'">
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label>Image 3 (optionnel)</label>
                <input type="file" name="image3" accept="image/*">
                <?php if ($editing && $product['image3']): ?>
                <img src="<?= SITE_URL ?>/assets/uploads/<?= $product['image3'] ?>" alt="" class="preview-img" onerror="this.style.display='none'">
                <?php endif; ?>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group checkbox-group">
                <label>
                    <input type="checkbox" name="is_featured" <?= ($product['is_featured'] ?? false) ? 'checked' : '' ?>>
                    Produit vedette (affiché en page d'accueil)
                </label>
            </div>
            <div class="form-group checkbox-group">
                <label>
                    <input type="checkbox" name="is_active" <?= ($product['is_active'] ?? true) ? 'checked' : '' ?> checked>
                    Produit actif (visible dans la boutique)
                </label>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-gold">
                <i class="fas fa-save"></i> <?= $editing ? 'Mettre à jour' : 'Ajouter le produit' ?>
            </button>
            <a href="<?= SITE_URL ?>/admin/products.php" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
