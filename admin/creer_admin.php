<?php
require_once "../connexion.php";

$nom = "admin";
$mot_de_passe = password_hash("admin123", PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO administrateurs (nom_utilisateur, mot_de_passe) VALUES (?, ?)");
$stmt->execute([$nom, $mot_de_passe]);

echo "Administrateur créé. Identifiant : admin / Mot de passe : admin123<br>";
echo "Supprimez ce fichier après son utilisation.";
