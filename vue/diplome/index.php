<?php

if ($_SESSION['profil']->role=='Admin' || $_SESSION['profil']->role=='Personnel') {
    $diplomes = $diplome->readAll();
}elseif ($_SESSION['profil']->role=='Etudiant') {
    $id_diplome = $_SESSION['profil']->iduser;
    $diplome = $diplome->readOne($id_diplome);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des diplomes</title>
  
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
<?php  if ($_SESSION['profil']->role=='Admin' || $_SESSION['profil']->role=='Personnel')  {
   ?> 
<div class="container-fluid">
<div class="row">
    <main class="col-md-10 md-2">
        <h1 class="mt-4 mb-4 text-center">Liste des diplomes</h1>

        <a href="app.php?view=create_diplome" class="btn btn-primary mb-3">Ajouter un diplome</a>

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
                        if ($diplomes != null && sizeof($diplomes) > 0):
                            foreach ($diplomes as $diplome):
                                $update = 'app.php?view=update_diplome&key='.$diplome->id_diplome;
                                $delete = 'controller/diplomecontroller.php?action=delete&key='.$diplome->id_diplome;
                                $visuel = 'app.php?view=visuel_diplome&key='.$diplome->id_diplome;
                        ?>
                        <tr>
                            
                            <td><?= htmlspecialchars($diplome->matricule); ?></td>
                            <td><?= htmlspecialchars($diplome->nom); ?></td>
                            <td><?= htmlspecialchars($diplome->prenom); ?></td>
                           
                            <td><?= htmlspecialchars($diplome->nom_departement); ?></td>
                            <td><?= htmlspecialchars($diplome->nom_specialite); ?></td>
                            <td><?= htmlspecialchars($diplome->date_naissance); ?></td>
                            <td><?= htmlspecialchars($diplome->sexe); ?></td>
                            <td><?= htmlspecialchars($diplome->lieu_naissance); ?></td>
                            <td>
                                <?php 
                                $imagePath = htmlspecialchars($diplome->image ?? '');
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

                                    <a href="<?= $visuel ?>" class="btn btn-warning btn-sm mb-1" title="Éditer">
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




  <?php if ($_SESSION['profil']->role=='Etudiant'){ ?>

    <?php  if ($diplome==null) {?>
        
        <center><h1>Diplome indisponible</h1></center>
        <?php }elseif ($diplome==true) { ?>

  <div class="container-fluid">
<div class="row">
    <main class="col-md-10 md-2">
        <h1 class="mt-4 mb-4 text-center">Mon diplome</h1>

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
                      
                                $visuel = 'app.php?view=visuel_diplome&key='.$diplome->id_diplome;
                        ?>
                        <tr>
                            
                            <td><?= htmlspecialchars($diplome->matricule); ?></td>
                            <td><?= htmlspecialchars($diplome->nom); ?></td>
                            <td><?= htmlspecialchars($diplome->prenom); ?></td>
                           
                            <td><?= htmlspecialchars($diplome->nom_departement); ?></td>
                            <td><?= htmlspecialchars($diplome->nom_specialite); ?></td>
                            <td><?= htmlspecialchars($diplome->date_naissance); ?></td>
                            <td><?= htmlspecialchars($diplome->sexe); ?></td>
                            <td><?= htmlspecialchars($diplome->lieu_naissance); ?></td>
                            <td>
                                <?php 
                                $imagePath = htmlspecialchars($diplome->image ?? '');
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
                                 

                                    <a href="<?= $visuel ?>" class="btn btn-warning btn-sm mb-1" title="Éditer">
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

<?php }?>
  <?php } ?>


<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>

</body>
</html>