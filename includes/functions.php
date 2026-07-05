<?php
/**
 * Fonctions utilitaires pour Mxd Market
 */

require_once __DIR__ . '/config.php';

// ============================================
// Fonctions Produits
// ============================================

function getProducts($limit = null, $offset = 0, $category_id = null, $featured = false) {
    $db = getDB();
    $sql = "SELECT p.*, c.name as category_name FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.is_active = 1";
    $params = [];
    
    if ($category_id) {
        $sql .= " AND p.category_id = :category_id";
        $params[':category_id'] = $category_id;
    }
    if ($featured) {
        $sql .= " AND p.is_featured = 1";
    }
    
    $sql .= " ORDER BY p.created_at DESC";
    
    if ($limit) {
        $sql .= " LIMIT :limit OFFSET :offset";
    }
    
    $stmt = $db->prepare($sql);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value, PDO::PARAM_INT);
    }
    if ($limit) {
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    }
    $stmt->execute();
    return $stmt->fetchAll();
}

function getProductById($id) {
    $db = getDB();
    $stmt = $db->prepare("SELECT p.*, c.name as category_name FROM products p 
                          LEFT JOIN categories c ON p.category_id = c.id 
                          WHERE p.id = :id");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch();
}

function getProductBySlug($slug) {
    $db = getDB();
    $stmt = $db->prepare("SELECT p.*, c.name as category_name FROM products p 
                          LEFT JOIN categories c ON p.category_id = c.id 
                          WHERE p.slug = :slug AND p.is_active = 1");
    $stmt->execute([':slug' => $slug]);
    return $stmt->fetch();
}

function getProductCount($category_id = null) {
    $db = getDB();
    $sql = "SELECT COUNT(*) FROM products WHERE is_active = 1";
    $params = [];
    if ($category_id) {
        $sql .= " AND category_id = :category_id";
        $params[':category_id'] = $category_id;
    }
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchColumn();
}

function getRelatedProducts($product_id, $category_id, $limit = 4) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM products WHERE category_id = :cat_id AND id != :prod_id AND is_active = 1 LIMIT :lim");
    $stmt->bindValue(':cat_id', $category_id, PDO::PARAM_INT);
    $stmt->bindValue(':prod_id', $product_id, PDO::PARAM_INT);
    $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

// ============================================
// Fonctions Catégories
// ============================================

function getCategories($active_only = true) {
    $db = getDB();
    $sql = "SELECT * FROM categories";
    if ($active_only) {
        $sql .= " WHERE is_active = 1";
    }
    $sql .= " ORDER BY name ASC";
    $stmt = $db->query($sql);
    return $stmt->fetchAll();
}

function getCategoryById($id) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM categories WHERE id = :id");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch();
}

function getCategoryBySlug($slug) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM categories WHERE slug = :slug AND is_active = 1");
    $stmt->execute([':slug' => $slug]);
    return $stmt->fetch();
}

// ============================================
// Fonctions Panier
// ============================================

function getCart() {
    return isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
}

function addToCart($product_id, $quantity = 1) {
    $product_id = (int) $product_id;
    $quantity = max(1, (int) $quantity);

    $product = getProductById($product_id);
    if (!$product || !$product['is_active'] || $product['stock'] < 1) {
        return false;
    }
    
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = [
            'id' => $product_id,
            'name' => $product['name'],
            'price' => $product['price'],
            'image' => $product['image'],
            'quantity' => $quantity
        ];
    }
    
    // Vérifier le stock
    if ($_SESSION['cart'][$product_id]['quantity'] > $product['stock']) {
        $_SESSION['cart'][$product_id]['quantity'] = $product['stock'];
    }
    
    return true;
}

function updateCartQuantity($product_id, $quantity) {
    if (isset($_SESSION['cart'][$product_id])) {
        if ($quantity <= 0) {
            removeFromCart($product_id);
        } else {
            $product = getProductById($product_id);
            if ($quantity > $product['stock']) {
                $quantity = $product['stock'];
            }
            $_SESSION['cart'][$product_id]['quantity'] = $quantity;
        }
    }
}

function removeFromCart($product_id) {
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
    }
}

function clearCart() {
    $_SESSION['cart'] = [];
}

