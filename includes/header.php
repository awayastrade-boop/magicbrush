<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$page_title = $page_title ?? 'Magic Brush — Brosses de toilettage premium';
$current_page = basename($_SERVER['PHP_SELF']);
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) { $cart_count += $item['quantite']; }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?></title>
    <meta name="description" content="Magic Brush — Brosses de toilettage premium pour chiens et chats. Douceur, qualité et efficacité pour le bien-être de votre animal.">
    
    <!-- SEO et Open Graph (Réseaux sociaux) -->
    <meta property="og:title" content="<?= htmlspecialchars($page_title) ?>">
    <meta property="og:description" content="Magic Brush — Brosses de toilettage premium pour chiens et chats.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= defined('SITE_URL') ? htmlspecialchars(SITE_URL . $_SERVER['REQUEST_URI']) : '' ?>">
    <meta property="og:image" content="<?= defined('SITE_URL') ? htmlspecialchars(SITE_URL . '/assets/img/logo-VosSC8x9.png') : '' ?>">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>
<body>

<header class="site-header" id="siteHeader">
    <div class="container">
        <nav class="navbar">

            <a href="index.php" class="brand-logo">
                <img src="assets/img/logo-VosSC8x9.png" alt="Magic Brush Logo" style="width: 90px; height: auto;">
            </a>

            <ul class="nav-links" id="navLinks">
                <li><a href="index.php" class="<?= $current_page == 'index.php' ? 'active' : '' ?>">Accueil</a></li>
                <li><a href="catalogue.php?espece=chien" class="<?= ($current_page == 'catalogue.php' && ($_GET['espece'] ?? '') == 'chien') ? 'active' : '' ?>">Chiens</a></li>
                <li><a href="catalogue.php?espece=chat" class="<?= ($current_page == 'catalogue.php' && ($_GET['espece'] ?? '') == 'chat') ? 'active' : '' ?>">Chats</a></li>
                <li><a href="catalogue.php" class="<?= ($current_page == 'catalogue.php' && empty($_GET['espece'])) ? 'active' : '' ?>">Tout le catalogue</a></li>
            </ul>

            <div class="nav-icons">
                <a href="compte.php" aria-label="Mon compte"><i class="ph ph-user"></i></a>
                <a href="panier.php" aria-label="Mon panier" style="position:relative;">
                    <i class="ph ph-shopping-bag"></i>
                    <span class="cart-count" id="cartCount"><?= $cart_count ?></span>
                </a>
                <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Menu">
                    <i class="ph ph-list"></i>
                </button>
            </div>

        </nav>
    </div>
</header>
<main>
