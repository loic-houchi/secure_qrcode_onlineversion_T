<?php

if ($_SESSION['profil']->role=="Admin"||$_SESSION['profil']->role == "Personnel") {
    $cartes = $carte->readAll();


}elseif($_SESSION['profil']->role == "Etudiant") {
    $idcarte= $_SESSION['profil']->iduser;
    
    $carte = $carte->readOne($idcarte);
    

}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Cartes</title>
  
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
      <?php if($_SESSION['profil']->role=="Admin"||$_SESSION['profil']->role == "Personnel") {?>
        <h1 class="mt-4 mb-4 text-center">Liste des Cartes</h1>

<a href="app.php?view=create_carte" class="btn btn-primary mb-3">Ajouter une carte</a>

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
                    <th>Date d Expiration</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>

                <?php 
    
                if ($cartes != null && sizeof($cartes)>0):
                  $i=0;

                  foreach ($cartes as $e):
                    $i++;
                    $update = 'app.php?view=update_carte&key='.$e->idcarte;
                    $delete = 'controller\cartecontroller.php?action=delete&key='.$e->idcarte;
                    $visuel = 'app.php?view=generercarte&key='.$e->idcarte;
                    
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
                    <td><?=$e->date_expiration ?></td>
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


<?php }?>



<?php

if ($_SESSION['profil']->role=="Etudiant"):?>

        <h1 class="mt-4 mb-4 text-center">Ma  Carte</h1>
<?php  if ($carte == null) {
    echo "<center><h1>CARTE INDISPONIBLE </h1></center>"
 ?>
</div>

<?php }elseif ($carte==true) { ?>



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
                    <th>Date d Expiration</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>

                <?php 
             
             
                    $visuel = 'app.php?view=generercarte&key='.$carte->idcarte;
                    
                ?>
                <tr>
                   
                    <td><?=$carte->matricule ; ?></td>
                     <td><?=$carte->nom ; ?></td>
                    <td><?=$carte->prenom ; ?></td>
                    <td><?=$carte->nom_departement ?></td>
                    <td><?=$carte->nom_specialite ?></td>
                    <td><?=$carte->date_naissance ; ?></td>
                    <td><?=$carte->sexe ; ?></td>
                    <td><?=$carte->lieu_naissance ; ?></td>
                    <td><?=$carte->date_expiration ?></td>
                    <td>
                        <?php 
                        $imagePath = htmlspecialchars($carte->image ?? '');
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

<a href="<?=$visuel?>" class="btn btn-info btn-sm" title="Visualiser">
<i class="fas fa-eye"></i>
</a>
</div>
</td>
                </tr>
             
            </tbody>
        </table>
    </div>

   <?php } ?>

<?php endif;?>
</main>
    



    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>

</body>
</html>

