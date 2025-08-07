<?php
// Charger les spécialités pour l'affichage du menu déroulant
$specialites = $specialitedb->readAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Semestre</title>
</head>
<body>

<h2>Ajouter un Semestre</h2>

<form action="controller/semestrecontroller.php?action=create" method="post">
    <label for="nom_semestre">Semestre</label>
    <input type="text" id="nom_semestre" name="nom_semestre" required><br><br>

    <label for="id_specialite">Spécialité</label>
    <select id="id_specialite" name="id_specialite" required>
        <option value="">-- Sélectionner une spécialité --</option>
        <?php foreach ($specialites as $specialite): ?>
            <option value="<?= $specialite->id_specialite ?>">
                <?= htmlspecialchars($specialite->nom_specialite) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <button type="submit">Ajouter</button>
</form>

</body>
</html>
