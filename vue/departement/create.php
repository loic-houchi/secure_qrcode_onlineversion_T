<?php
// Supposons que $specialitedb est déjà instancié
$specialites = $specialitedb->readAll(); // Méthode pour récupérer toutes les spécialités
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Département</title>
</head>
<body>

<h2>Ajouter un Département</h2><br>

<form action="controller/departementcontroller.php?action=create" method="post">

    <!-- Champ texte pour le nom du département -->
    <label for="nom_departement">Nom du Département :</label>
    <input type="text" id="nom_departement" name="nom_departement" required>
    <br><br>

    <!-- Select pour choisir la spécialité -->
    <label for="id_specialite">Spécialité :</label>
    <select id="id_specialite" name="id_specialite" required>
        <option value="">-- Sélectionnez une spécialité --</option>
        <?php foreach ($specialites as $specialite): ?>
            <option value="<?= $specialite->id_specialite ?>">
                <?= htmlspecialchars($specialite->nom_specialite) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <button type="submit">Soumettre</button>
</form>

</body>
</html>
