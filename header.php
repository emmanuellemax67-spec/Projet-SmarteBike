<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartBike - L'électrique pour tous</title>
    <script src="menu.js" defer></script>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <div class="container">
            <div class="logo">
                <a href="index.php"><img src="assets/img/logo.png" alt="SmartBike"
                        style="height: 40px; vertical-align: middle;"> </a>SMARTBIKE
            </div>
            <nav>
                <ul>
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="velos.php">Vélos</a></li>
                    <li><a href="contact.php">Contact</a></li>

                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="user-welcome">
                            <span style="color: #8cc63f;">Bonjour,
                                <?php echo htmlspecialchars($_SESSION['prenom']); ?></span>
                        </li>
                        <li><a href="deconnexion.php" style="color: #ff6b6b;">Déconnexion</a></li>
                    <?php else: ?>
                        <li class="auth-link">
                            <a href="connexion.php">Se connecter</a>
                        </li>
                        <li class="auth-btn">
                            <a href="inscription.php" class="btn" style="margin-top:0;">S'inscrire</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    <main>