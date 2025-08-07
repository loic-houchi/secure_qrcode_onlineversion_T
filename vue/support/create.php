<?php


// Vérifiez si l'utilisateur est connecté et que l'ID est stocké dans la session
// Récupérer l'ID de l'utilisateur
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Support de Cours</title>

    <style>
      
        /* .container {
            margin-top: 50px;
        } */
        .form-title {
            margin-bottom: 30px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="form-title text-center">Ajouter un Support de Cours</h2>

    <form action="controller/supportcontroller.php?action=create" method="POST" enctype="multipart/form-data" class="border p-4 rounded bg-white shadow-sm">
     

        <div class="mb-3">
            <label for="titre" class="form-label">Titre :</label>
            <input type="text" name="titre" id="titre" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description :</label>
            <textarea name="description" id="description" rows="4" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
            <label for="fichier" class="form-label">Fichier PDF :</label>
            <input type="file" name="fichier" id="fichier" class="form-control" accept="application/pdf" required>
        </div>

      

        <div class="mb-3 form-check">
            <input type="checkbox" name="acces" id="acces" class="form-check-input" checked>
            <label for="accessible" class="form-check-label">Accessible aux étudiants ?</label>
        </div>

        <button type="submit" class="btn btn-primary">Ajouter</button>
    </form>
</div>


</body>
</html>