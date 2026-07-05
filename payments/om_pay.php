<?php
/**
 * Paiement Orange Money - Initiation du paiement
 * Documentation API : https://developer.orange.com/apis/om-webpay
 */
require_once __DIR__ . '/../includes/functions.php';

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$order = getOrderById($order_id);

if (!$order || $order['payment_method'] !== 'orange_money') {
    setFlashMessage('error', 'Commande invalide.');
    redirect(SITE_URL . '/pages/cart.php');
}

/**
 * Intégration Orange Money API (Sénégal)
 * 
 * En production, décommentez le code ci-dessous et configurez vos clés API
 * dans le fichier includes/config.php
 * 
 * Étapes :
 * 1. Obtenir un token d'accès OAuth2
 * 2. Initier une session de paiement
 * 3. Rediriger le client vers la page de paiement Orange Money
 */

/*
// Étape 1 : Obtenir le token d'accès
$auth_url = 'https://api.orange.com/oauth/v3/token';
$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => $auth_url,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => 'grant_type=client_credentials',
    CURLOPT_HTTPHEADER => [
        'Authorization: Basic ' . base64_encode(OM_API_KEY . ':' . OM_API_SECRET),
        'Content-Type: application/x-www-form-urlencoded',
    ],
    CURLOPT_RETURNTRANSFER => true,
]);
$auth_response = json_decode(curl_exec($ch), true);
curl_close($ch);

if (!isset($auth_response['access_token'])) {
    setFlashMessage('error', 'Erreur d\'authentification Orange Money.');
    redirect(SITE_URL . '/payments/om_cancel.php?order_id=' . $order_id);
}

$access_token = $auth_response['access_token'];

// Étape 2 : Initier le paiement
$payment_data = [
    'merchant_key' => OM_MERCHANT_KEY,
    'currency' => CURRENCY_CODE,
    'order_id' => $order['order_number'],
    'amount' => $order['total'],
    'return_url' => OM_RETURN_URL . '?order_id=' . $order_id,
    'cancel_url' => OM_CANCEL_URL . '?order_id=' . $order_id,
    'notif_url' => OM_CALLBACK_URL,
    'lang' => 'fr',
    'reference' => $order['order_number'],
];

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => OM_API_URL . '/webpayment',
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($payment_data),
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . $access_token,
        'Content-Type: application/json',
        'Accept: application/json',
    ],
    CURLOPT_RETURNTRANSFER => true,
]);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http_code === 200 || $http_code === 201) {
    $result = json_decode($response, true);
    
    // Enregistrer le pay_token
    $db = getDB();
    $stmt = $db->prepare("UPDATE payments SET transaction_id = :txn WHERE order_id = :id");
    $stmt->execute([':txn' => $result['pay_token'] ?? '', ':id' => $order_id]);
    
    // Rediriger vers la page de paiement Orange Money
    header('Location: ' . $result['payment_url']);
    exit;
} else {
    setFlashMessage('error', 'Erreur lors de l\'initiation du paiement Orange Money.');
    redirect(SITE_URL . '/payments/om_cancel.php?order_id=' . $order_id);
}
*/

// Mode démonstration
$page_title = 'Paiement Orange Money';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement Orange Money - <?= SITE_NAME ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
    <style>
        .payment-page { min-height: 100vh; display: flex; align-items: center; justify-content: center; background: #f5f5f5; padding: 20px; }
        .payment-card { background: white; border-radius: 16px; padding: 40px; max-width: 500px; width: 100%; box-shadow: 0 10px 40px rgba(0,0,0,0.1); text-align: center; }
        .payment-logo { width: 80px; height: 80px; background: #FF6600; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; }
        .payment-logo i { font-size: 36px; color: white; }
        .payment-card h1 { font-size: 24px; margin-bottom: 10px; }
        .payment-card .amount { font-size: 32px; font-weight: 700; color: #FF6600; margin: 20px 0; }
        .payment-card .order-ref { color: #666; margin-bottom: 30px; }
        .payment-info { background: #f8f9fa; border-radius: 8px; padding: 20px; margin: 20px 0; text-align: left; }
        .payment-info p { margin: 8px 0; font-size: 14px; }
        .payment-actions { margin-top: 30px; display: flex; gap: 15px; justify-content: center; flex-wrap: wrap; }
        .payment-actions .btn { padding: 12px 30px; }
        .demo-notice { background: #fff3cd; border: 1px solid #ffc107; border-radius: 8px; padding: 15px; margin-top: 20px; font-size: 13px; color: #856404; }
        .steps { display: flex; justify-content: center; gap: 10px; margin: 20px 0 10px; flex-wrap: wrap; }
        .step-pill { padding: 8px 12px; border-radius: 999px; background: #f2f2f2; color: #666; font-size: 12px; font-weight: 600; }
        .step-pill.active { background: #FF6600; color: white; }
    </style>
</head>
<body>
    <div class="payment-page">
        <div class="payment-card">
            <div class="payment-logo">
                <i class="fas fa-mobile-alt"></i>
            </div>
            <h1>Orange Money</h1>
            <p class="order-ref">Commande : <strong><?= $order['order_number'] ?></strong></p>
            <div class="amount"><?= formatPrice($order['total']) ?></div>
            
            <div class="payment-info">
                <p><strong>Client :</strong> <?= htmlspecialchars($order['first_name'] . ' ' . $order['last_name']) ?></p>
                <p><strong>Téléphone :</strong> <?= htmlspecialchars($order['phone']) ?></p>
                <p><strong>Livraison :</strong> <?= htmlspecialchars($order['city']) ?></p>
            </div>
            
            <div class="steps">
                <span class="step-pill active">1. Vérification</span>
                <span class="step-pill active">2. Paiement</span>
                <span class="step-pill">3. Confirmation</span>
            </div>

            <div class="payment-actions">
                <a href="<?= SITE_URL ?>/payments/om_return.php?order_id=<?= $order_id ?>&status=success" class="btn btn-gold">
                    <i class="fas fa-check"></i> Simuler paiement réussi
                </a>
                <a href="<?= SITE_URL ?>/payments/om_cancel.php?order_id=<?= $order_id ?>" class="btn btn-outline-dark">
                    Annuler
                </a>
            </div>
            
            <div class="demo-notice">
                <i class="fas fa-info-circle"></i> <strong>Mode démonstration</strong> - En production, le client sera redirigé vers la page de paiement Orange Money. Configurez vos clés API dans <code>includes/config.php</code>.
            </div>
        </div>
    </div>
</body>
</html>
