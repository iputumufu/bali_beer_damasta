<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

header('Content-Type: application/json');

if ($_GET['action'] == 'check_status') {
    $order_id = $_GET['order_id'];
    
    global $db;
    $stmt = $db->query("SELECT payment_status FROM orders WHERE id = ?", [$order_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo json_encode(['status' => $order['payment_status']]);
    exit;
}

if ($_POST['action'] == 'process_credit_card') {
    $order_id = $_POST['order_id'];
    $card_number = $_POST['card_number'];
    $expiry_date = $_POST['expiry_date'];
    $cvv = $_POST['cvv'];
    $card_holder = $_POST['card_holder'];
    
    // Simulasi proses pembayaran kartu kredit
    // Di production, ini akan integrate dengan payment gateway seperti Midtrans/Stripe
    
    global $db;
    
    try {
        // Simulasi success 80% of the time
        $success = rand(0, 100) < 80;
        
        if ($success) {
            // Update order status
            $db->query(
                "UPDATE orders SET status = 'paid', payment_status = 'success' WHERE id = ?",
                [$order_id]
            );
            
            // Record payment
            $db->query(
                "INSERT INTO payments (order_id, payment_method, amount, status, transaction_id) 
                 VALUES (?, 'credit_card', (SELECT total_amount FROM orders WHERE id = ?), 'success', ?)",
                [$order_id, $order_id, 'CC_' . uniqid()]
            );
            
            // Clear cart
            unset($_SESSION['cart']);
            
            echo json_encode([
                'success' => true,
                'message' => 'Pembayaran berhasil!',
                'redirect' => 'success.php?order_id=' . $order_id
            ]);
        } else {
            // Update order status
            $db->query(
                "UPDATE orders SET status = 'failed', payment_status = 'failed' WHERE id = ?",
                [$order_id]
            );
            
            echo json_encode([
                'success' => false,
                'message' => 'Pembayaran gagal. Silakan coba lagi.'
            ]);
        }
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Terjadi kesalahan: ' . $e->getMessage()
        ]);
    }
    
    exit;
}

// Webhook untuk QRIS (dipanggil oleh payment gateway)
if ($_POST['transaction_status'] ?? false) {
    // Handle Midtrans/webhook callback
    $order_id = $_POST['order_id'];
    $transaction_status = $_POST['transaction_status'];
    $transaction_id = $_POST['transaction_id'];
    
    global $db;
    
    if ($transaction_status == 'settlement') {
        $db->query(
            "UPDATE orders SET status = 'paid', payment_status = 'success' WHERE id = ?",
            [$order_id]
        );
        
        $db->query(
            "INSERT INTO payments (order_id, payment_method, amount, status, transaction_id, raw_response) 
             VALUES (?, 'qris', (SELECT total_amount FROM orders WHERE id = ?), 'success', ?, ?)",
            [$order_id, $order_id, $transaction_id, json_encode($_POST)]
        );
        
        // Clear cart session if exists
        unset($_SESSION['cart']);
    }
    
    http_response_code(200);
    echo "OK";
    exit;
}
?>