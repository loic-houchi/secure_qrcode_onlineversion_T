<?php
$id_specialite = $_GET['key'];
$specialite = $specialitedb->read($id_specialite);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une Spécialité</title>
</head>
<body>

<h2>Modifier une Spécialité</h2>

<form action="controller/specialitecontroller.php?action=update" method="post">
    <label for="id_specialite">ID</label><br>
    <input type="text" id="id_specialite" name="id_specialite" value="<?= htmlspecialchars($specialite->id_specialite) ?>" readonly><br><br>

    <label for="nom_specialite">Spécialité</label><br>
    <input type="text" id="nom_specialite" name="nom_specialite" value="<?= htmlspecialchars($specialite->nom_specialite) ?>" required><br><br>

    <button type="submit">Soumettre</button>
</form>

</body>
</html>
