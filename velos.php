<?php
require_once 'db.php';

$sql = "SELECT * FROM velo";
$stmt = $pdo->query($sql);
$velos = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'header.php';
?>

<h1>Nos Vélos</h1>

<div class="velo-grid">
    <?php foreach ($velos as $velo): ?>
        <div class="card">
            <img src="<?php echo htmlspecialchars($velo['photo_url']); ?>"
                alt="<?php echo htmlspecialchars($velo['nom']); ?>"
                onerror="this.src='https://via.placeholder.com/300x200?text=SmartBike'">
            <div class="card-body">
                <h3><?php echo htmlspecialchars($velo['nom']); ?></h3>
                <p class="price"><?php echo number_format($velo['prix'], 2, ',', ' '); ?> €</p>
                <a href="commander.php?id=<?php echo $velo['id_velo']; ?>" class="btn">Commander</a>
                <a href="velo.php?id=<?php echo $velo['id_velo']; ?>" class="btn btn-secondary">Plus d'infos</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php include 'footer.php'; ?>