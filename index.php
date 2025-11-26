<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$products = getProducts(12);
$blogPosts = getBlogPosts(6); // Fungsi untuk mendapatkan post blog
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Beranda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<style>
    /* Navbar Styles */
    .custom-navbar {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        padding: 15px 0;
        transition: all 0.3s ease;
    }
    
    .navbar-brand {
        font-size: 1.8rem;
        font-weight: 700;
        color: #2c3e50 !important;
        transition: transform 0.3s ease;
    }
    
    .navbar-brand:hover {
        transform: scale(1.05);
    }
    
    .nav-link {
        font-weight: 500;
        color: #2c3e50 !important;
        margin: 0 10px;
        padding: 8px 16px !important;
        border-radius: 25px;
        transition: all 0.3s ease;
        position: relative;
    }
    
    .nav-link:hover {
        color: #e74c3c !important;
        background: rgba(231, 76, 60, 0.1);
    }
    
    .nav-link.active {
        color: #e74c3c !important;
        background: rgba(231, 76, 60, 0.1);
    }
    
    .nav-link::after {
        content: '';
        position: absolute;
        width: 0;
        height: 2px;
        bottom: 0;
        left: 50%;
        background-color: #e74c3c;
        transition: all 0.3s ease;
    }
    
    .nav-link:hover::after,
    .nav-link.active::after {
        width: 100%;
        left: 0;
    }
    
    .cart-btn {
        background: linear-gradient(135deg, #e74c3c, #c0392b);
        color: white !important;
        border: none;
        padding: 10px 25px !important;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s ease;
        margin-left: 10px;
    }
    
    .cart-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(231, 76, 60, 0.4);
        color: white !important;
    }
    
    .cart-badge {
        background-color: #f1c40f;
        color: #2c3e50;
        border-radius: 50%;
        padding: 2px 6px;
        font-size: 0.75rem;
        font-weight: bold;
        margin-left: 5px;
    }
    
    .navbar-toggler {
        border: none;
        padding: 4px 8px;
    }
    
    .navbar-toggler:focus {
        box-shadow: none;
    }
    
    .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%2844, 62, 80, 0.8%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
    }
    
    /* Hero Section */
    .hero-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 120px 0 80px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    
    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><polygon fill="rgba(255,255,255,0.05)" points="0,1000 1000,0 1000,1000"/></svg>');
        background-size: cover;
    }
    
    .hero-title {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 1rem;
        position: relative;
    }
    
    .hero-subtitle {
        font-size: 1.3rem;
        margin-bottom: 2rem;
        opacity: 0.9;
        position: relative;
    }
    
    .hero-button {
        background: #e74c3c;
        color: white;
        padding: 12px 30px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        position: relative;
    }
    
    .hero-button:hover {
        background: #c0392b;
        transform: translateY(-2px);
        color: white;
    }
    
    /* Experience Section */
    .experience-section {
        background: #ffffff;
        padding: 80px 0;
    }
    
    .section-badge {
        color: #e74c3c;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 3px;
        text-transform: uppercase;
        margin-bottom: 15px;
        display: block;
    }
    
    .section-title {
        color: #2c3e50;
        font-size: 36px;
        font-weight: 700;
        line-height: 1.2;
        margin-bottom: 30px;
        position: relative;
    }
    
    .section-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 0;
        width: 60px;
        height: 3px;
        background: #e74c3c;
        border-radius: 2px;
    }
    
    .description-content {
        margin-top: 30px;
    }
    
    .description-paragraph {
        color: #5a6c7d;
        font-size: 16px;
        line-height: 1.8;
        margin-bottom: 20px;
        text-align: left;
    }
    
    .drink-categories-side {
        padding-left: 40px;
    }
    
    .drink-categories-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 15px;
        max-width: 400px;
        margin: 0 auto;
    }
    
    .drink-category-item {
        display: flex;
        align-items: center;
        padding: 20px 25px;
        background: #f8f9fa;
        border-radius: 12px;
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .drink-category-item:hover {
        background: #ffffff;
        border-color: #e74c3c;
        transform: translateX(10px);
        box-shadow: 0 5px 20px rgba(231, 76, 60, 0.15);
    }
    
    .drink-icon-wrapper {
        width: 50px;
        height: 50px;
        background: #e74c3c;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 20px;
        flex-shrink: 0;
    }
    
    .drink-icon {
        font-size: 24px;
        color: white;
    }
    
    .drink-text-wrapper {
        flex: 1;
    }
    
    .drink-title {
        color: #2c3e50;
        font-size: 18px;
        font-weight: 700;
        margin: 0;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    /* Packages Section */
    .packages-section {
        background: linear-gradient(135deg, #1a2a3a 0%, #2c3e50 100%);
        color: white;
        padding: 80px 0;
        position: relative;
        overflow: hidden;
    }
    
    .packages-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 100%;
        height: 100%;
        background: radial-gradient(circle, rgba(231, 76, 60, 0.1) 0%, transparent 70%);
    }
    
    .packages-title {
        font-size: 2.5rem;
        font-weight: 700;
        letter-spacing: 3px;
        text-transform: uppercase;
        margin-bottom: 1rem;
        color: #ffffff;
        position: relative;
    }
    
    .time-duration {
        font-size: 1.3rem;
        font-weight: 600;
        color: #e74c3c;
        letter-spacing: 2px;
        text-transform: uppercase;
        position: relative;
    }
    
    .times-grid {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 3rem;
        margin-top: 3rem;
        position: relative;
    }
    
    .time-slot {
        text-align: center;
        position: relative;
    }
    
    .time-slot::after {
        content: '-';
        position: absolute;
        right: -2rem;
        top: 50%;
        transform: translateY(-50%);
        font-size: 2rem;
        color: #e74c3c;
        font-weight: bold;
    }
    
    .time-slot:last-child::after {
        display: none;
    }
    
    .time-number {
        font-size: 4rem;
        font-weight: 800;
        line-height: 1;
        color: #e74c3c;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }
    
    .time-period {
        font-size: 1.5rem;
        font-weight: 600;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #ffffff;
        margin-top: 0.5rem;
    }
    
    .sunset-section {
        margin-top: 3rem;
        padding-top: 2rem;
        border-top: 2px solid #34495e;
        position: relative;
    }
    
    .sunset-label {
        font-size: 1.5rem;
        font-weight: 600;
        color: #f39c12;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 0.5rem;
    }
    
    .sunset-name {
        font-size: 1.2rem;
        font-weight: 500;
        color: #bdc3c7;
        font-style: italic;
    }
    
    /* Products Section */
    .products-section {
        background: #f8f9fa;
        padding: 80px 0;
    }
    
    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
    }
    
    .product-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    
    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    }
    
    .card-image-container {
        height: 200px;
        overflow: hidden;
    }
    
    .product-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    
    .product-card:hover .product-image {
        transform: scale(1.1);
    }
    
    .card-body {
        padding: 1.5rem;
    }
    
    .product-name {
        font-size: 1.3rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }
    
    .product-description {
        color: #5a6c7d;
        font-size: 0.95rem;
        line-height: 1.5;
        margin-bottom: 1rem;
    }
    
    .product-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
    }
    
    .product-price {
        font-size: 1.4rem;
        font-weight: 700;
        color: #e74c3c;
        margin: 0;
    }
    
    .quantity-input {
        margin-bottom: 0.5rem;
    }
    
    .quantity-field {
        width: 80px;
        padding: 0.5rem;
        border: 1px solid #bdc3c7;
        border-radius: 5px;
        text-align: center;
    }
    
    .add-to-cart-btn {
        background: linear-gradient(135deg, #e74c3c, #c0392b);
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
        width: 100%;
    }
    
    .add-to-cart-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(231, 76, 60, 0.4);
    }
    
    /* Blog Section */
    .blog-section {
        background: #ffffff;
        padding: 80px 0;
    }
    
    .blog-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
    }
    
    .blog-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        height: 100%;
    }
    
    .blog-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    }
    
    .blog-image-container {
        height: 200px;
        overflow: hidden;
    }
    
    .blog-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    
    .blog-card:hover .blog-image {
        transform: scale(1.1);
    }
    
    .blog-content {
        padding: 1.5rem;
    }
    
    .blog-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 1rem;
        line-height: 1.4;
    }
    
    .blog-excerpt {
        color: #5a6c7d;
        font-size: 0.95rem;
        line-height: 1.6;
        margin-bottom: 1.5rem;
    }
    
    .read-more-btn {
        background: transparent;
        color: #e74c3c;
        border: 2px solid #e74c3c;
        padding: 0.5rem 1.5rem;
        border-radius: 25px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-block;
    }
    
    .read-more-btn:hover {
        background: #e74c3c;
        color: white;
        transform: translateY(-2px);
    }
    
    /* Footer */
    .custom-footer {
        background: #2c3e50;
        color: white;
        padding: 2rem 0;
        text-align: center;
    }
    
    /* Responsive Design */
    @media (max-width: 991px) {
        .nav-link {
            margin: 5px 0;
            text-align: center;
        }
        
        .cart-btn {
            margin: 10px 0 0 0;
            text-align: center;
            display: block;
        }
        
        .drink-categories-side {
            padding-left: 0;
            margin-top: 40px;
        }
        
        .drink-categories-grid {
            max-width: 100%;
        }
        
        .section-title {
            font-size: 32px;
        }
        
        .hero-title {
            font-size: 2.5rem;
        }
        
        .blog-grid {
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        }
    }
    
    @media (max-width: 768px) {
        .experience-section {
            padding: 60px 0;
        }
        
        .section-title {
            font-size: 28px;
        }
        
        .drink-category-item {
            padding: 15px 20px;
        }
        
        .drink-icon-wrapper {
            width: 45px;
            height: 45px;
            margin-right: 15px;
        }
        
        .drink-icon {
            font-size: 20px;
        }
        
        .drink-title {
            font-size: 16px;
        }
        
        .packages-title {
            font-size: 2rem;
            letter-spacing: 2px;
        }
        
        .times-grid {
            gap: 2rem;
        }
        
        .time-slot::after {
            right: -1.5rem;
            font-size: 1.5rem;
        }
        
        .time-number {
            font-size: 3rem;
        }
        
        .time-period {
            font-size: 1.2rem;
        }
        
        .hero-title {
            font-size: 2rem;
        }
        
        .hero-subtitle {
            font-size: 1.1rem;
        }
        
        .product-footer {
            flex-direction: column;
            align-items: stretch;
        }
        
        .blog-grid {
            grid-template-columns: 1fr;
        }
    }
    
    @media (max-width: 576px) {
        .section-title {
            font-size: 24px;
        }
        
        .section-badge {
            font-size: 12px;
            letter-spacing: 2px;
        }
        
        .description-paragraph {
            font-size: 14px;
        }
        
        .drink-category-item {
            padding: 12px 15px;
        }
        
        .packages-section {
            padding: 60px 0;
        }
        
        .packages-title {
            font-size: 1.5rem;
            letter-spacing: 1px;
        }
        
        .time-duration {
            font-size: 1.1rem;
        }
        
        .times-grid {
            gap: 1.5rem;
            flex-direction: column;
        }
        
        .time-slot::after {
            content: '';
            display: none;
        }
        
        .time-number {
            font-size: 2.5rem;
        }
        
        .time-period {
            font-size: 1rem;
        }
        
        .sunset-label {
            font-size: 1.2rem;
        }
        
        .sunset-name {
            font-size: 1rem;
        }
        
        .hero-title {
            font-size: 1.8rem;
        }
        
        .products-grid {
            grid-template-columns: 1fr;
        }
    }
    .custom-footer {
        background: #1a2530;
        color: white;
        padding: 3rem 0 1rem;
        text-align: center;
    }

    .footer-content {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .footer-brand {
        text-align: left;
    }

    .footer-brand h4 {
        color: #e74c3c;
        margin-bottom: 1rem;
    }

    .footer-links {
        text-align: left;
    }

    .footer-links h5 {
        color: #f39c12;
        margin-bottom: 1rem;
    }

    .footer-links ul {
        list-style: none;
        padding: 0;
    }

    .footer-links li {
        margin-bottom: 0.5rem;
    }

    .footer-links a {
        color: #bdc3c7;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .footer-links a:hover {
        color: #e74c3c;
    }

    /* Responsive Design untuk Contact Section */
    @media (max-width: 768px) {
        .contact-title {
            font-size: 2rem;
        }
        
        .contact-subtitle {
            font-size: 1.1rem;
        }
        
        .contact-grid {
            grid-template-columns: 1fr;
        }
        
        .brand-tagline {
            font-size: 1.5rem;
        }
        
        .footer-content {
            grid-template-columns: 1fr;
            text-align: center;
        }
        
        .footer-brand,
        .footer-links {
            text-align: center;
        }
    }

    @media (max-width: 576px) {
        .contact-section {
            padding: 60px 0;
        }
        
        .contact-title {
            font-size: 1.8rem;
        }
        
        .contact-card {
            padding: 1.5rem;
        }
        
        .brand-tagline {
            font-size: 1.3rem;
        }
        
        .whatsapp-btn {
            padding: 12px 25px;
            font-size: 1rem;
        }
    }
    .custom-footer {
        background: linear-gradient(135deg, #1a2a3a 0%, #2c3e50 100%);
        color: white;
        padding: 60px 0 20px;
        position: relative;
        overflow: hidden;
    }

    .custom-footer::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><polygon fill="rgba(231, 76, 60, 0.05)" points="0,0 1000,1000 0,1000"/></svg>');
        background-size: cover;
    }

    .footer-content {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 3rem;
        margin-bottom: 3rem;
        position: relative;
    }

    .footer-brand {
        text-align: left;
    }

    .footer-brand h4 {
        color: #e74c3c;
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
    }

    .footer-brand p {
        color: #bdc3c7;
        line-height: 1.6;
        margin-bottom: 1.5rem;
    }

    .footer-links {
        text-align: left;
    }

    .footer-links h5 {
        color: #f39c12;
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .footer-links ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-links li {
        margin-bottom: 0.8rem;
    }

    .footer-links a {
        color: #bdc3c7;
        text-decoration: none;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .footer-links a:hover {
        color: #e74c3c;
        transform: translateX(5px);
    }

    .social-links {
        display: flex;
        gap: 1rem;
        margin-top: 1rem;
    }

    .social-link {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        color: #bdc3c7;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .social-link:hover {
        background: #e74c3c;
        color: white;
        transform: translateY(-3px);
    }

    .contact-info {
        text-align: left;
    }

    .contact-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        margin-bottom: 1rem;
        color: #bdc3c7;
    }

    .contact-icon {
        color: #e74c3c;
        font-size: 1.2rem;
        margin-top: 0.2rem;
        min-width: 20px;
    }

    .contact-text {
        flex: 1;
    }

    .contact-text strong {
        color: #f39c12;
        display: block;
        margin-bottom: 0.2rem;
    }

    .footer-bottom {
        border-top: 1px solid #34495e;
        padding-top: 2rem;
        text-align: center;
        position: relative;
    }

    .copyright {
        color: #95a5a6;
        font-size: 0.9rem;
        margin: 0;
    }

    .payment-methods {
        display: flex;
        justify-content: center;
        gap: 1rem;
        margin-top: 1rem;
        flex-wrap: wrap;
    }

    .payment-method {
        background: rgba(255, 255, 255, 0.1);
        padding: 0.5rem 1rem;
        border-radius: 5px;
        color: #bdc3c7;
        font-size: 0.8rem;
        font-weight: 600;
    }

    /* Responsive Design untuk Footer */
    @media (max-width: 768px) {
        .footer-content {
            grid-template-columns: 1fr;
            gap: 2rem;
            text-align: center;
        }
        
        .footer-brand,
        .footer-links,
        .contact-info {
            text-align: center;
        }
        
        .footer-links a {
            justify-content: center;
        }
        
        .social-links {
            justify-content: center;
        }
        
        .contact-item {
            justify-content: center;
            text-align: center;
        }
    }

    @media (max-width: 576px) {
        .custom-footer {
            padding: 40px 0 20px;
        }
        
        .footer-brand h4 {
            font-size: 1.5rem;
            justify-content: center;
        }
        
        .footer-links h5 {
            font-size: 1.1rem;
        }
        
        .payment-methods {
            gap: 0.5rem;
        }
        
        .payment-method {
            padding: 0.4rem 0.8rem;
            font-size: 0.7rem;
        }
    }
    .hero-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #e74c3c 100%);
    color: white;
    padding: 150px 0 100px;
    text-align: center;
    position: relative;
    overflow: hidden;
    min-height: 100vh;
    display: flex;
    align-items: center;
}

.hero-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: 
        radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.3) 0%, transparent 50%),
        radial-gradient(circle at 40% 40%, rgba(120, 219, 255, 0.2) 0%, transparent 50%);
    animation: gradientShift 8s ease-in-out infinite;
}

