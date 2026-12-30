<?php
require_once "verification.php";
require_once "../connexion.php";
require_once "form_offre.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$stmt = $pdo->prepare("SELECT * FROM offres WHERE id = ?");
$stmt->execute([$id]);
$offre = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$offre) {
    die("Offre introuvable. <a href='dashboard.php'>Retour</a>");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $sql = "UPDATE offres SET titre=:titre, entreprise=:entreprise, ville=:ville,
    type_offre=:type_offre, description=:description, competences=:competences,
    recruteur=:recruteur, email=:email, lien_candidature=:lien_candidature WHERE id=:id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ":titre" => trim($_POST["titre"]),
        ":entreprise" => trim($_POST["entreprise"]),
        ":ville" => trim($_POST["ville"]),
        ":type_offre" => $_POST["type_offre"],
        ":description" => trim($_POST["description"]),
        ":competences" => trim($_POST["competences"]),
        ":recruteur" => trim($_POST["recruteur"]),
        ":email" => trim($_POST["email"]),
        ":lien_candidature" => trim($_POST["lien_candidature"]),
        ":id" => $id
    ]);
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Modifier une offre</title><link rel="stylesheet" href="../style.css"></head>
<body>
<form class="formulaire" method="POST">
    <h1>Modifier une offre</h1>
    <?php afficherChamps($offre); ?>
    <button type="submit">Enregistrer les modifications</button>
    <a class="retour" href="dashboard.php">Retour</a>
</form>
</body>
</html>
