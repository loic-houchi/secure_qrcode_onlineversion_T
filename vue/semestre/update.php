<?php
// Assurer que les données du semestre et spécialités sont chargées.
$id_semestre = $_GET['key'];
$semestre = $semestredb->read($id_semestre);
$specialites = $specialitedb->readAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un Semestre</title>
</head>
<body>

<h2>Modifier un Semestre</h2>

<form action="controller/semestrecontroller.php?action=update" method="post">
    <input type="hidden" name="id_semestre" value="<?= $semestre->id_semestre ?>">

    <label for="nom_semestre">Semestre</label>
    <input type="text" id="nom_semestre" name="nom_semestre" value="<?= htmlspecialchars($semestre->nom_semestre) ?>" required><br><br>

    <label for="id_specialite">Spécialité</label>
    <select id="id_specialite" name="id_specialite" required>
        <?php foreach ($specialites as $specialite): ?>
            <option value="<?= $specialite->id_specialite ?>"
                <?= $specialite->id_specialite == $semestre->id_specialite ? 'selected' : '' ?>>
                <?= htmlspecialchars($specialite->nom_specialite) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <button type="submit">Mettre à jour</button>
</form>

</body>
</html>
