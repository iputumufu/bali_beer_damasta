<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Handle cart actions
// Support remove via GET to avoid nested form issues in the template
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'remove' && isset($_GET['product_id'])) {
    $pid = intval($_GET['product_id']);
    if (isset($_SESSION['cart'][$pid])) {
        unset($_SESSION['cart'][$pid]);
    }
    header('Location: cart.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] == 'add' && isset($_POST['product_id'])) {
        addToCart(intval($_POST['product_id']), $_POST['quantity'] ?? 1);
    } elseif (isset($_POST['action']) && $_POST['action'] == 'update' && isset($_POST['quantity'])) {
        foreach ($_POST['quantity'] as $product_id => $quantity) {
            $pid = intval($product_id);
            $qty = intval($quantity);
            if ($qty <= 0) {
                unset($_SESSION['cart'][$pid]);
            } else {
                if (isset($_SESSION['cart'][$pid])) {
                    $_SESSION['cart'][$pid]['quantity'] = $qty;
                }
            }
        }
    }

    header('Location: cart.php');
    exit;
}

$cart_items = $_SESSION['cart'] ?? [];
$total = getCartTotal();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
        <script>
        // Prevent double submit on update form
        document.addEventListener('DOMContentLoaded', function(){
            var form = document.querySelector('form[method="post"]');
            if (form) {
                form.addEventListener('submit', function(){
                    var btn = form.querySelector('button[type="submit"]');
                    if (btn) { btn.disabled = true; btn.innerText = 'Memperbarui...'; }
                });
            }
        });
        </script>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php"><?php echo SITE_NAME; ?></a>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Keranjang Belanja</h2>
        
        <?php if (empty($cart_items)): ?>
            <div class="alert alert-info">
                Keranjang belanja Anda kosong.
                <a href="index.php" class="alert-link">Lanjutkan belanja</a>
            </div>
        <?php else: ?>
            <form method="post">
                <input type="hidden" name="action" value="update">
                
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart_items as $item): ?>
                            <tr>
                                <td>
                                    <img src="assets/images/<?php echo $item['image']; ?>" 
                                         alt="<?php echo $item['name']; ?>" 
                                         style="width: 50px; height: 50px; object-fit: cover;">
                                    <?php echo $item['name']; ?>
                                </td>
                                <td><?php echo formatRupiah($item['price']); ?></td>
                                <td>
                                    <input type="number" name="quantity[<?php echo $item['id']; ?>]" 
                                           value="<?php echo $item['quantity']; ?>" 
                                           min="1" class="form-control" style="width: 80px;">
                                </td>
                                <td><?php echo formatRupiah($item['price'] * $item['quantity']); ?></td>
                                <td>
                                    <button type="submit" class="btn btn-sm btn-warning">Update</button>
                                    <a href="cart.php?action=remove&product_id=<?php echo $item['id']; ?>" class="btn btn-sm btn-danger ms-1">Hapus</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                <td colspan="2"><strong><?php echo formatRupiah($total); ?></strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">Lanjutkan Belanja</a>
                    <a href="checkout.php" class="btn btn-primary">Lanjut ke Checkout</a>
                </div>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>