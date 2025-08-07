<?php
$id = $_GET['key'];
$matiere = $matieredb->read($id);
?>

<h2>Modifier la matière</h2>

<form action="controller/matierecontroller.php?action=update" method="post">
    <input type="hidden" name="id_matiere" value="<?= $matiere->id_matiere ?>">

    <label for="nom_matiere">Nom de la matière :</label>
    <input type="text" name="nom_matiere" value="<?= htmlspecialchars($matiere->nom_matiere) ?>" required><br><br>

    <label for="code">Code de la matière :</label>
    <input type="text" name="code" value="<?= htmlspecialchars($matiere->code) ?>" required><br><br>

    <button type="submit">Mettre à jour</button>
</form>
