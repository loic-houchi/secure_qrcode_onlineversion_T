<?php
$matieres = $matieredb->readAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Matières</title>
    <style>
        

        h2 {
            color: #333;
            margin-bottom: 20px;
        }

        .new-matiere {
            display: inline-block;
            padding: 10px 16px;
            margin-bottom: 20px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: background 0.3s;
        }

        .new-matiere:hover {
            background-color: #218838;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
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
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 4px;
            margin-right: 5px;
            font-size: 14px;
        }

        .btn-warning {
            background-color: #ffc107;
            color: #212529;
        }

        .btn-warning:hover {
            background-color: #e0a800;
        }

        .btn-danger {
            background-color: #dc3545;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>

<h2>Liste des matières</h2>

<a href="app.php?view=create_matiere" class="new-matiere">➕ Nouvelle Matière</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Code</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($matieres as $m): ?>
        <tr>
            <td><?= $m->id_matiere ?></td>
            <td><?= htmlspecialchars($m->nom_matiere) ?></td>
            <td><?= htmlspecialchars($m->code) ?></td>
            <td>
                <a href="app.php?view=update_matiere&key=<?= $m->id_matiere ?>" class="btn btn-warning" title="Éditer">
                    Éditer
                </a>
                <a href="controller/matierecontroller.php?action=delete&key=<?= $m->id_matiere ?>" class="btn btn-danger" title="Supprimer" 
                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette matière ?');">
                    Supprimer
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
