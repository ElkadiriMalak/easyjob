<?php
require_once "verification.php";
require_once "../connexion.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if ($id) {
    $stmt = $pdo->prepare("DELETE FROM offres WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: dashboard.php");
exit;
