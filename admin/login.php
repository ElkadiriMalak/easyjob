<?php
session_start();
require_once "../connexion.php";

$erreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST["nom_utilisateur"] ?? "");
    $mot_de_passe = $_POST["mot_de_passe"] ?? "";

    $stmt = $pdo->prepare("SELECT * FROM administrateurs WHERE nom_utilisateur = ?");
    $stmt->execute([$nom]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($mot_de_passe, $admin["mot_de_passe"])) {
        session_regenerate_id(true);
        $_SESSION["admin"] = $admin["nom_utilisateur"];
        header("Location: dashboard.php");
        exit;
    } else {
        $erreur = "Nom d'utilisateur ou mot de passe incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion administrateur</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<form class="formulaire" method="POST">
    <h1>Connexion administrateur</h1>
    <?php if ($erreur): ?><p class="message"><?= htmlspecialchars($erreur) ?></p><?php endif; ?>
    <label>Nom d'utilisateur</label>
    <input class="champ" type="text" name="nom_utilisateur" required>
    <label>Mot de passe</label>
    <input class="champ" type="password" name="mot_de_passe" required>
    <button type="submit">Se connecter</button>
    <p><a class="retour" href="../index.php">Retour à l'accueil</a></p>
</form>
</body>
</html>
