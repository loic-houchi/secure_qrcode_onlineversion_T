<?php




if ($_SESSION['profil']->role == "Admin" || $_SESSION['profil']->role == "Personnel") {
    $releves = $releve->readAll();
    
    
} 


if ($_SESSION['profil']->role == "Etudiant") {
    
    $id_releve = $_SESSION['profil']->iduser;
    $releve = $releve->readOne($id_releve);
   
    
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Releves</title>
  
    <style>
        .img-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }
        .table-container {
            width: 100%;
            margin-left: 10%;
        }
    </style>
</head>
<body>

<?php 
if ($_SESSION['profil']->role == "Admin" || $_SESSION['profil']->role == "Personnel") { ?>

<div class="container-fluid">
    <div class="row">
        <main class="col-md-10 md-2">
            <h1 class="mt-4 mb-4 text-center">Liste des Releves</h1>

            <a href="app.php?view=create_releve" class="btn btn-primary mb-3">Ajouter un Releve</a>

            <div class="table-container">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="thead-light">
                            <tr>
                                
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
                            if ($releves != null && sizeof($releves) > 0):
                                foreach ($releves as $releve):
                                    $update = 'app.php?view=update_releve&key='.$releve->id_releve;
                                    $delete = 'controller/relevecontroller.php?action=delete&key='.$releve->id_releve;
                                    $visuel = 'app.php?view=visuel&key='.$releve->id_releve;
                            ?>
                            <tr>
                                
                                <td><?= htmlspecialchars($releve->matricule); ?></td>
                                <td><?= htmlspecialchars($releve->nom); ?></td>
                                <td><?= htmlspecialchars($releve->prenom); ?></td>
                               
                                <td><?= htmlspecialchars($releve->nom_departement); ?></td>
                                <td><?= htmlspecialchars($releve->nom_specialite); ?></td>
                                <td><?= htmlspecialchars($releve->date_naissance); ?></td>
                                <td><?= htmlspecialchars($releve->sexe); ?></td>
                                <td><?= htmlspecialchars($releve->lieu_naissance); ?></td>
                                <td>
                                    <?php 
                                    $imagePath = htmlspecialchars($releve->image ?? '');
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
                                        <a href="<?= $update ?>" class="btn btn-warning btn-sm mb-1" title="Éditer">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="<?= $delete ?>" class="btn btn-danger btn-sm mb-1" title="Supprimer" 
                                           onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce relevé ?');">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>

                                        <a href="<?= $visuel ?>" class="btn btn-warning btn-sm mb-1" title="Visuel">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

<?php } ?>



<?php  if ($_SESSION['profil']->role == "Etudiant") {?>

<?php if($releve==null){?> 
 <center>Releve Indisponible</center>

<?php }elseif($releve== true){ ?> 


<div class="container-fluid">
    <div class="row">
        <main class="col-md-10 md-2">
            <h1 class="mt-4 mb-4 text-center">Mon rele</h1>

           

            <div class="table-container">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="thead-light">
                            <tr>
                                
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
                           
                            <tr>
                                 <?php 
                             $visuel = 'app.php?view=visuel&key='.$releve->id_releve;
                            ?>
                                <td><?= htmlspecialchars($releve->matricule); ?></td>
                                <td><?= htmlspecialchars($releve->nom); ?></td>
                                <td><?= htmlspecialchars($releve->prenom); ?></td>
                               
                                <td><?= htmlspecialchars($releve->nom_departement); ?></td>
                                <td><?= htmlspecialchars($releve->nom_specialite); ?></td>
                                <td><?= htmlspecialchars($releve->date_naissance); ?></td>
                                <td><?= htmlspecialchars($releve->sexe); ?></td>
                                <td><?= htmlspecialchars($releve->lieu_naissance); ?></td>
                                <td>
                                     <?php 
                                    $imagePath = htmlspecialchars($releve->image ?? '');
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

                                        <a href="<?= $visuel ?>" class="btn btn-warning btn-sm mb-1" title="Visuel">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                                  </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>



<?php } ?>
<?php } ?>

</body>
</html>