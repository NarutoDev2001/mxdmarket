<?php
/**
 * Wave - Webhook Callback
 * 
 * Ce fichier reçoit les notifications de paiement de Wave.
 * URL à configurer dans votre dashboard Wave : https://votresite.com/payments/wave_callback.php
 */
require_once __DIR__ . '/../includes/config.php';

// Vérifier que la requête vient de Wave (en production, vérifier la signature)
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data) {
    http_response_code(400);
    exit('Invalid payload');
}

// Log de la requête pour debug
$log_file = __DIR__ . '/../logs/wave_callback.log';
$log_dir = dirname($log_file);
if (!is_dir($log_dir)) mkdir($log_dir, 0755, true);
file_put_contents($log_file, date('Y-m-d H:i:s') . " - " . $input . "\n", FILE_APPEND);

/**
 * Structure attendue du webhook Wave :
 * {
 *   "type": "checkout.session.completed",
 *   "data": {
 *     "id": "session_id",
 *     "client_reference": "MXD-2024-0001",
 *     "amount": "23000",
 *     "currency": "XOF",
 *     "payment_status": "succeeded",
 *     "transaction_id": "txn_xxx"
 *   }
 * }
 */

if (isset($data['type']) && $data['type'] === 'checkout.session.completed') {
    $session_data = $data['data'] ?? [];
    $order_number = $session_data['client_reference'] ?? '';
    $transaction_id = $session_data['transaction_id'] ?? $session_data['id'] ?? '';
    $payment_status = $session_data['payment_status'] ?? '';
    
    if ($order_number && $payment_status === 'succeeded') {
        $db = getDB();
        
        // Trouver la commande
        $stmt = $db->prepare("SELECT id FROM orders WHERE order_number = :num");
        $stmt->execute([':num' => $order_number]);
        $order = $stmt->fetch();
        
        if ($order) {
            // Mettre à jour le statut
            $db->prepare("UPDATE orders SET payment_status = 'paid', order_status = 'confirmed' WHERE id = :id")
               ->execute([':id' => $order['id']]);
            
            $db->prepare("UPDATE payments SET status = 'success', transaction_id = :txn, response_data = :data WHERE order_id = :id")
               ->execute([':txn' => $transaction_id, ':data' => $input, ':id' => $order['id']]);
        }
    }
}

http_response_code(200);
echo json_encode(['status' => 'ok']);
