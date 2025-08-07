<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une Spécialité</title>
</head>
<body>

<h2>Ajouter une Spécialité</h2>

<form action="controller/specialitecontroller.php?action=create" method="post">
    <label for="nom_specialite">Nom de la spécialité :</label><br>
    <input type="text" id="nom_specialite" name="nom_specialite" required placeholder="Ex: CDRI"><br><br>

    <button type="submit">Soumettre</button>
</form>

</body>
</html>
