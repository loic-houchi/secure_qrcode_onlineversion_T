<?php
$semestres = $semestredb->readAll();
$iduser = $_SESSION['profil']->iduser;
$supports = $supportdb->readAll($iduser);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Semestres</title>
    <style>
    

        h2 {
            color: #333;
            margin-bottom: 20px;
        }

        .button-container {
            margin-bottom: 20px;
            text-align: right;
        }

        .btn {
            padding: 8px 16px;
            background-color: #007BFF;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            display: inline-block;
            margin: 2px;
            transition: background 0.3s ease;
        }

        .btn:hover {
            background-color: #0056b3;
        }

        .btn-danger {
            background-color: #dc3545;
        }

        .btn-danger:hover {
            background-color: #a71d2a;
        }

        .btn-warning {
            background-color: #ffc107;
            color: #212529;
        }

        .btn-warning:hover {
            background-color: #e0a800;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
        }

        th, td {
            border: 1px solid #000;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #007BFF;
            color: white;
        }

        tr:hover {
            background-color: #f1f1f1;
        }
    </style>
</head>
<body>

<h2>Liste des Semestres</h2>

<div class="button-container">
    <a href="app.php?view=create_semestre" class="btn">Ajouter un semestre</a>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Semestre</th>
            <th>Spécialité</th>
            <th>Options</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($semestres != null && sizeof($semestres) > 0): ?>
            <?php foreach ($semestres as $semestre):
                $update = 'app.php?view=update_semestre&key=' . $semestre->id_semestre;
                $delete = 'controller/semestrecontroller.php?action=delete&key=' . $semestre->id_semestre;
            ?>
                <tr>
                    <td><?= $semestre->id_semestre ?></td>
                    <td><?= htmlspecialchars($semestre->nom_semestre) ?></td>
                    <td><?= htmlspecialchars($semestre->nom_specialite) ?></td>
                    <td>
                        <a href="<?= $update ?>" class="btn btn-warning">Modifier</a>
                        <a href="<?= $delete ?>" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce semestre ?');">Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4">Aucun semestre trouvé.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>
