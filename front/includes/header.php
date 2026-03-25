<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../config.php';

// Calcul du panier
$nb_panier = 0;
if (isset($_SESSION['panier'])) {
    foreach ($_SESSION['panier'] as $item) {
        $nb_panier += $item['quantite'];
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title . ' — ' : '' ?>GlamourShop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= SITE_URL ?>/front/css/style.css">
</head>
<body>

<header class="site-header">
    <div class="header-top">
        <span>✦ Livraison offerte dès 50€ ✦ Retours gratuits sous 30 jours ✦</span>
    </div>
    <nav class="main-nav">
        <a href="<?= SITE_URL ?>/front/index.php" class="logo">
            <span class="logo-icon">✿</span> GlamourShop
        </a>
        <ul class="nav-links">
            <li><a href="<?= SITE_URL ?>/front/index.php" <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'class="active"' : '' ?>>Accueil</a></li>
            <li><a href="<?= SITE_URL ?>/front/pages/produits.php" <?= basename($_SERVER['PHP_SELF']) == 'produits.php' ? 'class="active"' : '' ?>>Produits</a></li>
            <li><a href="<?= SITE_URL ?>/front/pages/categories.php">Catégories</a></li>
            <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="<?= SITE_URL ?>/front/pages/profil.php">Mon Profil</a></li>
                <li><a href="<?= SITE_URL ?>/front/pages/mes_commandes.php">Mes Commandes</a></li>
                <li><a href="<?= SITE_URL ?>/front/pages/logout.php">Déconnexion</a></li>
            <?php else: ?>
                <li><a href="<?= SITE_URL ?>/front/pages/login.php">Connexion</a></li>
                <li><a href="<?= SITE_URL ?>/front/pages/register.php">S'inscrire</a></li>
            <?php endif; ?>
            <li>
                <a href="<?= SITE_URL ?>/front/pages/panier.php" class="cart-link">
                    🛒 <span class="cart-count"><?= $nb_panier ?></span>
                </a>
            </li>
        </ul>
    </nav>
</header>
<main class="main-content">