<?php
/**
 * Configuration de la base de données et paramètres généraux
 * Mxd Market - Site e-commerce
 */

// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'mxd_market');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Configuration du site
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['SERVER_PORT'] ?? 80) == 443 ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$basePath = '/mxd_market';

if (isset($_SERVER['SCRIPT_NAME']) && strpos($_SERVER['SCRIPT_NAME'], '/mxd_market') === false) {
    $basePath = '';
}

define('SITE_NAME', 'Mxd Market');
define('SITE_SLOGAN', 'Bien-être • Beauté • Performance');
define('SITE_URL', $protocol . '://' . $host . $basePath);
define('SITE_EMAIL', 'moulayediankha04@gmail.com');
define('SITE_PHONE', '+221 776157380');
define('SITE_ADDRESS', 'Dakar, Sénégal');

// Configuration des paiements
// Wave API
define('WAVE_API_KEY', 'VOTRE_CLE_API_WAVE');
define('WAVE_API_SECRET', 'VOTRE_SECRET_API_WAVE');
define('WAVE_API_URL', 'https://api.wave.com/v1');
define('WAVE_CALLBACK_URL', SITE_URL . '/payments/wave_callback.php');

// Orange Money API
define('OM_API_KEY', 'VOTRE_CLE_API_ORANGE_MONEY');
define('OM_API_SECRET', 'VOTRE_SECRET_API_ORANGE_MONEY');
define('OM_MERCHANT_KEY', 'VOTRE_MERCHANT_KEY_ORANGE_MONEY');
define('OM_API_URL', 'https://api.orange.com/orange-money-webpay/dev/v1');
define('OM_CALLBACK_URL', SITE_URL . '/payments/om_callback.php');
define('OM_RETURN_URL', SITE_URL . '/payments/om_return.php');
define('OM_CANCEL_URL', SITE_URL . '/payments/om_cancel.php');

// Configuration des uploads
define('UPLOAD_DIR', __DIR__ . '/../assets/uploads/');
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0777, true);
}
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5 Mo
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// Devise
define('CURRENCY', 'FCFA');
define('CURRENCY_CODE', 'XOF');

// Livraison
define('SHIPPING_FEE', 2000); // 2000 FCFA
define('FREE_SHIPPING_THRESHOLD', 25000); // Livraison gratuite à partir de 25000 FCFA

// Connexion PDO
function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die("Erreur de connexion à la base de données : " . $e->getMessage());
        }
    }
    return $pdo;
}

// Démarrer la session si pas déjà fait
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Génération de token CSRF
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Vérification du token CSRF
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Fonction pour nettoyer les entrées
function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// Envoi d'email de contact
function sendContactEmail($name, $email, $subject, $message) {
    $to = SITE_EMAIL;
    $headers = [
        'From: ' . $name . ' <' . $email . '>',
        'Reply-To: ' . $email,
        'Content-Type: text/plain; charset=UTF-8'
    ];

    $body = "Nom: {$name}\n";
    $body .= "Email: {$email}\n";
    $body .= "Sujet: {$subject}\n\n";
    $body .= "Message:\n{$message}\n";

    return mail($to, '[Mxd Market] ' . $subject, $body, implode("\r\n", $headers));
}

// Fonction pour rediriger
function redirect($url) {
    header("Location: $url");
    exit();
}

// Fonction pour vérifier si l'utilisateur est connecté
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Fonction pour vérifier si l'utilisateur est admin
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

// Fonction pour formater le prix
function formatPrice($price) {
    return number_format($price, 0, ',', ' ') . ' ' . CURRENCY;
}
