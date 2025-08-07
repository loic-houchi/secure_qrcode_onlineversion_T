<?php
// Récupération des notes disponibles
$notes = $notedb->readAll(); // Assure-toi que la classe Note existe
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Relevé</title>
</head>
<body>
    <div class="container">
        <h2 class="mb-4 text-center">Génération d'un Relevé de Notes</h2>
        <a href="app.php?view=releve" class="btn btn-primary mb-3">← Retour à la liste des relevés</a>

        <form action="controller/relevecontroller.php?action=create" method="POST">
            <div class="mb-3">
                <label for="id_note" class="form-label">Note liée</label>
                <select name="id_note" id="id_note" class="form-select" required>
                    <option value="">-- Sélectionnez une note --</option>
                    <?php foreach ($notes as $note): ?>
                        <option value="<?= $note->id_note ?>">
                            <?= $note->matricule . ' ' . $note->nom ?> 
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

        

            <input type="submit" class="btn btn-success w-100" value="Enregistrer le Relevé">
        </form>
    </div>
</body>
</html>
