<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$order_id = $_GET['order_id'] ?? 0;
global $db;

$stmt = $db->query("SELECT * FROM orders WHERE id = ?", [$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Berhasil - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php"><?php echo SITE_NAME; ?></a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-6 text-center">
                <div class="card">
                    <div class="card-body py-5">
                        <div class="text-success mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="bi bi-check-circle" viewBox="0 0 16 16">
                                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                <path d="M10.97 4.97a.235.235 0 0 0-.02.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05z"/>
                            </svg>
                        </div>
                        
                        <h2 class="text-success">Pembayaran Berhasil!</h2>
                        <p class="lead">Terima kasih telah berbelanja di <?php echo SITE_NAME; ?></p>
                        
                        <div class="card mt-4">
                            <div class="card-body">
                                <h5>Detail Pesanan</h5>
                                <p><strong>No. Order:</strong> <?php echo $order['order_number']; ?></p>
                                <p><strong>Nama:</strong> <?php echo $order['customer_name']; ?></p>
                                <p><strong>Total:</strong> <?php echo formatRupiah($order['total_amount']); ?></p>
                                <p><strong>Status:</strong> 
                                    <span class="badge bg-success"><?php echo ucfirst($order['status']); ?></span>
                                </p>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <p>Kami akan mengirimkan konfirmasi ke email: <strong><?php echo $order['customer_email']; ?></strong></p>
                            <a href="index.php" class="btn btn-primary">Kembali ke Beranda</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>