function getCartTotal() {
    $total = 0;
    $cart = getCart();
    foreach ($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}

function getCartItemCount() {
    $count = 0;
    $cart = getCart();
    foreach ($cart as $item) {
        $count += $item['quantity'];
    }
    return $count;
}

function getShippingFee() {
    $subtotal = getCartTotal();
    if ($subtotal >= FREE_SHIPPING_THRESHOLD) {
        return 0;
    }
    return SHIPPING_FEE;
}

// ============================================
// Fonctions Utilisateurs
// ============================================

function registerUser($data) {
    $db = getDB();
    $stmt = $db->prepare("INSERT INTO users (first_name, last_name, email, phone, password, address, city) 
                          VALUES (:first_name, :last_name, :email, :phone, :password, :address, :city)");
    return $stmt->execute([
        ':first_name' => $data['first_name'],
        ':last_name' => $data['last_name'],
        ':email' => $data['email'],
        ':phone' => $data['phone'],
        ':password' => password_hash($data['password'], PASSWORD_BCRYPT),
        ':address' => $data['address'] ?? '',
        ':city' => $data['city'] ?? ''
    ]);
}

function loginUser($email, $password) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM users WHERE email = :email AND is_active = 1");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        return true;
    }
    return false;
}

function logoutUser() {
    unset($_SESSION['user_id']);
    unset($_SESSION['user_name']);
    unset($_SESSION['user_email']);
    unset($_SESSION['user_role']);
}

function getUserById($id) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM users WHERE id = :id");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch();
}

function emailExists($email) {
    $db = getDB();
    $stmt = $db->prepare("SELECT COUNT(*) FROM users WHERE email = :email");
    $stmt->execute([':email' => $email]);
    return $stmt->fetchColumn() > 0;
}

// ============================================
// Fonctions Commandes
// ============================================

function generateOrderNumber() {
    return 'MXD-' . date('Y') . '-' . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
}

function ensureOrderStatusHistoryTable() {
    $db = getDB();
    $db->exec("CREATE TABLE IF NOT EXISTS order_status_history (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT NOT NULL,
        old_status VARCHAR(50) DEFAULT NULL,
        new_status VARCHAR(50) NOT NULL,
        changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        changed_by VARCHAR(100) DEFAULT 'system',
        FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
    ) ENGINE=InnoDB");
}

function logOrderStatusChange($order_id, $old_status, $new_status, $changed_by = 'system') {
    $db = getDB();
    ensureOrderStatusHistoryTable();

    if ($old_status === $new_status) {
        return true;
    }

    $stmt = $db->prepare("INSERT INTO order_status_history (order_id, old_status, new_status, changed_by) VALUES (:order_id, :old_status, :new_status, :changed_by)");
    return $stmt->execute([
        ':order_id' => $order_id,
        ':old_status' => $old_status,
        ':new_status' => $new_status,
        ':changed_by' => $changed_by
    ]);
}

function getOrderStatusHistory($order_id) {
    $db = getDB();
    ensureOrderStatusHistoryTable();
    $stmt = $db->prepare("SELECT * FROM order_status_history WHERE order_id = :order_id ORDER BY changed_at DESC");
    $stmt->execute([':order_id' => $order_id]);
    return $stmt->fetchAll();
}

function createOrder($data) {
    $db = getDB();
    $order_number = generateOrderNumber();
    
    // Vérifier unicité
    while (true) {
        $stmt = $db->prepare("SELECT COUNT(*) FROM orders WHERE order_number = :num");
        $stmt->execute([':num' => $order_number]);
        if ($stmt->fetchColumn() == 0) break;
        $order_number = generateOrderNumber();
    }
    
    $subtotal = getCartTotal();
    $shipping = getShippingFee();
    $total = $subtotal + $shipping;
    
    $stmt = $db->prepare("INSERT INTO orders (user_id, order_number, first_name, last_name, email, phone, address, city, notes, subtotal, shipping_fee, total, payment_method) 
                          VALUES (:user_id, :order_number, :first_name, :last_name, :email, :phone, :address, :city, :notes, :subtotal, :shipping_fee, :total, :payment_method)");
    
    $stmt->execute([
        ':user_id' => $_SESSION['user_id'] ?? null,
        ':order_number' => $order_number,
        ':first_name' => $data['first_name'],
        ':last_name' => $data['last_name'],
        ':email' => $data['email'],
        ':phone' => $data['phone'],
        ':address' => $data['address'],
        ':city' => $data['city'],
        ':notes' => $data['notes'] ?? '',
        ':subtotal' => $subtotal,
        ':shipping_fee' => $shipping,
        ':total' => $total,
        ':payment_method' => $data['payment_method']
    ]);
    
    $order_id = $db->lastInsertId();
    
    // Ajouter les articles
    $cart = getCart();
    foreach ($cart as $item) {
        $stmt = $db->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, price, total) 
                              VALUES (:order_id, :product_id, :product_name, :quantity, :price, :total)");
        $stmt->execute([
            ':order_id' => $order_id,
            ':product_id' => $item['id'],
            ':product_name' => $item['name'],
            ':quantity' => $item['quantity'],
            ':price' => $item['price'],
            ':total' => $item['price'] * $item['quantity']
        ]);
        
        // Réduire le stock
        $db->prepare("UPDATE products SET stock = stock - :qty WHERE id = :id")
           ->execute([':qty' => $item['quantity'], ':id' => $item['id']]);
    }

    logOrderStatusChange($order_id, null, 'pending', 'system');
    
    return ['id' => $order_id, 'order_number' => $order_number, 'total' => $total];
}

