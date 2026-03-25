<?php
$page_title = 'Créer un compte';
require_once __DIR__ . '/../includes/header.php';

if (isset($_SESSION['user_id'])) {
    header('Location: ' . SITE_URL . '/front/index.php');
    exit;
}

$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom       = trim($_POST['nom'] ?? '');
    $prenom    = trim($_POST['prenom'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $mdp       = $_POST['mot_de_passe'] ?? '';
    $mdp_conf  = $_POST['confirm_mdp'] ?? '';
    $tel       = trim($_POST['telephone'] ?? '');
    $adresse   = trim($_POST['adresse'] ?? '');
    $ville     = trim($_POST['ville'] ?? '');
    $cp        = trim($_POST['code_postal'] ?? '');

    if (empty($nom) || empty($prenom) || empty($email) || empty($mdp)) {
        $error = 'Veuillez remplir tous les champs obligatoires.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Adresse email invalide.';
    } elseif (strlen($mdp) < 6) {
        $error = 'Le mot de passe doit contenir au moins 6 caractères.';
    } elseif ($mdp !== $mdp_conf) {
        $error = 'Les mots de passe ne correspondent pas.';
    } else {
        $db   = getDB();
        $stmt = $db->prepare("SELECT id FROM utilisateurs WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $error = 'Cette adresse email est déjà utilisée.';
        } else {
            $hash = password_hash($mdp, PASSWORD_DEFAULT);
            $ins  = $db->prepare("INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, telephone, adresse, ville, code_postal) VALUES (?,?,?,?,?,?,?,?)");
            $ins->bind_param("ssssssss", $nom, $prenom, $email, $hash, $tel, $adresse, $ville, $cp);
            if ($ins->execute()) {
                $_SESSION['success'] = 'Compte créé avec succès ! Vous pouvez maintenant vous connecter.';
                header('Location: login.php');
                exit;
            } else {
                $error = 'Erreur lors de la création du compte. Réessayez.';
            }
        }
        $db->close();
    }
}
?>

<div class="form-page" style="align-items:flex-start; padding-top:60px;">
    <div class="form-card" style="max-width:560px;">
        <h1 class="form-title">✿ Créer un compte</h1>
        <p class="form-subtitle">Rejoignez GlamourShop et découvrez vos produits beauté favoris.</p>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label>Prénom *</label>
                    <input type="text" name="prenom" required placeholder="Sophie"
                        value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Nom *</label>
                    <input type="text" name="nom" required placeholder="Dupont"
                        value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Adresse email *</label>
                <input type="email" name="email" required placeholder="votre@email.com"
                    value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Mot de passe *</label>
                    <input type="password" name="mot_de_passe" required placeholder="Min. 6 caractères">
                </div>
                <div class="form-group">
                    <label>Confirmer *</label>
                    <input type="password" name="confirm_mdp" required placeholder="Répéter">
                </div>
            </div>
            <div class="form-group">
                <label>Téléphone</label>
                <input type="tel" name="telephone" placeholder="06 12 34 56 78"
                    value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Adresse de livraison</label>
                <input type="text" name="adresse" placeholder="15 Rue de la Beauté"
                    value="<?= htmlspecialchars($_POST['adresse'] ?? '') ?>">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Ville</label>
                    <input type="text" name="ville" placeholder="Paris"
                        value="<?= htmlspecialchars($_POST['ville'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Code postal</label>
                    <input type="text" name="code_postal" placeholder="75001"
                        value="<?= htmlspecialchars($_POST['code_postal'] ?? '') ?>">
                </div>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;display:flex;justify-content:center;">
                Créer mon compte ✿
            </button>
        </form>

        <div class="form-footer">
            Déjà un compte ? <a href="login.php" class="form-link">Se connecter</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>