.hero-title {
    font-size: 4rem;
    font-weight: 800;
    margin-bottom: 2rem;
    position: relative;
    background: linear-gradient(45deg, #fff, #f39c12, #e74c3c);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    text-shadow: 0 5px 15px rgba(0,0,0,0.2);
    animation: titleGlow 3s ease-in-out infinite alternate;
}

.hero-animation {
    position: relative;
    height: 120px;
    margin: 3rem 0;
}

.floating-beer,
.floating-car,
.floating-music,
.floating-party,
.floating-star {
    position: absolute;
    font-size: 3rem;
    animation-duration: 6s;
    animation-iteration-count: infinite;
    animation-timing-function: ease-in-out;
}

.floating-beer {
    left: 10%;
    animation-name: floatBeer;
    animation-delay: 0s;
}

.floating-car {
    left: 25%;
    animation-name: floatCar;
    animation-delay: 1s;
}

.floating-music {
    left: 40%;
    animation-name: floatMusic;
    animation-delay: 2s;
}

.floating-party {
    left: 60%;
    animation-name: floatParty;
    animation-delay: 3s;
}

.floating-star {
    left: 80%;
    animation-name: floatStar;
    animation-delay: 4s;
}

.hero-button {
    background: linear-gradient(135deg, #e74c3c, #c0392b);
    color: white;
    padding: 15px 40px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 700;
    font-size: 1.2rem;
    transition: all 0.4s ease;
    display: inline-flex;
    align-items: center;
    gap: 15px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(231, 76, 60, 0.4);
    border: 2px solid rgba(255,255,255,0.2);
}

.hero-button::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s ease;
}

.hero-button:hover::before {
    left: 100%;
}

.hero-button:hover {
    transform: translateY(-5px) scale(1.05);
    box-shadow: 0 15px 40px rgba(231, 76, 60, 0.6);
}

.button-arrow {
    transition: transform 0.3s ease;
}

.hero-button:hover .button-arrow {
    transform: translateX(10px) rotate(90deg);
}

.hero-waves {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 100px;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none"><path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".25" fill="white"/><path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z" opacity=".5" fill="white"/><path d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z" fill="white"/></svg>');
    background-size: cover;
    animation: waveMove 10s linear infinite;
}

/* Animations */
@keyframes gradientShift {
    0%, 100% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
}

@keyframes titleGlow {
    0% {
        text-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    100% {
        text-shadow: 0 5px 25px rgba(231, 76, 60, 0.4);
    }
}

@keyframes floatBeer {
    0%, 100% {
        transform: translateY(0px) rotate(0deg);
    }
    25% {
        transform: translateY(-30px) rotate(10deg);
    }
    50% {
        transform: translateY(-15px) rotate(-5deg);
    }
    75% {
        transform: translateY(-25px) rotate(5deg);
    }
}

@keyframes floatCar {
    0%, 100% {
        transform: translateY(0px) translateX(0px);
    }
    25% {
        transform: translateY(-25px) translateX(10px);
    }
    50% {
        transform: translateY(-10px) translateX(-5px);
    }
    75% {
        transform: translateY(-20px) translateX(5px);
    }
}

@keyframes floatMusic {
    0%, 100% {
        transform: translateY(0px) scale(1);
    }
    25% {
        transform: translateY(-35px) scale(1.1);
    }
    50% {
        transform: translateY(-20px) scale(0.9);
    }
    75% {
        transform: translateY(-30px) scale(1.05);
    }
}

@keyframes floatParty {
    0%, 100% {
        transform: translateY(0px) rotate(0deg);
    }
    25% {
        transform: translateY(-40px) rotate(20deg);
    }
    50% {
        transform: translateY(-25px) rotate(-10deg);
    }
    75% {
        transform: translateY(-35px) rotate(10deg);
    }
}

@keyframes floatStar {
    0%, 100% {
        transform: translateY(0px) scale(1);
    }
    25% {
        transform: translateY(-45px) scale(1.2);
    }
    50% {
        transform: translateY(-30px) scale(0.8);
    }
    75% {
        transform: translateY(-40px) scale(1.1);
    }
}

@keyframes waveMove {
    0% {
        transform: translateX(0);
    }
    100% {
        transform: translateX(-50px);
    }
}

/* Responsive Design */
@media (max-width: 768px) {
    .hero-section {
        padding: 120px 0 80px;
        min-height: 80vh;
    }
    
    .hero-title {
        font-size: 2.5rem;
    }
    
    .floating-beer,
    .floating-car,
    .floating-music,
    .floating-party,
    .floating-star {
        font-size: 2rem;
    }
    
    .hero-animation {
        height: 80px;
        margin: 2rem 0;
    }
    
    .hero-button {
        padding: 12px 30px;
        font-size: 1.1rem;
    }
}

@media (max-width: 576px) {
    .hero-title {
        font-size: 2rem;
    }
    
    .floating-beer,
    .floating-car,
    .floating-music,
    .floating-party,
    .floating-star {
        font-size: 1.5rem;
    }
    
    .hero-animation {
        height: 60px;
    }
}
</style>

</style>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light custom-navbar sticky-top">
        <div class="container">
            <!-- Brand Logo -->
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="fas fa-ship me-2"></i><?php echo htmlspecialchars(SITE_NAME); ?>
            </a>
            
            <!-- Mobile Toggle Button -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                    data-bs-target="#navbarMain" aria-controls="navbarMain" 
                    aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <!-- Navigation Items -->
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="index.php">
                            Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">
                            What is Dabooze Cruise
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#pricing">
                            Pricing
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#route">
                            Route
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#blog">
                            Blog
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">
                            Contact
                        </a>
                    </li>
                </ul>
                
                <!-- Cart Button -->
                <div class="navbar-nav">
                    <a class="nav-link cart-btn position-relative" href="cart.php">
                        <i class="fas fa-shopping-cart me-2"></i>Keranjang
                        <span class="cart-badge position-absolute top-0 start-100 translate-middle" 
                              id="cart-count">
                            <?php echo getCartCount(); ?>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
    <div class="container text-center">
        <h1 class="hero-title">Welcome To <?php echo SITE_NAME; ?></h1>
        <div class="hero-animation">
            <div class="floating-beer">🍺</div>
            <div class="floating-car">🚗</div>
            <div class="floating-music">🎵</div>
            <div class="floating-party">🎉</div>
            <div class="floating-star">⭐</div>
        </div>
        <a href="#products" class="hero-button">
            <span>Explore Products</span>
            <div class="button-arrow">➡️</div>
        </a>
    </div>
    <div class="hero-waves"></div>
</section>

    <!-- Experience Section -->
    <section class="experience-section py-5" id="about">
        <div class="container">
            <div class="row align-items-center">
                <!-- Text Content Side -->
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="text-content">
                        <h6 class="section-badge">CHOOSE YOUR EXPERIENCE</h6>
                        <h2 class="section-title">What Is Damasta Booze Cruise!</h2>
                        
                        <div class="description-content">
                            <p class="description-paragraph">
                                The Damasta Booze Cruise is a unique mobile bar on wheels, offering an exciting and all-inclusive 2-hour ride through the vibrant streets of Seminyak, Bali!
                            </p>
                            
                            <p class="description-paragraph">
                                Hop aboard and soak in the lively atmosphere as you cruise through Bali's bustling streets, enjoying ice-cold drinks, Beers, and great music. Whether you're celebrating a special occasion, hosting a party, or simply looking for a fun way to explore around Seminyak – Bali, the Damasta Booze Cruise promises a one-of-a-kind adventure.
                            </p>
                            
                            <p class="description-paragraph">
                                With seating for 12 guests, every package includes: unlimited drinks, snacks, a professional driver and with a friendly hostess. As the largest, safest, and most comfortable beer car in Bali, we guarantee an unforgettable experience!
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Drink Categories Side -->
                <div class="col-lg-6">
                    <div class="drink-categories-side">
                        <div class="drink-categories-grid">
                            <div class="drink-category-item">
                                <div class="drink-icon-wrapper">
                                    <span class="drink-icon">🍺</span>
                                </div>
                                <div class="drink-text-wrapper">
                                    <h4 class="drink-title">BEER</h4>
                                </div>
                            </div>
                            
                            <div class="drink-category-item">
                                <div class="drink-icon-wrapper">
                                    <span class="drink-icon">🥤</span>
                                </div>
                                <div class="drink-text-wrapper">
                                    <h4 class="drink-title">DAMUSHY</h4>
                                </div>
                            </div>
                            
                            <div class="drink-category-item">
                                <div class="drink-icon-wrapper">
                                    <span class="drink-icon">🍹</span>
                                </div>
                                <div class="drink-text-wrapper">
                                    <h4 class="drink-title">SOFT DRINK</h4>
                                </div>
                            </div>
                            
                            <div class="drink-category-item">
                                <div class="drink-icon-wrapper">
                                    <span class="drink-icon">🍷</span>
                                </div>
                                <div class="drink-text-wrapper">
                                    <h4 class="drink-title">WINE</h4>
                                </div>
                            </div>
                            
                            <div class="drink-category-item">
                                <div class="drink-icon-wrapper">
                                    <span class="drink-icon">🧊</span>
                                </div>
                                <div class="drink-text-wrapper">
                                    <h4 class="drink-title">MOCKTAIL SLUSHY</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Packages Section -->
   

    <!-- Products Section -->
     <section id="products" class="products-section">
        
        <div class="container" id="pricing">
            <h2 class="section-title">BOOZE PACKAGES & TIMES 2 HOURS</h2>
            
            <?php if (empty($products)): ?>
                <div class="alert alert-warning text-center">
                    <h4>Belum ada produk tersedia</h4>
                    <p class="mb-0">Silakan tambahkan produk melalui admin panel.</p>
                </div>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach ($products as $product): ?>
                    <div class="product-card">
                           <div class="card-image-container">
                           <img src="assets/images/image1.jpeg"<?php echo $product['image'] ?? 'default.jpg'; ?>" 
                               class="product-image" 
                               alt="<?php echo htmlspecialchars($product['name']); ?>"
                               onerror="this.onerror=null;this.src='data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAASwAAAEsAQAAAABuKk9dAAAAAnRSTlMAAHaTzTgAAABDSURBVHja7cEBAQAAAIIg/69uF4gAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAwE8GXgABmF0V8wAAAABJRU5ErkJggg=='">
                        </div>
                        <div class="card-body">
                            <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="product-description">
                                <?php echo substr($product['description'] ?? 'No description', 0, 100); ?>...
                            </p>
                            <div class="product-footer">
                                <p class="product-price"><?php echo formatRupiah($product['price']); ?></p>
                                <form method="post" action="cart.php">
                                    <input type="hidden" name="action" value="add">
                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                    <div class="quantity-input">
                                        <input type="number" name="quantity" value="1" min="1" 
                                               class="quantity-field">
                                    </div>
                                    <button type="submit" class="add-to-cart-btn">
                                        + Tambah ke Keranjang
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        <br><br>
        <br><br>
         <div class="container" id="route">
            <h3 style="text-align:center;">Route Not Available</h3>
            <?php if (empty($routes)): ?>
                <div class="alert alert-warning text-center">
                    <h4>No routes available yet</h4>
                    <p class="mb-0">Please add routes through the admin panel.</p>
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($routes as $route): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">    
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($route['name']); ?></h5>
                                <p class="card-text"><?php echo substr($route['description'] ?? 'No description', 0, 100); ?>...</p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>  
    </section>


    <!-- Blog Section -->
    <section class="blog-section" id="blog">
        <div class="container">
            <h2 class="section-title text-center">Latest from Our Blog</h2>
            <p class="text-center text-muted mb-5">Discover the latest tips, stories, and experiences from Damasta Booze Cruise</p>
            
            <div class="blog-grid">
                <!-- Blog Post 1 -->
                <div class="blog-card">
                    <div class="blog-image-container">
                        <img src="https://images.unsplash.com/photo-1552733407-5d5c46c3bb3b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1200&q=80" 
                             alt="Exploring Seminyak Street" class="blog-image">
                    </div>
                    <div class="blog-content">
                        <h3 class="blog-title">Exploring Seminyak Street Like a Local: A Booze-Fueled Tour</h3>
                        <p class="blog-excerpt">
                            Seminyak is Bali's ultimate playground—where beach vibes meet stylish bars, hidden speakeasies, and street-side drink stalls that keep the good times rolling...
                        </p>
                        <a href="#" class="read-more-btn">Continue reading →</a>
                    </div>
                </div>

                <!-- Blog Post 2 -->
                <div class="blog-card">
                    <div class="blog-image-container">
                        <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1200&q=80" 
                             alt="Music & Booze" class="blog-image">
                    </div>
                    <div class="blog-content">
                        <h3 class="blog-title">Music & Booze: The Best Playlists for Your Beer Car Experience</h3>
                        <p class="blog-excerpt">
                            There's something magical about the perfect combination of music, good company, and a cold beer—especially when you're on the road...
                        </p>
                        <a href="#" class="read-more-btn">Continue reading →</a>
                    </div>
                </div>

                <!-- Blog Post 3 -->
                <div class="blog-card">
                    <div class="blog-image-container">
                        <img src="https://images.unsplash.com/photo-1470337458703-46ad1756a187?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1200&q=80" 
                             alt="Cocktails & Beers" class="blog-image">
                    </div>
                    <div class="blog-content">
                        <h3 class="blog-title">Best Cocktails & Beers to Enjoy on a Bali Beer Car Ride</h3>
                        <p class="blog-excerpt">
                            Bali's nightlife is legendary, but there's nothing quite like cruising through Seminyak, Canggu, or Kuta in a Bali Beer Car...
                        </p>
                        <a href="#" class="read-more-btn">Continue reading →</a>
                    </div>
                </div>

                <!-- Blog Post 4 -->
                <div class="blog-card">
                    <div class="blog-image-container">
                        <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1200&q=80" 
                             alt="Seminyak Streets" class="blog-image">
                    </div>
                    <div class="blog-content">
                        <h3 class="blog-title">The Best Way to Experience Seminyak's Streets: A Beer Car Ride</h3>
                        <p class="blog-excerpt">
                            Seminyak, Bali, is famous for its vibrant nightlife, stylish beach clubs, and bustling streets lined with trendy restaurants, boutiques, and...
                        </p>
                        <a href="#" class="read-more-btn">Continue reading →</a>
                    </div>
                </div>

                <!-- Blog Post 5 -->
                <div class="blog-card">
                    <div class="blog-image-container">
                        <img src="https://images.unsplash.com/photo-1560512823-829485b8bf24?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1200&q=80" 
                             alt="Party Planning" class="blog-image">
                    </div>
                    <div class="blog-content">
                        <h3 class="blog-title">How to Plan the Perfect Party on Wheels: Beer Car Edition</h3>
                        <p class="blog-excerpt">
                            Planning a memorable party in Bali? Take it to the streets! Discover how to organize the ultimate mobile celebration with our beer car...
                        </p>
                        <a href="#" class="read-more-btn">Continue reading →</a>
                    </div>
                </div>

                <!-- Blog Post 6 -->
                <div class="blog-card">
                    <div class="blog-image-container">
                        <img src="https://images.unsplash.com/photo-1514933651103-005eec06c04b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1200&q=80" 
                             alt="Bali Nightlife" class="blog-image">
                    </div>
                    <div class="blog-content">
                        <h3 class="blog-title">Bali Nightlife Reimagined: Why Beer Cars Are the New Hotspot</h3>
                        <p class="blog-excerpt">
                            Move over, traditional clubs! Beer cars are revolutionizing Bali's nightlife scene. Experience the island's vibrant energy from a unique perspective...
                        </p>
                        <a href="#" class="read-more-btn">Continue reading →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="custom-footer">
    <div class="container">
        <div class="footer-content">
            <!-- Brand Section -->
            <div class="footer-brand">
                <h4>
                    <i class="fas fa-ship me-2"></i><?php echo htmlspecialchars(SITE_NAME); ?>
                </h4>
                <p>
                    Experience the ultimate mobile bar adventure in Bali. Cruise through Seminyak's vibrant streets 
                    with ice-cold drinks, great music, and unforgettable memories.
                </p>
                <div class="social-links">
                    <a href="#" class="social-link" title="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="social-link" title="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="social-link" title="Tripadvisor">
                        <i class="fab fa-tripadvisor"></i>
                    </a>
                    <a href="https://wa.me/6287765556669" class="social-link" title="WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="footer-links">
                <h5>Quick Links</h5>
                <ul>
                    <li>
                        <a href="">
                            <i class="fas fa-home"></i>Home
                        </a>
                    </li>
                    <li>
                        <a href="#about">
                            <i class="fas fa-info-circle"></i>About Us
                        </a>
                    </li>
                    <li>
                        <a href="#pricing">
                            <i class="fas fa-tags"></i>Pricing
                        </a>
                    </li>
                    <li>
                        <a href="#route">
                            <i class="fas fa-route"></i>Routes
                        </a>
                    </li>
                    <li>
                        <a href="#blog">
                            <i class="fas fa-blog"></i>Blog
                        </a>
                    </li>
                    <li>
                        <a href="#contact">
                            <i class="fas fa-envelope"></i>Contact
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="contact-info">
                <h5>Contact Info</h5>
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="contact-text">
                        <strong>Location</strong>
                        Seminyak, Bali, Indonesia
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <div class="contact-text">
                        <strong>WhatsApp</strong>
                        +62 877-6555-6669
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="contact-text">
                        <strong>Email</strong>
                        info@damastaboozecruiser.com
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="contact-text">
                        <strong>Operating Hours</strong>
                        Daily: 2PM - 10PM
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom" id="contact">
            <div class="payment-methods">
                <span class="payment-method">Credit Cards</span>
                <span class="payment-method">Bank Transfer</span>
                <span class="payment-method">GoPay</span>
                <span class="payment-method">OVO</span>
                <span class="payment-method">Dana</span>
            </div>
            <p class="copyright">
                &copy; 2024 <?php echo SITE_NAME; ?>. All rights reserved. | 
                Designed with <i class="fas fa-heart" style="color: #e74c3c;"></i> in Bali
            </p>
        </div>
    </div>
</footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Prevent double submit on add-to-cart forms
    document.addEventListener('DOMContentLoaded', function(){
        document.querySelectorAll('form[action="cart.php"]').forEach(function(f){
            f.addEventListener('submit', function(e){
                var btn = f.querySelector('button[type="submit"]');
                if (btn) {
                    btn.disabled = true;
                    btn.innerText = 'Menambahkan...';
                }
            });
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    });
    </script>
</body>
</html>