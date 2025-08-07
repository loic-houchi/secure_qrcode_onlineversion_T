<?php
$etudiants = $etudiant->readAll();


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Étudiants</title>
  
    <style>
        .img-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }
        .table-container {
            width: 100%;
           margin-left:10%;
           
        }

 
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <main class="col-md-10 md-2">
            <h1 class="mt-4 mb-4 text-center">Liste des Étudiants</h1>

            <a href="app.php?view=create_etudiant" class="btn btn-primary mb-3">Ajouter un Étudiant</a>

            <div class="table-container">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="thead-light">
                            <tr>
                            <th>ID</th>
                                <th>Matricule</th>
                                <th>Nom</th>
                                <th>Prénom</th>
                                <th>Département</th>
                                <th>Spécialité</th>
                                <th>Date de Naissance</th>
                                <th>Sexe</th>
                                <th>Lieu de Naissance</th>
                                <th>Image</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            
                            if ($etudiants !=null && sizeof($etudiants)>0):
                              $i=0;

                              foreach ($etudiants as $e):
                                $i++;
                                $update = 'app.php?view=update_etudiant&key='.$e->idetudiant;
                                $delete = 'controller\etudiantcontroller.php?action=delete&key='.$e->idetudiant;
                                $visuel = 'app.php?view=visuel_etudiant&key='.$e->idetudiant;
                                
                            ?>
                            <tr>
                                  <td><?=  $i; ?></td>
                                <td><?=$e->matricule ; ?></td>
                                 <td><?=$e->nom ; ?></td>
                                <td><?=$e->prenom ; ?></td>
                                <td><?=$e->nom_departement ?></td>
                                <td><?=$e->nom_specialite ?></td>
                                <td><?=$e->date_naissance ; ?></td>
                                <td><?=$e->sexe ; ?></td>
                                <td><?=$e->lieu_naissance ; ?></td>
                                <td>
                                    <?php 
                                    $imagePath = htmlspecialchars($e->image ?? '');
                                    $fullImagePath = 'uploads/' . basename($imagePath);
                                    if (!empty($fullImagePath) && file_exists($fullImagePath)) {
                                        echo "<img src=\"$fullImagePath\" alt=\"Image\" class=\"img-circle\">";
                                    } else {
                                        echo "<img src=\"path/to/default/image.jpg\" alt=\"Image par défaut\" class=\"img-circle\">";
                                    }
                                    ?>  
                            </td>
                            <td> 
    <div class="d-flex flex-column">
        <a href="<?=$update?>" class="btn btn-warning btn-sm mb-1" title="Éditer">
            <i class="fas fa-edit"></i>
        </a>
        <a href="<?=$delete?>" class="btn btn-danger btn-sm mb-1" title="Supprimer" 
           onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?');">
            <i class="fas fa-trash-alt"></i>
        </a>
        <a href="<?=$visuel?>" class="btn btn-info btn-sm" title="Visualiser">
            <i class="fas fa-eye"></i>
        </a>
    </div>
</td>
                            </tr>
                            <?php endforeach;
                            endif;
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>

</body>
</html>

