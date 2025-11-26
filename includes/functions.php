<?php
require_once 'database.php';

function getProducts($limit = null) {
    global $db;
    try {
        $sql = "SELECT * FROM products WHERE stock > 0 ORDER BY created_at DESC";
        if ($limit) {
            $sql .= " LIMIT " . intval($limit);
        }
        $stmt = $db->query($sql);
        return $stmt->fetchAll();
    } catch(Exception $e) {
        error_log("Error getting products: " . $e->getMessage());
        return [];
    }
}

function getProduct($id) {
    global $db;
    try {
        $stmt = $db->query("SELECT * FROM products WHERE id = ?", [$id]);
        return $stmt->fetch();
    } catch(Exception $e) {
        error_log("Error getting product: " . $e->getMessage());
        return false;
    }
}

function addToCart($product_id, $quantity = 1) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    $product = getProduct($product_id);
    if ($product) {
        $product_id = intval($product_id);
        $quantity = intval($quantity);
        
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => floatval($product['price']),
                'quantity' => $quantity,
                'image' => $product['image'] ?? 'image1.jpeg'
            ];
        }
        return true;
    }
    return false;
}

function getCartItems() {
    return $_SESSION['cart'] ?? [];
}

function getCartTotal() {
    $total = 0;
    $cart_items = getCartItems();
    
    foreach ($cart_items as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}

function getCartCount() {
    $cart_items = getCartItems();
    return array_sum(array_column($cart_items, 'quantity'));
}

function generateOrderNumber() {
    return 'ORD' . date('YmdHis') . rand(100, 999);
}

function formatRupiah($number) {
    return 'Rp ' . number_format($number, 0, ',', '.');
}

function generateQRIS($amount, $order_id) {
    // Simulasi data QRIS
    $payload = [
        'amount' => $amount,
        'order_id' => $order_id,
        'merchant_name' => SITE_NAME,
        'timestamp' => time()
    ];
    
    return json_encode($payload);
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}
function getBlogPosts($limit = 6) {
    // Simulasi data blog - ganti dengan query database sesungguhnya
    return [
        [
            'id' => 1,
            'title' => 'Exploring Seminyak Street Like a Local: A Booze-Fueled Tour',
            'excerpt' => "Seminyak is Bali's ultimate playground—where beach vibes meet stylish bars...",
            'image' => 'blog1.jpg',
            'date' => '2024-01-15'
        ],
        // ... tambahkan data blog lainnya
    ];
}
?>
