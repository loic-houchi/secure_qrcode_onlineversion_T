<?php
$associations = $matierespecialitedb->readAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Associations Matière - Spécialité - Semestre</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        a.add-link {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 16px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
        }

        a.add-link:hover {
            background-color: #218838;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px;
            text-align: left;
            border: 1px solid #000;
        }

        th {
            background-color: #007BFF;
            color: white;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .btn {
            padding: 6px 10px;
            text-decoration: none;
            border-radius: 4px;
            /*color: white;*/
            font-size: 14px;
        }

        .btn-warning {
            background-color: #ffc107;
            color: #212529;
        }

        /*.btn-warning:hover {*/
        /*    background-color: #e0a800;*/
        /*}*/

        .btn-danger {
            background-color: #dc3545;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        i {
            pointer-events: none;
        }
    </style>
</head>
<body>

<h2>Associations Matière - Spécialité - Semestre</h2>

<a href="app.php?view=create_matierespecialite" class="add-link">➕ Nouvelle Association</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Matière</th>
            <th>Spécialité</th>
            <th>Semestre</th>
            <th>Crédit</th>
            <th>Options</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($associations as $a): ?>
        <tr>
            <td><?= $a->id_matiere_specialite ?></td>
            <td><?= htmlspecialchars($a->nom_matiere) ?></td>
            <td><?= htmlspecialchars($a->nom_specialite) ?></td>
            <td><?= htmlspecialchars($a->nom_semestre) ?></td>
            <td><?= $a->credit ?></td>
            <td>
                <a href="app.php?view=update_matierespecialite&key=<?= $a->id_matiere_specialite ?>" class="btn btn-warning" title="Éditer">
                    <i class="fas fa-edit"></i>
                </a>
                <a href="controller/matierespecialitecontroller.php?action=delete&key=<?= $a->id_matiere_specialite ?>" class="btn btn-danger" title="Supprimer"
                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette association ?');">
                    <i class="fas fa-trash-alt"></i>
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
