<?php
$page_title = 'Commande confirmée';
require_once __DIR__ . '/../includes/header.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['success_cmd'])) {
    header('Location: ../index.php');
    exit;
}
$commande_id = (int)$_SESSION['success_cmd'];
unset($_SESSION['success_cmd']);

$db = getDB();
$stmt = $db->prepare("SELECT * FROM commandes WHERE id = ? AND utilisateur_id = ?");
$stmt->bind_param("ii", $commande_id, $_SESSION['user_id']);
$stmt->execute();
$cmd = $stmt->get_result()->fetch_assoc();
?>

<section style="min-height:70vh;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#fceef2,#f9e8d0);padding:40px 20px;">
    <div style="background:#fff;border-radius:16px;padding:56px 48px;text-align:center;max-width:500px;box-shadow:0 8px 40px rgba(200,116,138,.2);">
        <div style="font-size:72px;margin-bottom:20px;">🎉</div>
        <h1 style="font-family:var(--font-serif);font-size:36px;font-weight:300;color:var(--noir);margin-bottom:12px;">
            Commande confirmée !
        </h1>
        <p style="color:var(--gris);margin-bottom:24px;font-size:15px;">
            Merci pour votre achat, <?= htmlspecialchars($_SESSION['user_nom']) ?> !<br>
            Votre commande <strong>#<?= $commande_id ?></strong> a bien été enregistrée.
        </p>
        <?php if ($cmd): ?>
        <div style="background:var(--gris-clair);border-radius:8px;padding:20px;margin-bottom:28px;text-align:left;">
            <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
                <span style="font-size:13px;color:var(--gris);">Montant total</span>
                <strong style="color:var(--rose-dark)"><?= number_format($cmd['total'], 2) ?> €</strong>
            </div>
            <div style="display:flex;justify-content:space-between;">
                <span style="font-size:13px;color:var(--gris);">Statut</span>
                <span class="status-badge status-en-attente">En attente</span>
            </div>
        </div>
        <?php endif; ?>
        <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
            <a href="mes_commandes.php" class="btn btn-primary">Mes commandes</a>
            <a href="produits.php" class="btn btn-outline">Continuer mes achats</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; $db->close(); ?>