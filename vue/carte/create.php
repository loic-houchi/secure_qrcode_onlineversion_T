<?php
$documents = $document->readAll();
// var_dump($documents);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une Carte</title>
    <!-- Ajoute Bootstrap pour un meilleur rendu si ce n'est pas encore fait -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">

    <h2 class="mb-4">Ajouter une Carte</h2>

    <a href="app.php?view=carte" class="btn btn-secondary mb-4">Liste des Cartes</a>

    <form action="controller/cartecontroller.php?action=create" method="post">
        <div class="mb-3 col-md-6">
            <label for="iddocument" class="form-label">Sélectionnez le matricule de l'étudiant :</label>
            <select name="iddocument" id="iddocument" class="form-select" required>
                <?php if (!empty($documents)): ?>
                    <?php foreach ($documents as $c): ?>
                        <option value="<?= htmlspecialchars($c->iddocument) ?>">
                            <?= htmlspecialchars($c->matricule . ' - ' . $c->nom) ?>
                        </option>
                    <?php endforeach; ?>
                <?php else: ?>
                    <option disabled selected>Aucun document disponible</option>
                <?php endif; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Soumettre</button>
    </form>

</div>

<!-- Ajout de Bootstrap JS si nécessaire -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
