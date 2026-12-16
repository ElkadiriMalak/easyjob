<?php
require_once "connexion.php";

$recherche = trim($_GET["poste"] ?? "");
$ville = trim($_GET["ville"] ?? "");

$sql = "SELECT * FROM offres WHERE 1=1";
$parametres = [];

if ($recherche !== "") {
    $sql .= " AND titre LIKE :poste";
    $parametres[":poste"] = "%" . $recherche . "%";
}

if ($ville !== "") {
    $sql .= " AND ville LIKE :ville";
    $parametres[":ville"] = "%" . $ville . "%";
}

$sql .= " ORDER BY date_publication DESC, id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($parametres);
$offres = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EasyJob - Trouvez votre opportunité</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="entete">
    <a class="logo" href="index.php">💼 Easy<span>Job</span></a>
    <a class="bouton-admin" href="admin/login.php">Administration</a>
</header>

<section class="hero">
    <h1>Trouvez votre prochaine<br>opportunité avec <span>EasyJob</span> !</h1>
    <p>Offres d'emploi et de stage, réunies en un seul endroit.</p>

    <form class="recherche" method="GET" action="index.php">
        <input type="text" name="poste" placeholder="Rechercher un poste..."
               value="<?= htmlspecialchars($recherche) ?>">
        <input type="text" name="ville" placeholder="Ville..."
               value="<?= htmlspecialchars($ville) ?>">
        <button type="submit">Rechercher</button>
    </form>
</section>

<main class="contenu">
    <h2>💼 Offres disponibles</h2>

    <?php if (count($offres) > 0): ?>
        <div class="grille">
            <?php foreach ($offres as $offre): ?>
                <article class="carte">
                    <div class="icone">⌨</div>
                    <div class="infos">
                        <span class="type"><?= htmlspecialchars($offre["type_offre"]) ?></span>
                        <h3><?= htmlspecialchars($offre["titre"]) ?></h3>
                        <p><?= htmlspecialchars($offre["entreprise"]) ?></p>
                        <p>📍 <?= htmlspecialchars($offre["ville"]) ?></p>
                        <a href="offre.php?id=<?= (int)$offre["id"] ?>">Voir les détails →</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="vide">Aucune offre ne correspond à votre recherche.</p>
    <?php endif; ?>
</main>

<footer>© <?= date("Y") ?> EasyJob - Trouvez votre opportunité.</footer>
</body>
</html>
