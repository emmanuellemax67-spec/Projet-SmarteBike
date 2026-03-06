<?php
require_once 'db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit;
}

$message_succes = "";
$message_erreur = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_velo = (int)$_POST['velo'];
    $message = htmlspecialchars($_POST['message']);
    $id_user = $_SESSION['user_id']; 

    if ($id_velo) {
        $sql = "INSERT INTO commande (date_commande, message, id_user, id_velo) VALUES (NOW(), :msg, :uid, :vid)";
        $stmt = $pdo->prepare($sql);
        try {
            $stmt->execute([':msg' => $message, ':uid' => $id_user, ':vid' => $id_velo]);
            $message_succes = "Merci " . htmlspecialchars($_SESSION['prenom']) . ", votre commande a été validée !";
        } catch (Exception $e) {
            $message_erreur = "Erreur : " . $e->getMessage();
        }
    } else {
        $message_erreur = "Veuillez choisir un vélo.";
    }
}

$velos = $pdo->query("SELECT id_velo, nom, prix FROM velo")->fetchAll();
$selected_velo = isset($_GET['id']) ? (int)$_GET['id'] : 0;

include 'header.php';
?>

<h1>Finaliser votre commande</h1>

<?php if ($message_succes): ?>
    <div class="alert alert-success"><?php echo $message_succes; ?></div>
    <p><a href="velos.php" class="btn">Retour aux vélos</a></p>
<?php else: ?>

    <?php if ($message_erreur): ?>
        <div class="alert alert-danger"><?php echo $message_erreur; ?></div>
    <?php endif; ?>

    <form action="commander.php" method="POST" style="max-width: 600px; background: #fff; padding: 20px; border-radius: 5px; border: 1px solid #ddd; width: 100%;">
        
        <div style="background: #f9f9f9; padding: 10px; margin-bottom: 20px; border-left: 4px solid #8cc63f;">
            <strong>Client :</strong> <?php echo htmlspecialchars($_SESSION['prenom'] . ' ' . $_SESSION['nom']); ?><br>
            <strong>Email :</strong> <?php echo htmlspecialchars($_SESSION['email']); ?>
        </div>

        <div class="form-group">
            <label for="velo">Modèle choisi </label>
            <select name="velo" id="velo" required>
                <option value=""> Sélectionnez un vélo </option>
                <?php foreach ($velos as $v): ?>
                    <option value="<?php echo $v['id_velo']; ?>" <?php echo ($selected_velo == $v['id_velo']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($v['nom']) . ' - ' . $v['prix'] . ' €'; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="message">Message / Instructions de livraison (Optionnel)</label>
            <textarea name="message" id="message" rows="4"></textarea>
        </div>

        <button type="submit" class="btn">Confirmer la commande</button>
    </form>
<?php endif; ?>

<?php include 'footer.php'; ?>