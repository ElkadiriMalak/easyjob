<?php
function afficherChamps($offre = []) {
    $champs = [
        "titre" => "Titre du poste",
        "entreprise" => "Entreprise",
        "ville" => "Ville",
        "competences" => "Compétences demandées",
        "description" => "Description",
        "recruteur" => "Nom du recruteur",
        "email" => "Email du recruteur",
        "lien_candidature" => "Lien de candidature"
    ];

    foreach ($champs as $nom => $label) {
        $valeur = htmlspecialchars($offre[$nom] ?? "");
        $type = $nom === "description" || $nom === "competences" ? "textarea" : "input";
        echo "<label>$label</label>";
        if ($type === "textarea") {
            echo "<textarea class='champ' name='$nom'>$valeur</textarea>";
        } else {
            $inputType = $nom === "email" ? "email" : "text";
            echo "<input class='champ' type='$inputType' name='$nom' value='$valeur'>";
        }
    }

    $typeOffre = $offre["type_offre"] ?? "Stage";
    echo "<label>Type d'offre</label><select class='champ' name='type_offre'>";
    foreach (["Stage", "Emploi"] as $type) {
        $selected = $typeOffre === $type ? "selected" : "";
        echo "<option value='$type' $selected>$type</option>";
    }
    echo "</select>";
}
