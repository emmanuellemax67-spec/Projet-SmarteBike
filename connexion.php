<?php
require_once 'db.php';
if (session_status() === PHP_SESSION_NONE)
    session_start();

$error = "";
$succes = "";

if (isset($_GET['succes']) && $_GET['succes'] == 'inscription') {
    $succes = "Compte créé avec succès ! Connectez-vous.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = htmlspecialchars($_POST['email']);
    $mdp = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($mdp, $user['mot_de_passe'])) {
        $_SESSION['user_id'] = $user['id_user'];
        $_SESSION['prenom'] = $user['prenom'];
        $_SESSION['nom'] = $user['nom'];
        $_SESSION['role'] = $user['id_role'];
        $_SESSION['email'] = $user['email'];

        header("Location: index.php");
        exit;
    } else {
        $error = "Email ou mot de passe incorrect.";
    }
}
include 'header.php';
?>

<h1>Connexion</h1>
<div style="max-width: 400px; margin: 0 auto; width: 100%;">
    <?php if ($succes): ?>
        <div class="alert alert-success"><?php echo $succes; ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form action="" method="POST" style="background: #fff; padding: 20px; border-radius: 5px; border: 1px solid #ddd;">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn" style="width: 100%;">Se connecter</button>
    </form>
    <p style="text-align: center; margin-top: 10px;">Pas encore de compte ? <a href="inscription.php">S'inscrire</a></p>
</div>

<?php include 'footer.php'; ?>