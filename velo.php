<?php
require_once 'db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: velos.php');
    exit;
}

$id = (int) $_GET['id'];
$sql = "SELECT v.*, c.libelle as categorie_libelle 
        FROM velo v 
        JOIN categorie c ON v.id_cat = c.id_cat 
        WHERE id_velo = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
$velo = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$velo) {
    echo "Vélo introuvable.";
    exit;
}

include 'header.php';
?>

<div class="breadcrumb">
    <a href="velos.php">&larr; Retour aux vélos</a>
</div>

<div class="velo-detail" style="margin-top: 20px;">
    <img src="<?php echo htmlspecialchars($velo['photo_url']); ?>" alt="<?php echo htmlspecialchars($velo['nom']); ?>"
        onerror="this.src='https://via.placeholder.com/300x200?text=SmartBike'">

    <div class="infos">
        <h1><?php echo htmlspecialchars($velo['nom']); ?></h1>
        <p class="category">Catégorie : <strong><?php echo htmlspecialchars($velo['categorie_libelle']); ?></strong></p>

        <div class="description" style="margin: 20px 0;">
            <p><?php echo nl2br(htmlspecialchars($velo['description'])); ?></p>
        </div>

        <ul class="specs">
            <li>Taille : <?php echo htmlspecialchars($velo['taille']); ?></li>
            <li>Couleur : <?php echo htmlspecialchars($velo['couleur']); ?></li>
        </ul>

        <p class="price" style="font-size: 2rem; margin: 20px 0;">
            <?php echo number_format($velo['prix'], 2, ',', ' '); ?> €
        </p>

        <a href="commander.php?id=<?php echo $velo['id_velo']; ?>" class="btn">Commander ce vélo</a>
    </div>
</div>

<?php include 'footer.php'; ?>