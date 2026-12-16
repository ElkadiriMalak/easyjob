<?php
require_once "connexion.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$stmt = $pdo->prepare("SELECT * FROM offres WHERE id = ?");
$stmt->execute([$id]);
$offre = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$offre) {
    http_response_code(404);
    die("Cette offre n'existe pas. <a href='index.php'>Retour à l'accueil</a>");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($offre["titre"]) ?> - EasyJob</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="entete">
    <a class="logo" href="index.php">💼 Easy<span>Job</span></a>
    <a class="bouton-admin" href="index.php">Accueil</a>
</header>

<main class="detail">
    <span class="type"><?= htmlspecialchars($offre["type_offre"]) ?></span>
    <h1><?= htmlspecialchars($offre["titre"]) ?></h1>
    <h3><?= htmlspecialchars($offre["entreprise"]) ?></h3>
    <p>📍 <?= htmlspecialchars($offre["ville"]) ?></p>
    <p><strong>Date de publication :</strong> <?= htmlspecialchars($offre["date_publication"]) ?></p>

    <h2>Description</h2>
    <p><?= nl2br(htmlspecialchars($offre["description"])) ?></p>

    <h2>Compétences demandées</h2>
    <p><?= nl2br(htmlspecialchars($offre["competences"] ?? "")) ?></p>

    <h2>Contact</h2>
    <p><?= htmlspecialchars($offre["recruteur"] ?? "") ?></p>
    <?php if (!empty($offre["email"])): ?>
        <p>Email : <?= htmlspecialchars($offre["email"]) ?></p>
    <?php endif; ?>

    <?php if (!empty($offre["lien_candidature"])): ?>
        <a class="bouton" href="<?= htmlspecialchars($offre["lien_candidature"]) ?>"
           target="_blank" rel="noopener">Postuler</a>
    <?php endif; ?>
    <a class="retour" href="index.php">← Retour aux offres</a>
</main>
</body>
</html>
