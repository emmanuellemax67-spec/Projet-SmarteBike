<?php
require_once 'db.php';

$sql = "SELECT * FROM velo ORDER BY id_velo DESC LIMIT 1";
$stmt = $pdo->query($sql);
$lastBike = $stmt->fetch(PDO::FETCH_ASSOC);

include 'header.php';
?>

<section class="hero">
    <h1>Bienvenue chez SmartBike</h1>
    <p>Découvrez notre nouvelle gamme de vélos électriques performants.</p>
</section>

<section class="featured">
    <h2>Dernière Nouveauté</h2>
    <?php if ($lastBike): ?>
        <div class="velo-detail">
            <img src="<?php echo htmlspecialchars($lastBike['photo_url']); ?>"
                alt="<?php echo htmlspecialchars($lastBike['nom']); ?>"
                onerror="this.src='[https://via.placeholder.com/600x400?text=Velo+SmartBike](https://via.placeholder.com/600x400?text=Velo+SmartBike)'">

            <div class="details">
                <h3><?php echo htmlspecialchars($lastBike['nom']); ?></h3>
                <p><?php echo nl2br(htmlspecialchars($lastBike['description'])); ?></p>
                <p class="price"><?php echo number_format($lastBike['prix'], 2, ',', ' '); ?> €</p>
                <a href="velo.php?id=<?php echo $lastBike['id_velo']; ?>" class="btn">Voir détails</a>
            </div>
        </div>
    <?php else: ?>
        <p>Aucun vélo disponible pour le moment.</p>
    <?php endif; ?>
</section>

<?php include 'footer.php'; ?>