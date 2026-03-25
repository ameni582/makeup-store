<?php
$page_title = 'Accueil';
require_once __DIR__ . '/includes/header.php';
$db = getDB();

// Produits en vedette (les 8 derniers)
$produits = $db->query("SELECT p.*, c.nom as categorie_nom FROM produits p JOIN categories c ON p.categorie_id = c.id WHERE p.actif = 1 ORDER BY p.id DESC LIMIT 8");

// Catégories
$categories = $db->query("SELECT c.*, COUNT(p.id) as nb_produits FROM categories c LEFT JOIN produits p ON c.id = p.categorie_id AND p.actif = 1 GROUP BY c.id");

// Emojis par catégorie
$cat_emoji = ['Lèvres' => '💄', 'Yeux' => '👁️', 'Teint' => '✨', 'Soins' => '🌸', 'Ongles' => '💅'];
?>

<!-- HERO -->
<section class="hero">
    <div class="hero-content">
        <p class="hero-eyebrow">✦ Nouvelle Collection Printemps 2025</p>
        <h1 class="hero-title">
            Révélez votre<br><em>beauté naturelle</em>
        </h1>
        <p class="hero-subtitle">
            Des produits de maquillage soigneusement sélectionnés pour sublimer chaque trait. Qualité professionnelle, prix accessibles.
        </p>
        <a href="pages/produits.php" class="btn btn-primary">Découvrir nos produits</a>
        <a href="pages/register.php" class="btn btn-outline">Créer mon compte</a>
    </div>
</section>

<!-- FEATURES -->
<section class="features">
    <div class="feature-item">
        <div class="feature-icon">🚚</div>
        <div class="feature-title">Livraison Offerte</div>
        <div class="feature-text">Dès 50€ d'achat en France métropolitaine</div>
    </div>
    <div class="feature-item">
        <div class="feature-icon">↩️</div>
        <div class="feature-title">Retours Gratuits</div>
        <div class="feature-text">30 jours pour changer d'avis</div>
    </div>
    <div class="feature-item">
        <div class="feature-icon">🌿</div>
        <div class="feature-title">Formules Véganes</div>
        <div class="feature-text">Sélection cruelty-free certifiée</div>
    </div>
    <div class="feature-item">
        <div class="feature-icon">💬</div>
        <div class="feature-title">Conseils Beauté</div>
        <div class="feature-text">Experts disponibles 7j/7</div>
    </div>
</section>

<!-- CATEGORIES -->
<section class="section" style="background: var(--gris-clair);">
    <div class="section-header">
        <span class="section-label">Explorer</span>
        <h2 class="section-title">Nos <em>Catégories</em></h2>
    </div>
    <div class="categories-grid">
        <?php while ($cat = $categories->fetch_assoc()): ?>
        <a href="front/pages/produits.php?categorie=<?= $cat['id'] ?>" class="cat-card">
            <div class="cat-icon"><?= $cat_emoji[$cat['nom']] ?? '🎨' ?></div>
            <div class="cat-name"><?= htmlspecialchars($cat['nom']) ?></div>
            <div class="cat-count"><?= $cat['nb_produits'] ?> produits</div>
        </a>
        <?php endwhile; ?>
    </div>
</section>

<!-- PRODUITS EN VEDETTE -->
<section class="section">
    <div class="section-header">
        <span class="section-label">Sélection</span>
        <h2 class="section-title">Nos <em>Best-sellers</em></h2>
    </div>
    <div class="products-grid">
        <?php while ($p = $produits->fetch_assoc()): ?>
        <div class="product-card">
            <div class="product-img-wrap">
                <?php if ($p['stock'] <= 5): ?>
                    <span class="product-badge">Derniers articles</span>
                <?php endif; ?>
                <?php if (!empty($p['image']) && file_exists("images/" . $p['image'])): ?>
                    <img src="front/images/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>">
                <?php else: ?>
                    <?= $cat_emoji[$p['categorie_nom']] ?? '🎨' ?>
                <?php endif; ?>
            </div>
            <div class="product-info">
                <div class="product-brand"><?= htmlspecialchars($p['marque']) ?></div>
                <div class="product-name"><?= htmlspecialchars($p['nom']) ?></div>
                <div class="product-price"><?= number_format($p['prix'], 2) ?> €</div>
                <div class="product-actions">
                    <a href="front/pages/produit_detail.php?id=<?= $p['id'] ?>" class="btn btn-outline btn-sm">Voir</a>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="front/pages/ajouter_panier.php?id=<?= $p['id'] ?>" class="btn btn-primary btn-sm">🛒 Ajouter</a>
                    <?php else: ?>
                        <a href="front/pages/login.php" class="btn btn-primary btn-sm">🛒 Ajouter</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <div class="text-center mt-20">
        <a href="front/pages/produits.php" class="btn btn-outline" style="margin-top:20px;">Voir tous les produits →</a>
    </div>
</section>

<!-- SECTION PROMO -->
<section style="background: linear-gradient(135deg, var(--rose-dark), #7a2d45); padding: 80px 5%; text-align:center; color:#fff;">
    <p style="font-size:12px;letter-spacing:.2em;text-transform:uppercase;color:var(--or-light);margin-bottom:12px;">Offre Exclusive</p>
    <h2 style="font-family:var(--font-serif);font-size:clamp(28px,4vw,48px);font-weight:300;margin-bottom:16px;">
        -20% sur votre première commande
    </h2>
    <p style="font-size:15px;opacity:.8;margin-bottom:32px;max-width:500px;margin-left:auto;margin-right:auto;">
        Inscrivez-vous et profitez d'une réduction exclusive sur l'ensemble de nos produits dès votre première commande.
    </p>
    <a href="front/pages/register.php" class="btn" style="background:#fff;color:var(--rose-dark);font-weight:600;">
        Je profite de l'offre
    </a>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; $db->close(); ?>