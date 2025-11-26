<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit;
}

$cart_items = $_SESSION['cart'];
$total = getCartTotal();

if ($_POST) {
    // Process checkout
    $customer_name = $_POST['customer_name'];
    $customer_email = $_POST['customer_email'];
    $customer_phone = $_POST['customer_phone'];
    $payment_method = $_POST['payment_method'];
    
    // Create order
    global $db;
    $order_number = generateOrderNumber();
    
    try {
        $db->getConnection()->beginTransaction();
        
        // Insert order
        $stmt = $db->query(
            "INSERT INTO orders (order_number, customer_name, customer_email, customer_phone, total_amount, payment_method) 
             VALUES (?, ?, ?, ?, ?, ?)",
            [$order_number, $customer_name, $customer_email, $customer_phone, $total, $payment_method]
        );
        
        $order_id = $db->getConnection()->lastInsertId();
        
        // Insert order items
        foreach ($cart_items as $item) {
            $db->query(
                "INSERT INTO order_items (order_id, product_id, quantity, price) 
                 VALUES (?, ?, ?, ?)",
                [$order_id, $item['id'], $item['quantity'], $item['price']]
            );
        }
        
        $db->getConnection()->commit();
        
        // Redirect to payment page
        $_SESSION['order_id'] = $order_id;
        header('Location: payment.php');
        exit;
        
    } catch (Exception $e) {
        $db->getConnection()->rollBack();
        $error = "Terjadi kesalahan: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php"><?php echo SITE_NAME; ?></a>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Checkout</h2>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5>Informasi Pelanggan</h5>
                    </div>
                    <div class="card-body">
                        <form method="post">
                            <div class="mb-3">
                                <label for="customer_name" class="form-label">Nama Lengkap *</label>
                                <input type="text" class="form-control" id="customer_name" name="customer_name" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="customer_email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="customer_email" name="customer_email" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="customer_phone" class="form-label">No. Telepon *</label>
                                <input type="tel" class="form-control" id="customer_phone" name="customer_phone" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Metode Pembayaran *</label>
                                <div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_method" 
                                               id="qris" value="qris" checked>
                                        <label class="form-check-label" for="qris">
                                            QRIS
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_method" 
                                               id="credit_card" value="credit_card">
                                        <label class="form-check-label" for="credit_card">
                                            Kartu Kredit
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Lanjut ke Pembayaran</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Ringkasan Pesanan</h5>
                    </div>
                    <div class="card-body">
                        <?php foreach ($cart_items as $item): ?>
                            <div class="d-flex justify-content-between mb-2">
                                <span><?php echo $item['name']; ?> (x<?php echo $item['quantity']; ?>)</span>
                                <span><?php echo formatRupiah($item['price'] * $item['quantity']); ?></span>
                            </div>
                        <?php endforeach; ?>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <strong>Total:</strong>
                            <strong><?php echo formatRupiah($total); ?></strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>