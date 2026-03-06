<?php
require_once 'db.php';
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = htmlspecialchars($_POST['nom']);
    $prenom = htmlspecialchars($_POST['prenom']);
    $email = htmlspecialchars($_POST['email']);
    $mdp = $_POST['password'];
    $mdp_confirm = $_POST['confirm_password'];

    if ($mdp !== $mdp_confirm) {
        $error = "Les mots de passe ne correspondent pas.";
    } else {
        $stmt = $pdo->prepare("SELECT id_user FROM utilisateur WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $error = "Cet email est déjà utilisé.";
        } else {
            $mdp_hash = password_hash($mdp, PASSWORD_DEFAULT);
            $role_id = 2;

            $sql = "INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, id_role) VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute([$nom, $prenom, $email, $mdp_hash, $role_id])) {
                header("Location: connexion.php?succes=inscription");
                exit;
            } else {
                $error = "Erreur lors de l'inscription.";
            }
        }
    }
}
include 'header.php';
?>

<h1>Inscription</h1>
<div style="max-width: 400px; margin: 0 auto; width: 100%;">
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form action="" method="POST" style="background: #fff; padding: 20px; border-radius: 5px; border: 1px solid #ddd;">
        <div class="form-group">
            <label>Nom *</label>
            <input type="text" name="nom" required>
        </div>
        <div class="form-group">
            <label>Prénom *</label>
            <input type="text" name="prenom" required>
        </div>
        <div class="form-group">
            <label>Email *</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Mot de passe *</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-group">
            <label>Confirmer le mot de passe *</label>
            <input type="password" name="confirm_password" required>
        </div>
        <button type="submit" class="btn" style="width: 100%;">S'inscrire</button>
    </form>
    <p style="text-align: center; margin-top: 10px;">Déjà un compte ? <a href="connexion.php">Se connecter</a></p>
</div>

<?php include 'footer.php'; ?>