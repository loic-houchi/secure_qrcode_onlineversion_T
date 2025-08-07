<?php
$departements = $departementdb->readAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Départements</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-4">
    <h2 class="text-center mb-4">Liste des Départements</h2>

    <div class="d-flex justify-content-end mb-3">
        <a href="app.php?view=create_departement" class="btn btn-primary">Ajouter un Département</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nom du Département</th>
                <th>Spécialité</th>
                <th>Options</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($departements != null && sizeof($departements) > 0): 
            $i = 0;
            foreach ($departements as $u):
                $i++;
                $update = 'app.php?view=update_departement&key=' . $u->iddepartement;
                $delete = 'controller/departementcontroller.php?action=delete&key=' . $u->iddepartement;
        ?>
            <tr>
                <td><?= $i; ?></td>
                <td><?= htmlspecialchars($u->nom_departement); ?></td>
                <td><?= htmlspecialchars($u->nom_specialite ?? 'Non défini'); ?></td>
                <td>
                    <a href="<?= $update ?>" class="btn btn-warning btn-sm mb-1" title="Modifier">
                        <i class="fas fa-edit"></i>
                    </a>
                    <a href="<?= $delete ?>" class="btn btn-danger btn-sm mb-1" title="Supprimer"
                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce département ?');">
                        <i class="fas fa-trash-alt"></i>
                    </a>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<!-- Font Awesome & Bootstrap JS -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
