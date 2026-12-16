<?php
require_once "verification.php";
require_once "../connexion.php";

$stmt = $pdo->query("SELECT * FROM offres ORDER BY date_publication DESC, id DESC");
$offres = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration EasyJob</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<header class="entete">
    <a class="logo" href="../index.php">💼 Easy<span>Job</span></a>
    <a class="bouton-admin" href="logout.php">Déconnexion</a>
</header>
<main class="contenu">
    <h1>Gestion des offres</h1>
    <a class="bouton" href="ajouter.php">+ Ajouter une offre</a>
    <table class="tableau">
        <tr><th>Titre</th><th>Entreprise</th><th>Ville</th><th>Actions</th></tr>
        <?php foreach ($offres as $offre): ?>
        <tr>
            <td><?= htmlspecialchars($offre["titre"]) ?></td>
            <td><?= htmlspecialchars($offre["entreprise"]) ?></td>
            <td><?= htmlspecialchars($offre["ville"]) ?></td>
            <td>
                <a href="modifier.php?id=<?= (int)$offre["id"] ?>">Modifier</a> |
                <a href="supprimer.php?id=<?= (int)$offre["id"] ?>"
                   onclick="return confirm('Supprimer cette offre ?')">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</main>
</body>
</html>
