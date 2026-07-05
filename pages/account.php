<?php
$page_title = 'Mon Compte';
require_once __DIR__ . '/../includes/functions.php';

if (!isLoggedIn()) {
    redirect(SITE_URL . '/pages/login.php');
}

$user = getUserById($_SESSION['user_id']);
$orders = getUserOrders($_SESSION['user_id']);

// Mise à jour du profil
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Token de sécurité invalide.';
    } else {
        $first_name = sanitize($_POST['first_name'] ?? '');
        $last_name = sanitize($_POST['last_name'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $address = sanitize($_POST['address'] ?? '');
        $city = sanitize($_POST['city'] ?? '');
        
        if (empty($first_name) || empty($last_name)) {
            $errors[] = 'Le prénom et le nom sont requis.';
        } else {
            $db = getDB();
            $stmt = $db->prepare("UPDATE users SET first_name = :fn, last_name = :ln, phone = :phone, address = :addr, city = :city WHERE id = :id");
            $stmt->execute([
                ':fn' => $first_name,
                ':ln' => $last_name,
                ':phone' => $phone,
                ':addr' => $address,
                ':city' => $city,
                ':id' => $_SESSION['user_id']
            ]);
            
            $_SESSION['user_name'] = $first_name . ' ' . $last_name;
            setFlashMessage('success', 'Profil mis à jour avec succès !');
            redirect(SITE_URL . '/pages/account.php');
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="breadcrumb-section">
    <div class="container">
        <nav class="breadcrumb">
            <a href="<?= SITE_URL ?>/index.php">Accueil</a>
            <span>/</span>
            <span>Mon Compte</span>
        </nav>
        <h1>Mon Compte</h1>
    </div>
</section>

<section class="account-section">
    <div class="container">
        <div class="account-layout">
            <aside class="account-sidebar">
                <div class="account-user">
                    <div class="user-avatar"><i class="fas fa-user-circle"></i></div>
                    <h3><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></h3>
                    <p><?= htmlspecialchars($user['email']) ?></p>
                </div>
                <nav class="account-nav">
                    <a href="#profile" class="active" data-tab="profile"><i class="fas fa-user"></i> Mon profil</a>
                    <a href="#orders" data-tab="orders"><i class="fas fa-box"></i> Mes commandes</a>
                    <a href="<?= SITE_URL ?>/pages/logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
                </nav>
            </aside>

            <div class="account-content">
                <!-- Profil -->
                <div class="account-tab active" id="profile">
                    <h2>Mon Profil</h2>
                    
                    <?php if (!empty($errors)): ?>
                    <div class="alert alert-error">
                        <?php foreach ($errors as $e): ?><p><?= $e ?></p><?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    
                    <form method="POST" class="profile-form">
                        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Prénom</label>
                                <input type="text" name="first_name" value="<?= htmlspecialchars($user['first_name']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Nom</label>
                                <input type="text" name="last_name" value="<?= htmlspecialchars($user['last_name']) ?>" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled>
                        </div>
                        <div class="form-group">
                            <label>Téléphone</label>
                            <input type="tel" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Adresse</label>
                            <input type="text" name="address" value="<?= htmlspecialchars($user['address'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Ville</label>
                            <select name="city">
                                <option value="">Sélectionnez</option>
                                <?php 
                                $cities = ['Dakar', 'Thiès', 'Saint-Louis', 'Kaolack', 'Ziguinchor', 'Tambacounda', 'Louga', 'Fatick', 'Kolda', 'Matam', 'Kaffrine', 'Kédougou', 'Sédhiou', 'Diourbel'];
                                foreach ($cities as $c): ?>
                                <option value="<?= $c ?>" <?= ($user['city'] ?? '') == $c ? 'selected' : '' ?>><?= $c ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-gold">Mettre à jour</button>
                    </form>
                </div>

                <!-- Commandes -->
                <div class="account-tab" id="orders">
                    <h2>Mes Commandes</h2>
                    <?php if (empty($orders)): ?>
                    <div class="empty-state small">
                        <i class="fas fa-box-open"></i>
                        <p>Vous n'avez pas encore de commandes.</p>
                        <a href="<?= SITE_URL ?>/pages/shop.php" class="btn btn-gold">Commencer mes achats</a>
                    </div>
                    <?php else: ?>
                    <div class="orders-list">
                        <?php foreach ($orders as $order): ?>
                        <div class="order-card">
                            <div class="order-header">
                                <span class="order-number">#<?= $order['order_number'] ?></span>
                                <span class="order-date"><?= date('d/m/Y', strtotime($order['created_at'])) ?></span>
                                <span class="order-status status-<?= $order['order_status'] ?>"><?= ucfirst($order['order_status']) ?></span>
                            </div>
                            <div class="order-details">
                                <span>Total : <strong><?= formatPrice($order['total']) ?></strong></span>
                                <span>Paiement : <?= $order['payment_method'] == 'wave' ? 'Wave' : 'Orange Money' ?> (<?= ucfirst($order['payment_status']) ?>)</span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
