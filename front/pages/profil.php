<?php
$page_title = 'Mon Profil';
require_once __DIR__ . '/../includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$db = getDB();
$stmt = $db->prepare("SELECT * FROM utilisateurs WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom      = trim($_POST['nom'] ?? '');
    $prenom   = trim($_POST['prenom'] ?? '');
    $tel      = trim($_POST['telephone'] ?? '');
    $adresse  = trim($_POST['adresse'] ?? '');
    $ville    = trim($_POST['ville'] ?? '');
    $cp       = trim($_POST['code_postal'] ?? '');

    // Changement de mot de passe
    $new_mdp = $_POST['new_mdp'] ?? '';
    $conf_mdp = $_POST['conf_mdp'] ?? '';
    $cur_mdp = $_POST['cur_mdp'] ?? '';

    if (empty($nom) || empty($prenom)) {
        $error = 'Le nom et prénom sont obligatoires.';
    } else {
        $hash = $user['mot_de_passe'];
        if (!empty($new_mdp)) {
            if (!password_verify($cur_mdp, $user['mot_de_passe'])) {
                $error = 'Mot de passe actuel incorrect.';
            } elseif (strlen($new_mdp) < 6) {
                $error = 'Le nouveau mot de passe doit faire au moins 6 caractères.';
            } elseif ($new_mdp !== $conf_mdp) {
                $error = 'Les nouveaux mots de passe ne correspondent pas.';
            } else {
                $hash = password_hash($new_mdp, PASSWORD_DEFAULT);
            }
        }
        if (empty($error)) {
            $upd = $db->prepare("UPDATE utilisateurs SET nom=?, prenom=?, telephone=?, adresse=?, ville=?, code_postal=?, mot_de_passe=? WHERE id=?");
            $upd->bind_param("sssssssi", $nom, $prenom, $tel, $adresse, $ville, $cp, $hash, $_SESSION['user_id']);
            $upd->execute();
            $_SESSION['user_nom'] = $prenom . ' ' . $nom;
            $success = 'Profil mis à jour avec succès !';
            $user = array_merge($user, compact('nom','prenom','tel','adresse','ville'));
            $user['code_postal'] = $cp;
            $user['telephone']   = $tel;
        }
    }
}
?>

<div class="page-hero">
    <h1>👤 Mon Profil</h1>
</div>

<section class="section">
    <div class="profile-grid">
        <!-- Sidebar -->
        <div class="profile-sidebar">
            <div class="profile-avatar"><?= strtoupper(substr($user['prenom'],0,1)) ?></div>
            <div class="profile-name"><?= htmlspecialchars($user['prenom'].' '.$user['nom']) ?></div>
            <div class="profile-email"><?= htmlspecialchars($user['email']) ?></div>
            <nav class="profile-nav">
                <a href="profil.php" class="active">✏️ Modifier le profil</a>
                <a href="mes_commandes.php">📦 Mes commandes</a>
                <a href="produits.php">💄 Nos produits</a>
                <a href="logout.php" style="color:#be123c;">🚪 Déconnexion</a>
            </nav>
        </div>

        <!-- Content -->
        <div class="profile-content">
            <h2>Mes informations</h2>

            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label>Prénom *</label>
                        <input type="text" name="prenom" required value="<?= htmlspecialchars($user['prenom']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Nom *</label>
                        <input type="text" name="nom" required value="<?= htmlspecialchars($user['nom']) ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Email (non modifiable)</label>
                    <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled style="background:var(--gris-clair);cursor:not-allowed;">
                </div>
                <div class="form-group">
                    <label>Téléphone</label>
                    <input type="tel" name="telephone" value="<?= htmlspecialchars($user['telephone'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Adresse</label>
                    <input type="text" name="adresse" value="<?= htmlspecialchars($user['adresse'] ?? '') ?>">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Ville</label>
                        <input type="text" name="ville" value="<?= htmlspecialchars($user['ville'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Code postal</label>
                        <input type="text" name="code_postal" value="<?= htmlspecialchars($user['code_postal'] ?? '') ?>">
                    </div>
                </div>

                <hr style="border:none;border-top:1px solid var(--rose-light);margin:28px 0;">
                <h3 style="font-family:var(--font-serif);font-size:19px;margin-bottom:20px;font-weight:400;">Changer le mot de passe</h3>
                <p style="font-size:13px;color:var(--gris);margin-bottom:16px;">Laissez vide si vous ne souhaitez pas changer de mot de passe.</p>
                <div class="form-group">
                    <label>Mot de passe actuel</label>
                    <input type="password" name="cur_mdp" placeholder="••••••••">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Nouveau mot de passe</label>
                        <input type="password" name="new_mdp" placeholder="Min. 6 caractères">
                    </div>
                    <div class="form-group">
                        <label>Confirmer</label>
                        <input type="password" name="conf_mdp" placeholder="Répéter">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; $db->close(); ?>