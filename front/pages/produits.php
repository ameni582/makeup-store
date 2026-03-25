<?php
$page_title = 'Nos Produits';
require_once __DIR__ . '/../includes/header.php';
$db = getDB();

// Filtres
$cat_id    = isset($_GET['categorie']) ? (int)$_GET['categorie'] : 0;
$search    = trim($_GET['recherche'] ?? '');
$sort      = $_GET['tri'] ?? 'nouveautes';
$page      = max(1, (int)($_GET['page'] ?? 1));
$per_page  = 9;
$offset    = ($page - 1) * $per_page;

// Requête de base
$where = ["p.actif = 1"];
$params = [];
$types  = "";

if ($cat_id > 0) {
    $where[] = "p.categorie_id = ?";
    $params[] = $cat_id;
    $types .= "i";
}
if (!empty($search)) {
    $where[] = "(p.nom LIKE ? OR p.description LIKE ? OR p.marque LIKE ?)";
    $s = "%$search%";
    $params = array_merge($params, [$s, $s, $s]);
    $types .= "sss";
}

$where_sql = implode(" AND ", $where);

$order_map = [
    'prix_asc'    => "p.prix ASC",
    'prix_desc'   => "p.prix DESC",
    'nom_az'      => "p.nom ASC",
    'nouveautes'  => "p.id DESC",
];
$order_sql = $order_map[$sort] ?? "p.id DESC";

// Compter total
$count_sql = "SELECT COUNT(*) FROM produits p WHERE $where_sql";
$count_stmt = $db->prepare($count_sql);
if (!empty($params)) $count_stmt->bind_param($types, ...$params);
$count_stmt->execute();
$total = $count_stmt->get_result()->fetch_row()[0];
$total_pages = ceil($total / $per_page);

// Récupérer produits
$sql = "SELECT p.*, c.nom as categorie_nom FROM produits p JOIN categories c ON p.categorie_id = c.id WHERE $where_sql ORDER BY $order_sql LIMIT ? OFFSET ?";
$stmt = $db->prepare($sql);
$all_params = array_merge($params, [$per_page, $offset]);
$all_types  = $types . "ii";
$stmt->bind_param($all_types, ...$all_params);
$stmt->execute();
$produits = $stmt->get_result();

// Catégories pour filtre
$categories = $db->query("SELECT * FROM categories ORDER BY nom");

$cat_emoji = ['Lèvres' => '💄', 'Yeux' => '👁️', 'Teint' => '✨', 'Soins' => '🌸', 'Ongles' => '💅'];

// Nom de la catégorie active
$cat_name = '';
if ($cat_id > 0) {
    $r = $db->query("SELECT nom FROM categories WHERE id = $cat_id");
    if ($r) $cat_name = $r->fetch_assoc()['nom'] ?? '';
}
?>

<div class="page-hero">
    <h1>💄 Nos Produits</h1>
    <p>Découvrez notre sélection de produits de maquillage haut de gamme</p>
    <div class="breadcrumb">
        <a href="<?= SITE_URL ?>/front/index.php">Accueil</a> › Produits
        <?php if ($cat_name): ?> › <?= htmlspecialchars($cat_name) ?><?php endif; ?>
    </div>
</div>

<section class="section">
    <!-- FILTRES -->
    <form class="filters-bar" method="GET">
        <input type="text" name="recherche" placeholder="🔍 Rechercher..." value="<?= htmlspecialchars($search) ?>">
        <select name="categorie">
            <option value="0">Toutes catégories</option>
            <?php $categories->data_seek(0); while ($c = $categories->fetch_assoc()): ?>
                <option value="<?= $c['id'] ?>" <?= $cat_id == $c['id'] ? 'selected' : '' ?>>
                    <?= $cat_emoji[$c['nom']] ?? '' ?> <?= htmlspecialchars($c['nom']) ?>
                </option>
            <?php endwhile; ?>
        </select>
        <select name="tri">
            <option value="nouveautes" <?= $sort=='nouveautes' ? 'selected':'' ?>>Nouveautés</option>
            <option value="prix_asc"   <?= $sort=='prix_asc'   ? 'selected':'' ?>>Prix croissant</option>
            <option value="prix_desc"  <?= $sort=='prix_desc'  ? 'selected':'' ?>>Prix décroissant</option>
            <option value="nom_az"     <?= $sort=='nom_az'     ? 'selected':'' ?>>Nom A-Z</option>
        </select>
        <button type="submit" class="btn btn-primary btn-sm">Filtrer</button>
        <?php if (!empty($search) || $cat_id > 0): ?>
            <a href="produits.php" class="btn btn-outline btn-sm">✕ Réinitialiser</a>
        <?php endif; ?>
    </form>

    <p style="color:var(--gris);font-size:13px;margin-bottom:24px;">
        <?= $total ?> produit<?= $total > 1 ? 's' : '' ?> trouvé<?= $total > 1 ? 's' : '' ?>
    </p>

    <?php if ($total === 0): ?>
        <div class="empty-state">
            <div class="icon">🔍</div>
            <h3>Aucun produit trouvé</h3>
            <p>Essayez avec d'autres termes ou <a href="produits.php" class="form-link">voir tous les produits</a></p>
        </div>
    <?php else: ?>
    <div class="products-grid">
        <?php while ($p = $produits->fetch_assoc()): ?>
        <div class="product-card">
            <div class="product-img-wrap">
                <?php if ($p['stock'] == 0): ?>
                    <span class="product-badge" style="background:var(--gris)">Épuisé</span>
                <?php elseif ($p['stock'] <= 5): ?>
                    <span class="product-badge">Derniers articles</span>
                <?php endif; ?>
                <?= $cat_emoji[$p['categorie_nom']] ?? '🎨' ?>
            </div>
            <div class="product-info">
                <div class="product-brand"><?= htmlspecialchars($p['marque']) ?></div>
                <div class="product-name"><?= htmlspecialchars($p['nom']) ?></div>
                <div style="font-size:11px;color:var(--gris);margin-bottom:8px;">
                    <?= htmlspecialchars($p['categorie_nom']) ?>
                    <?php if ($p['couleur']): ?> · <?= htmlspecialchars($p['couleur']) ?><?php endif; ?>
                </div>
                <div class="product-price"><?= number_format($p['prix'], 2) ?> €</div>
                <div class="product-actions">
                    <a href="produit_detail.php?id=<?= $p['id'] ?>" class="btn btn-outline btn-sm">Voir</a>
                    <?php if ($p['stock'] > 0): ?>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="ajouter_panier.php?id=<?= $p['id'] ?>" class="btn btn-primary btn-sm">🛒</a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-primary btn-sm" title="Connexion requise">🛒</a>
                        <?php endif; ?>
                    <?php else: ?>
                        <button class="btn btn-sm" style="background:var(--gris-clair);color:var(--gris);cursor:not-allowed">Épuisé</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <!-- PAGINATION -->
    <?php if ($total_pages > 1): ?>
    <div class="pagination">
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="?page=<?= $i ?>&categorie=<?= $cat_id ?>&recherche=<?= urlencode($search) ?>&tri=<?= $sort ?>"
               class="page-link <?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; $db->close(); ?>