<?php
$documents = $document->readAll(); // Récupérer tous les documents
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Certificat de Scolarité</title>
</head>
<body>
<div class="container">
    
<h2>Ajouter un Certificat de Scolarité</h2>
<form action="controller/certificatcontroller.php?action=create" method="post">
  
<div class="col-md-6">
    <label for="iddocument">Sélectionnez le matricule de l'étudiant :</label><br>
    <select name="iddocument" id="iddocument" class="form-select" required>
        <?php
        if ($documents != null && sizeof($documents) > 0):
            foreach ($documents as $d):
        ?>
            <option value="<?= $d->iddocument ?>">
                <?= $d->matricule; echo "  ";  $d->nom; ?>
            </option>
        <?php
            endforeach;
        endif;
        ?>
    </select>
</div>

<button type="submit">Soumettre</button>
</form>
</div>

</body>
</html>