<?php
/**
 * Orange Money - Webhook Callback (Notification URL)
 * 
 * Ce fichier reçoit les notifications de paiement d'Orange Money.
 * URL à configurer dans votre dashboard Orange Developer.
 */
require_once __DIR__ . '/../includes/config.php';

$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Log
$log_file = __DIR__ . '/../logs/om_callback.log';
$log_dir = dirname($log_file);
if (!is_dir($log_dir)) mkdir($log_dir, 0755, true);
file_put_contents($log_file, date('Y-m-d H:i:s') . " - " . $input . "\n", FILE_APPEND);

if (!$data) {
    http_response_code(400);
    exit('Invalid payload');
}

/**
 * Structure attendue du callback Orange Money :
 * {
 *   "status": "SUCCESS",
 *   "order_id": "MXD-2024-0001",
 *   "pay_token": "xxx",
 *   "txnid": "MP123456789",
 *   "amount": "23000",
 *   "currency": "XOF"
 * }
 */

$status = $data['status'] ?? '';
$order_number = $data['order_id'] ?? '';
$txn_id = $data['txnid'] ?? '';

if ($order_number && strtoupper($status) === 'SUCCESS') {
    $db = getDB();
    
    $stmt = $db->prepare("SELECT id FROM orders WHERE order_number = :num");
    $stmt->execute([':num' => $order_number]);
    $order = $stmt->fetch();
    
    if ($order) {
        $db->prepare("UPDATE orders SET payment_status = 'paid', order_status = 'confirmed' WHERE id = :id")
           ->execute([':id' => $order['id']]);
        
        $db->prepare("UPDATE payments SET status = 'success', transaction_id = :txn, response_data = :data WHERE order_id = :id")
           ->execute([':txn' => $txn_id, ':data' => $input, ':id' => $order['id']]);
    }
} elseif ($order_number && strtoupper($status) === 'FAILED') {
    $db = getDB();
    $stmt = $db->prepare("SELECT id FROM orders WHERE order_number = :num");
    $stmt->execute([':num' => $order_number]);
    $order = $stmt->fetch();
    
    if ($order) {
        $db->prepare("UPDATE payments SET status = 'failed', response_data = :data WHERE order_id = :id")
           ->execute([':data' => $input, ':id' => $order['id']]);
    }
}

http_response_code(200);
echo json_encode(['status' => 'received']);
