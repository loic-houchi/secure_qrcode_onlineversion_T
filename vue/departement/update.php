<?php

// Récupération des données du département à modifier
$id_departement = $_GET['key'];
$departement = $departementdb->read($id_departement); // Méthode pour lire un seul département


$specialites = $specialitedb->readAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un Département</title>
</head>
<body>

<h2>Modifier un Département</h2><br>

<form action="controller/departementcontroller.php?action=update" method="post">

    <!-- Champ caché pour l'ID du département -->
    <input type="hidden" name="iddepartement" value="<?= $departement->iddepartement ?>">

    <!-- Champ texte pour le nom du département -->
    <label for="nom_departement">Nom du Département :</label>
    <input type="text" id="nom_departement" name="nom_departement" required
           value="<?= htmlspecialchars($departement->nom_departement) ?>">
    <br><br>

    <!-- Select pour la spécialité associée -->
    <label for="id_specialite">Spécialité :</label>
    <select id="id_specialite" name="id_specialite" required>
        <option value="">-- Sélectionnez une spécialité --</option>
        <?php foreach ($specialites as $specialite): ?>
            <option value="<?= $specialite->id_specialite ?>"
                <?= ($departement->id_specialite == $specialite->id_specialite) ? 'selected' : '' ?>>
                <?= htmlspecialchars($specialite->nom_specialite) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <button type="submit">Mettre à jour</button>
</form>

</body>
</html>
