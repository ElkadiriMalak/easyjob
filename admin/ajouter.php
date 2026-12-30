<?php
require_once "verification.php";
require_once "../connexion.php";
require_once "form_offre.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $sql = "INSERT INTO offres
    (titre, entreprise, ville, type_offre, description, competences, recruteur, email, lien_candidature, date_publication)
    VALUES (:titre, :entreprise, :ville, :type_offre, :description, :competences, :recruteur, :email, :lien_candidature, CURDATE())";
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
        ":lien_candidature" => trim($_POST["lien_candidature"])
    ]);
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Ajouter une offre</title><link rel="stylesheet" href="../style.css"></head>
<body>
<form class="formulaire" method="POST">
    <h1>Ajouter une offre</h1>
    <?php afficherChamps(); ?>
    <button type="submit">Enregistrer</button>
    <a class="retour" href="dashboard.php">Retour</a>
</form>
</body>
</html>