function ensurePaymentRecord($order_id, $payment_method, $amount) {
    $db = getDB();
    $stmt = $db->prepare("SELECT id FROM payments WHERE order_id = :order_id LIMIT 1");
    $stmt->execute([':order_id' => $order_id]);
    if ($stmt->fetch()) {
        return true;
    }

    $stmt = $db->prepare("INSERT INTO payments (order_id, payment_method, amount, status) VALUES (:order_id, :method, :amount, 'pending')");
    return $stmt->execute([
        ':order_id' => $order_id,
        ':method' => $payment_method,
        ':amount' => $amount
    ]);
}

function finalizeOrderPayment($order_id, $status, $transaction_id = null) {
    $db = getDB();
    $payment_status = $status === 'success' ? 'success' : ($status === 'cancelled' ? 'cancelled' : 'failed');
    $order_status = $status === 'success' ? 'confirmed' : 'pending';

    $currentOrder = $db->prepare("SELECT order_status FROM orders WHERE id = :id");
    $currentOrder->execute([':id' => $order_id]);
    $previousStatus = $currentOrder->fetchColumn();

    $stmt = $db->prepare("UPDATE orders SET payment_status = :payment_status, order_status = :order_status WHERE id = :id");
    $stmt->execute([
        ':payment_status' => $payment_status,
        ':order_status' => $order_status,
        ':id' => $order_id
    ]);

    logOrderStatusChange($order_id, $previousStatus, $order_status, 'payment');

    if ($transaction_id !== null) {
        $stmt = $db->prepare("UPDATE payments SET status = :payment_status, transaction_id = :transaction_id WHERE order_id = :id");
        $stmt->execute([
            ':payment_status' => $payment_status,
            ':transaction_id' => $transaction_id,
            ':id' => $order_id
        ]);
    } else {
        $stmt = $db->prepare("UPDATE payments SET status = :payment_status WHERE order_id = :id");
        $stmt->execute([
            ':payment_status' => $payment_status,
            ':id' => $order_id
        ]);
    }

    return true;
}

function getOrderById($id) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM orders WHERE id = :id");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch();
}

function getOrderItems($order_id) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM order_items WHERE order_id = :order_id");
    $stmt->execute([':order_id' => $order_id]);
    return $stmt->fetchAll();
}

function getUserOrders($user_id) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM orders WHERE user_id = :user_id ORDER BY created_at DESC");
    $stmt->execute([':user_id' => $user_id]);
    return $stmt->fetchAll();
}

// ============================================
// Fonctions utilitaires
// ============================================

function createSlug($string) {
    $slug = strtolower(trim($string));
    $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    return trim($slug, '-');
}

function uploadImage($file) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    
    if ($file['size'] > MAX_FILE_SIZE) {
        return false;
    }
    
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_EXTENSIONS)) {
        return false;
    }
    
    $filename = uniqid('img_') . '.' . $ext;
    $destination = UPLOAD_DIR . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return $filename;
    }
    return false;
}

function getProductImageUrl($image) {
    if ($image && file_exists(__DIR__ . '/../assets/uploads/' . $image)) {
        return SITE_URL . '/assets/uploads/' . $image;
    }
    return SITE_URL . '/assets/images/placeholder.svg';
}

function setFlashMessage($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlashMessage() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}
