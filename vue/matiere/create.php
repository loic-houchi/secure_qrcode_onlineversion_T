<h2>Ajouter une matière</h2>

<form action="controller\matierecontroller.php?action=create" method="post">
    <label for="nom_matiere">Nom de la matière :</label>
    <input type="text" name="nom_matiere" required><br><br>

    <label for="code">Code de la matière :</label>
    <input type="text" name="code" required><br><br>

    <input type="submit" value="Ajouter">
</form>