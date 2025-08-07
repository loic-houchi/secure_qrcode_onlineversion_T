<?php
$specialites = $specialitedb->readAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau d'Informations</title>
   
</head>
<body>

<div class="table-container">
    <h2>Liste des Spécialités</h2>
    <div class="d-flex justify-content-end mb-3">
        <a href="app.php?view=create_specialite" class="btn btn-primary">Ajouter une spécialité</a>
    </div>
    <table class="table table-bordered table-striped">
        <thead class="thead-dark">
            <tr>
                <th>ID</th>
                <th>Spécialité</th>
                <th>Options</th>
            </tr>
        </thead>
        <tbody>
        <?php
        if ($specialites != null && sizeof($specialites) > 0):
            $i = 0;
            foreach ($specialites as $u):
                $i++;
                $update = 'app.php?view=update_specialite&key=' . $u->id_specialite;
                $delete = 'controller/specialitecontroller.php?action=delete&key=' . $u->id_specialite;
        ?>
            <tr>
                <td><?= $i; ?></td>
                <td><?= htmlspecialchars($u->nom_specialite); ?></td>
                <td>
                    <a href="<?= $update ?>" class="btn btn-warning" title="Éditer">
                        Éditer
                    </a>
                    <a href="<?= $delete ?>" class="btn btn-danger" title="Supprimer" 
                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette spécialité ?');">
                        Supprimer
                    </a>
                </td>
            </tr>
        <?php
            endforeach;
        endif;
        ?>
        </tbody>
    </table>
</div>

</body>
</html>