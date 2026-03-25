<?php
$page_title = 'Mon Panier';
require_once __DIR__ . '/../includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$db = getDB();

// Ajouter au panier (GET depuis liste produits)
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $db->prepare("SELECT * FROM produits WHERE id = ? AND actif = 1");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $prod = $stmt->get_result()->fetch_assoc();
    if ($prod) {
        if (!isset($_SESSION['panier'][$id])) {
            $_SESSION['panier'][$id] = ['id' => $id, 'nom' => $prod['nom'], 'prix' => $prod['prix'], 'quantite' => 1, 'image' => $prod['image']];
        } else {
            $_SESSION['panier'][$id]['quantite']++;
        }
        $_SESSION['flash'] = ['type'=>'success','msg'=>'Produit ajouté au panier !'];
    }
    header('Location: panier.php');
    exit;
}

// Ajouter via POST (depuis detail)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['produit_id'])) {
    $pid = (int)$_POST['produit_id'];
    $qty = max(1, (int)$_POST['quantite']);
    $stmt = $db->prepare("SELECT * FROM produits WHERE id = ? AND actif = 1");
    $stmt->bind_param("i", $pid);
    $stmt->execute();
    $prod = $stmt->get_result()->fetch_assoc();
    if ($prod) {
        $_SESSION['panier'][$pid] = ['id'=>$pid,'nom'=>$prod['nom'],'prix'=>$prod['prix'],'quantite'=>$qty,'image'=>$prod['image']];
        $_SESSION['flash'] = ['type'=>'success','msg'=>'Produit ajouté au panier !'];
    }
    header('Location: panier.php');
    exit;
}

// Modifier quantité
if (isset($_POST['update_qty'])) {
    foreach ($_POST['qty'] as $pid => $qty) {
        $pid = (int)$pid; $qty = (int)$qty;
        if ($qty <= 0) unset($_SESSION['panier'][$pid]);
        else $_SESSION['panier'][$pid]['quantite'] = $qty;
    }
    $_SESSION['flash'] = ['type'=>'success','msg'=>'Panier mis à jour.'];
    header('Location: panier.php');
    exit;
}

// Supprimer un article
if (isset($_GET['remove'])) {
    $pid = (int)$_GET['remove'];
    unset($_SESSION['panier'][$pid]);
    header('Location: panier.php');
    exit;
}

// Vider le panier
if (isset($_GET['vider'])) {
    $_SESSION['panier'] = [];
    header('Location: panier.php');
    exit;
}

$panier   = $_SESSION['panier'] ?? [];
$total    = 0;
$livraison = 0;
foreach ($panier as $item) $total += $item['prix'] * $item['quantite'];
$livraison = $total >= 50 ? 0 : 4.99;
$total_ttc = $total + $livraison;

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>

<div class="page-hero">
    <h1>🛒 Mon Panier</h1>
    <p><?= count($panier) ?> article<?= count($panier) > 1 ? 's' : '' ?></p>
</div>

<section class="section">
    <?php if ($flash): ?>
        <div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['msg']) ?></div>
    <?php endif; ?>

    <?php if (empty($panier)): ?>
    <div class="empty-state">
        <div class="icon">🛒</div>
        <h3>Votre panier est vide</h3>
        <p>Découvrez nos produits et commencez votre sélection beauté !</p>
        <a href="produits.php" class="btn btn-primary" style="margin-top:20px;">Voir les produits</a>
    </div>
    <?php else: ?>
    <div style="display:grid;grid-template-columns:1fr 320px;gap:40px;align-items:start;">
        <form method="POST">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Prix unit.</th>
                        <th>Quantité</th>
                        <th>Sous-total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($panier as $pid => $item): ?>
                    <tr>
                        <td>
                            <strong><?= htmlspecialchars($item['nom']) ?></strong>
                        </td>
                        <td><?= number_format($item['prix'], 2) ?> €</td>
                        <td>
                            <input type="number" name="qty[<?= $pid ?>]" value="<?= $item['quantite'] ?>"
                                min="0" max="99" style="width:65px;padding:6px;border:1.5px solid #e8dde2;border-radius:4px;text-align:center;">
                        </td>
                        <td><strong><?= number_format($item['prix'] * $item['quantite'], 2) ?> €</strong></td>
                        <td>
                            <a href="?remove=<?= $pid ?>" style="color:var(--gris);font-size:18px;"
                               onclick="return confirm('Supprimer cet article ?')">✕</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div style="display:flex;gap:12px;margin-top:16px;">
                <button type="submit" name="update_qty" class="btn btn-outline btn-sm">↻ Mettre à jour</button>
                <a href="?vider=1" class="btn btn-sm" style="background:#fff1f2;color:#be123c;"
                   onclick="return confirm('Vider tout le panier ?')">🗑 Vider le panier</a>
            </div>
        </form>

        <!-- RÉSUMÉ -->
        <div class="cart-summary">
            <h3 style="font-family:var(--font-serif);font-size:22px;margin-bottom:24px;">Résumé</h3>
            <div class="cart-summary-row">
                <span>Sous-total</span>
                <span><?= number_format($total, 2) ?> €</span>
            </div>
            <div class="cart-summary-row">
                <span>Livraison</span>
                <span><?= $livraison == 0 ? '<span style="color:#15803d">Gratuite</span>' : number_format($livraison, 2).' €' ?></span>
            </div>
            <?php if ($livraison > 0): ?>
            <p style="font-size:12px;color:var(--gris);margin-bottom:12px;">
                Plus que <?= number_format(50 - $total, 2) ?> € pour la livraison gratuite !
            </p>
            <?php endif; ?>
            <div class="cart-summary-row cart-summary-total">
                <span>Total TTC</span>
                <span><?= number_format($total_ttc, 2) ?> €</span>
            </div>
            <a href="commande.php" class="btn btn-primary" style="width:100%;display:flex;justify-content:center;margin-top:20px;">
                ✓ Passer la commande
            </a>
            <a href="produits.php" style="display:block;text-align:center;margin-top:12px;font-size:13px;color:var(--gris);">
                ← Continuer mes achats
            </a>
        </div>
    </div>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; $db->close(); ?>