<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (!isset($_SESSION['order_id'])) {
    header('Location: checkout.php');
    exit;
}

$order_id = $_SESSION['order_id'];
global $db;

// Get order details
$stmt = $db->query("SELECT * FROM orders WHERE id = ?", [$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    header('Location: checkout.php');
    exit;
}

// Generate QRIS if payment method is QRIS
if ($order['payment_method'] == 'qris' && empty($order['qris_data'])) {
    $qris_data = generateQRIS($order['total_amount'], $order['order_number']);
    
    // Update order with QRIS data
    $db->query("UPDATE orders SET qris_data = ? WHERE id = ?", [$qris_data, $order_id]);
    $order['qris_data'] = $qris_data;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php"><?php echo SITE_NAME; ?></a>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Pembayaran</h2>
        
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Detail Pesanan</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>No. Order:</strong> <?php echo $order['order_number']; ?></p>
                        <p><strong>Nama:</strong> <?php echo $order['customer_name']; ?></p>
                        <p><strong>Total:</strong> <?php echo formatRupiah($order['total_amount']); ?></p>
                        <p><strong>Metode:</strong> 
                            <?php echo strtoupper(str_replace('_', ' ', $order['payment_method'])); ?>
                        </p>
                    </div>
                </div>
                
                <?php if ($order['payment_method'] == 'qris'): ?>
                <div class="card mt-4">
                    <div class="card-header">
                        <h5>Pembayaran QRIS</h5>
                    </div>
                    <div class="card-body text-center">
                        <div id="qris-code">
                            <!-- QR Code akan ditampilkan di sini -->
                            <img src="qr/generate-qr.php?data=<?php echo urlencode($order['qris_data']); ?>" 
                                 alt="QRIS Code" class="img-fluid mb-3">
                        </div>
                        <p>Scan QR code di atas dengan aplikasi e-wallet atau mobile banking Anda</p>
                        
                        <div class="alert alert-info">
                            <small>
                                Pembayaran akan diproses otomatis. Jika sudah bayar, halaman akan otomatis refresh.
                            </small>
                        </div>
                        
                        <!-- Auto-check payment status -->
                        <div id="payment-status" class="mt-3">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Memeriksa status pembayaran...</span>
                            </div>
                            <p class="mt-2">Menunggu pembayaran...</p>
                        </div>
                    </div>
                </div>
                
                <script>
                // Auto-check payment status every 5 seconds
                function checkPaymentStatus() {
                    fetch('process-payment.php?action=check_status&order_id=<?php echo $order_id; ?>')
                        .then(response => response.json())
                        .then(data => {
                            if (data.status === 'paid') {
                                window.location.href = 'success.php?order_id=<?php echo $order_id; ?>';
                            }
                        })
                        .catch(error => console.error('Error:', error));
                }
                
                setInterval(checkPaymentStatus, 5000);
                </script>
                
                <?php elseif ($order['payment_method'] == 'credit_card'): ?>
                <div class="card mt-4">
                    <div class="card-header">
                        <h5>Pembayaran Kartu Kredit</h5>
                    </div>
                    <div class="card-body">
                        <form id="credit-card-form" action="process-payment.php" method="post">
                            <input type="hidden" name="action" value="process_credit_card">
                            <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                            
                            <div class="mb-3">
                                <label for="card_number" class="form-label">Nomor Kartu</label>
                                <input type="text" class="form-control" id="card_number" 
                                       name="card_number" placeholder="1234 5678 9012 3456" required>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="expiry_date" class="form-label">Masa Berlaku</label>
                                    <input type="text" class="form-control" id="expiry_date" 
                                           name="expiry_date" placeholder="MM/YY" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="cvv" class="form-label">CVV</label>
                                    <input type="text" class="form-control" id="cvv" 
                                           name="cvv" placeholder="123" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="card_holder" class="form-label">Nama di Kartu</label>
                                <input type="text" class="form-control" id="card_holder" 
                                       name="card_holder" required>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">Bayar Sekarang</button>
                        </form>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>