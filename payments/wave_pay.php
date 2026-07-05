<?php
/**
 * Paiement Wave - Initiation du paiement
 * Documentation API Wave : https://docs.wave.com
 */
require_once __DIR__ . '/../includes/functions.php';

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$order = getOrderById($order_id);

if (!$order || $order['payment_method'] !== 'wave') {
    setFlashMessage('error', 'Commande invalide.');
    redirect(SITE_URL . '/pages/cart.php');
}

/**
 * Intégration Wave API
 * 
 * En production, décommentez le code ci-dessous et configurez vos clés API
 * dans le fichier includes/config.php
 * 
 * L'API Wave permet d'initier un paiement et de recevoir un lien de paiement
 * que le client utilisera pour payer via son application Wave.
 */

/*
// Préparer les données pour l'API Wave
$wave_data = [
    'amount' => $order['total'],
    'currency' => CURRENCY_CODE,
    'error_url' => SITE_URL . '/payments/wave_cancel.php?order_id=' . $order_id,
    'success_url' => SITE_URL . '/payments/wave_return.php?order_id=' . $order_id,
    'client_reference' => $order['order_number'],
];

// Appel à l'API Wave
$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => WAVE_API_URL . '/checkout/sessions',
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($wave_data),
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . WAVE_API_KEY,
        'Content-Type: application/json',
    ],
    CURLOPT_RETURNTRANSFER => true,
]);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http_code === 200 || $http_code === 201) {
    $result = json_decode($response, true);
    
    // Enregistrer l'ID de session Wave
    $db = getDB();
    $stmt = $db->prepare("UPDATE payments SET transaction_id = :txn_id WHERE order_id = :order_id");
    $stmt->execute([':txn_id' => $result['id'], ':order_id' => $order_id]);
    
    // Rediriger vers la page de paiement Wave
    header('Location: ' . $result['wave_launch_url']);
    exit;
} else {
    setFlashMessage('error', 'Erreur lors de l\'initiation du paiement Wave. Veuillez réessayer.');
    redirect(SITE_URL . '/payments/wave_cancel.php?order_id=' . $order_id);
}
*/

// Mode démonstration - Afficher la page de simulation de paiement
$page_title = 'Paiement Wave';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement Wave - <?= SITE_NAME ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
    <style>
        .payment-page { min-height: 100vh; display: flex; align-items: center; justify-content: center; background: #f5f5f5; padding: 20px; }
        .payment-card { background: white; border-radius: 16px; padding: 40px; max-width: 500px; width: 100%; box-shadow: 0 10px 40px rgba(0,0,0,0.1); text-align: center; }
        .payment-logo { width: 80px; height: 80px; background: #1DC3C3; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; }
        .payment-logo i { font-size: 36px; color: white; }
        .payment-card h1 { font-size: 24px; margin-bottom: 10px; }
        .payment-card .amount { font-size: 32px; font-weight: 700; color: #1DC3C3; margin: 20px 0; }
        .payment-card .order-ref { color: #666; margin-bottom: 30px; }
        .payment-info { background: #f8f9fa; border-radius: 8px; padding: 20px; margin: 20px 0; text-align: left; }
        .payment-info p { margin: 8px 0; font-size: 14px; }
        .payment-actions { margin-top: 30px; display: flex; gap: 15px; justify-content: center; flex-wrap: wrap; }
        .payment-actions .btn { padding: 12px 30px; }
        .demo-notice { background: #fff3cd; border: 1px solid #ffc107; border-radius: 8px; padding: 15px; margin-top: 20px; font-size: 13px; color: #856404; }
        .steps { display: flex; justify-content: center; gap: 10px; margin: 20px 0 10px; flex-wrap: wrap; }
        .step-pill { padding: 8px 12px; border-radius: 999px; background: #f2f2f2; color: #666; font-size: 12px; font-weight: 600; }
        .step-pill.active { background: #1DC3C3; color: white; }
    </style>
</head>
<body>
    <div class="payment-page">
        <div class="payment-card">
            <div class="payment-logo">
                <i class="fas fa-wave-square"></i>
            </div>
            <h1>Paiement Wave</h1>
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
                <a href="<?= SITE_URL ?>/payments/wave_return.php?order_id=<?= $order_id ?>&status=success" class="btn btn-gold">
                    <i class="fas fa-check"></i> Simuler paiement réussi
                </a>
                <a href="<?= SITE_URL ?>/payments/wave_cancel.php?order_id=<?= $order_id ?>" class="btn btn-outline-dark">
                    Annuler
                </a>
            </div>
            
            <div class="demo-notice">
                <i class="fas fa-info-circle"></i> <strong>Mode démonstration</strong> - En production, le client sera redirigé vers l'application Wave pour effectuer le paiement. Configurez vos clés API Wave dans <code>includes/config.php</code>.
            </div>
        </div>
    </div>
</body>
</html>
