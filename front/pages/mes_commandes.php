<?php
$page_title = 'Mes Commandes';
require_once __DIR__ . '/../includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$db = getDB();
$stmt = $db->prepare("SELECT * FROM commandes WHERE utilisateur_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$commandes = $stmt->get_result();

$statut_class = [
    'en attente' => 'status-en-attente',
    'confirmée'  => 'status-confirmée',
    'expédiée'   => 'status-expédiée',
    'livrée'     => 'status-livrée',
    'annulée'    => 'status-annulée',
];
?>

<div class="page-hero">
    <h1>📦 Mes Commandes</h1>
    <p>Historique de toutes vos commandes</p>
</div>

<section class="section">
    <div class="profile-grid" style="grid-template-columns:1fr;">
        <?php if ($commandes->num_rows === 0): ?>
        <div class="empty-state">
            <div class="icon">📦</div>
            <h3>Aucune commande</h3>
            <p>Vous n'avez pas encore passé de commande.</p>
            <a href="produits.php" class="btn btn-primary" style="margin-top:20px;">Découvrir nos produits</a>
        </div>
        <?php else: ?>
        <table class="orders-table">
            <thead>
                <tr>
                    <th>N° Commande</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Statut</th>
                    <th>Détails</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($cmd = $commandes->fetch_assoc()): ?>
                <tr>
                    <td><strong>#<?= $cmd['id'] ?></strong></td>
                    <td><?= date('d/m/Y à H:i', strtotime($cmd['created_at'])) ?></td>
                    <td><strong style="color:var(--rose-dark)"><?= number_format($cmd['total'], 2) ?> €</strong></td>
                    <td>
                        <span class="status-badge <?= $statut_class[$cmd['statut']] ?? '' ?>">
                            <?= ucfirst($cmd['statut']) ?>
                        </span>
                    </td>
                    <td>
                        <a href="detail_commande.php?id=<?= $cmd['id'] ?>" class="btn btn-outline btn-sm">Voir</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; $db->close(); ?>