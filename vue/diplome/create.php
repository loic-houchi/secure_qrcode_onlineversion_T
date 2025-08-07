<?php
// Récupération des notes disponibles
$notes = $notedb->readDistinctNotes();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Diplome</title>
</head>
<body>
    <div class="container">
        <h2 class="mb-4 text-center">Génération d'un Diplome </h2>
        <a href="app.php?view=diplome" class="btn btn-primary mb-3">  la liste des diplome</a>

        <form action="controller/diplomecontroller.php?action=create" method="POST">
            <div class="mb-3">
                <label for="id_note" class="form-label">Etudiant liée</label>
                <select name="id_note" id="id_note" class="form-select w-50" required>
                    <option value="">-- Sélectionnez un etudiant --</option>
                    <?php foreach ($notes as $note): ?>
                        <option value="<?= $note->id_note ?>">
                            <?php echo $note->matricule; echo "  ";   echo $note->nom; ?> 
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>


            <input type="submit" class="btn btn-success w-60" value="Enregistrer">
        </form>
    </div>
</body>
</html>
