<?php
$iduser = $_SESSION['profil']->iduser;
$id = $_GET['key'];

$support = $supportdb->read($id);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Support de Cours</title>

    <style>
        .form-title {
            margin-bottom: 30px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="form-title text-center">Ajouter un Support de Cours</h2>

    <form action="controller/supportcontroller.php?action=update" method="POST" enctype="multipart/form-data" class="border p-4 rounded bg-white shadow-sm">
        
        <div class="mb-3" style="display:none;">
            <label for="id" class="form-label">ID :</label>
            <input type="text" name="id" id="id" class="form-control" value="<?= htmlspecialchars($support->id); ?>" required readonly>
        </div>

        <div class="mb-3">
            <label for="titre" class="form-label">Titre :</label>
            <input type="text" name="titre" id="titre" class="form-control" value="<?= htmlspecialchars($support->titre); ?>" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description :</label>
            <textarea name="description" id="description" rows="4" class="form-control" required><?= htmlspecialchars($support->description); ?></textarea>
        </div>

        <div class="mb-3">
            <label for="fichier" class="form-label">Fichier PDF :</label>
        
            <p>Fichier actuel : <?= htmlspecialchars($support->chemin_fichier); ?></p>
            <input type="file" name="fichier" id="fichier" class="form-control" accept="application/pdf" required>
        </div>

        <div class="mb-3 form-check">
        <input type="checkbox" name="acces" id="acces" value="1" class="form-check-input" <?php if ($support->acces) { echo 'checked'; } ?>>
            <!-- <input type="checkbox" name="acces" id="acces" value="1" class="form-check-input" <?php if($support->acces==true){?>checked<?php }?>> -->
            <label for="acces" class="form-check-label">Accessible aux étudiants ?</label>
        </div>

        <button type="submit" class="btn btn-primary">Ajouter</button>
    </form>
</div>

</body>
</html>