<?php
require_once '../includes/config.php';

// Simple QR code generator using external QR services
// Prefer qrserver.com (goqr) since Google Charts QR endpoint may be deprecated.
$data = $_GET['data'] ?? '';

if ($data) {
    // Try qrserver API
    $providerUrl = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=" . urlencode($data);

    $image = @file_get_contents($providerUrl);

    if ($image === false) {
        // Try QuickChart as fallback
        $providerUrl2 = "https://quickchart.io/qr?text=" . urlencode($data) . "&size=300";
        $image = @file_get_contents($providerUrl2);
    }

    if ($image !== false) {
        header('Content-Type: image/png');
        echo $image;
        exit;
    }
}

// Fallback: 1x1 transparent PNG
header('Content-Type: image/png');
echo base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');
?>