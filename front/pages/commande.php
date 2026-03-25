<?php
$page_title = 'Passer la commande';
require_once __DIR__ . '/../includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$panier = $_SESSION['panier'] ?? [];
if (empty($panier)) {
    header('Location: panier.php');
    exit;
}

$db = getDB();
$user_stmt = $db->prepare("SELECT * FROM utilisateurs WHERE id = ?");
$user_stmt->bind_param("i", $_SESSION['user_id']);
$user_stmt->execute();
$user = $user_stmt->get_result()->fetch_assoc();

$total = 0;
foreach ($panier as $item) $total += $item['prix'] * $item['quantite'];
$livraison = $total >= 50 ? 0 : 4.99;
$total_ttc = $total + $livraison;

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adresse = trim($_POST['adresse_livraison'] ?? '');
    $note    = trim($_POST['note'] ?? '');

    if (empty($adresse)) {
        $error = 'Veuillez indiquer une adresse de livraison.';
    } else {
        // Créer la commande
        $ins = $db->prepare("INSERT INTO commandes (utilisateur_id, total, adresse_livraison, note) VALUES (?,?,?,?)");
        $ins->bind_param("idss", $_SESSION['user_id'], $total_ttc, $adresse, $note);
        $ins->execute();
        $commande_id = $db->insert_id;

        // Insérer les détails
        foreach ($panier as $item) {
            $d = $db->prepare("INSERT INTO commande_details (commande_id, produit_id, quantite, prix_unitaire) VALUES (?,?,?,?)");
            $d->bind_param("iiid", $commande_id, $item['id'], $item['quantite'], $item['prix']);
            $d->execute();

            // Diminuer le stock
            $db->query("UPDATE produits SET stock = stock - {$item['quantite']} WHERE id = {$item['id']} AND stock >= {$item['quantite']}");
        }

        // Vider le panier
        unset($_SESSION['panier']);
        $_SESSION['success_cmd'] = $commande_id;
        header('Location: confirmation.php');
        exit;
    }
}
?>

<div class="page-hero">
    <h1>✓ Finaliser la commande</h1>
</div>

<section class="section">
    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div style="display:grid;grid-template-columns:1fr 340px;gap:40px;max-width:1100px;margin:0 auto;">
        <form method="POST">
            <div style="background:#fff;border-radius:12px;padding:32px;box-shadow:0 2px 12px rgba(0,0,0,.05);margin-bottom:20px;">
                <h2 style="font-family:var(--font-serif);font-size:22px;margin-bottom:24px;">📦 Adresse de livraison</h2>
                <div class="form-group">
                    <label>Adresse complète *</label>
                    <textarea name="adresse_livraison" rows="3" required
                        placeholder="Numéro, rue, ville, code postal..."><?= htmlspecialchars($user['adresse'] . ($user['ville'] ? ', '.$user['ville'] : '') . ($user['code_postal'] ? ' '.$user['code_postal'] : '')) ?></textarea>
                </div>
                <div class="form-group">
                    <label>Note pour la livraison (optionnel)</label>
                    <textarea name="note" rows="2" placeholder="Instructions particulières..."></textarea>
                </div>
            </div>

            <div style="background:#fff;border-radius:12px;padding:32px;box-shadow:0 2px 12px rgba(0,0,0,.05);">
                <h2 style="font-family:var(--font-serif);font-size:22px;margin-bottom:24px;">💳 Paiement</h2>
                <div style="background:var(--gris-clair);border-radius:8px;padding:18px;font-size:13px;color:var(--gris);">
                    <p>🔒 Paiement sécurisé simulé — Aucune donnée bancaire réelle collectée.</p>
                </div>
                <div class="form-row" style="margin-top:16px;">
                    <div class="form-group">
                        <label>Numéro de carte</label>
                        <input type="text" placeholder="•••• •••• •••• ••••" maxlength="19">
                    </div>
                    <div class="form-group">
                        <label>Expiration</label>
                        <input type="text" placeholder="MM/AA" maxlength="5">
                    </div>
                </div>
                <div class="form-group" style="max-width:120px;">
                    <label>CVV</label>
                    <input type="text" placeholder="•••" maxlength="3">
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="margin-top:24px;display:flex;justify-content:center;width:100%;font-size:16px;">
                ✓ Confirmer ma commande — <?= number_format($total_ttc, 2) ?> €
            </button>
        </form>

        <!-- RÉCAP COMMANDE -->
        <div>
            <div class="cart-summary" style="margin-left:0;">
                <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:20px;">Votre commande</h3>
                <?php foreach ($panier as $item): ?>
                <div style="display:flex;justify-content:space-between;margin-bottom:10px;font-size:14px;">
                    <span><?= htmlspecialchars($item['nom']) ?> <span style="color:var(--gris)">×<?= $item['quantite'] ?></span></span>
                    <span><?= number_format($item['prix'] * $item['quantite'], 2) ?> €</span>
                </div>
                <?php endforeach; ?>
                <hr style="border:none;border-top:1px solid var(--rose-light);margin:14px 0;">
                <div class="cart-summary-row">
                    <span>Livraison</span>
                    <span><?= $livraison == 0 ? 'Gratuite' : number_format($livraison, 2).' €' ?></span>
                </div>
                <div class="cart-summary-row cart-summary-total">
                    <span>Total TTC</span>
                    <span><?= number_format($total_ttc, 2) ?> €</span>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; $db->close(); ?>