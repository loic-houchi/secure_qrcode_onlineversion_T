<?php
if ($_SESSION['profil']->role == "Admin" || $_SESSION['profil']->role == "Personnel") {
    $certificats = $certificat->readAll();
} elseif ($_SESSION['profil']->role == "Etudiant") {
    $id_certificat = $_SESSION['profil']->iduser;
    $certificat = $certificat->readOne($id_certificat);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Certificats</title>
  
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

<div class="container-fluid">
    <div class="row">
        <main class="col-md-10 md-2">
        <?php if ($_SESSION['profil']->role == "Admin" || $_SESSION['profil']->role == "Personnel") { ?>
            <h1 class="mt-4 mb-4 text-center">Liste des Certificats</h1>

            <a href="app.php?view=create_certificat" class="btn btn-primary mb-3">Ajouter un certificat</a>

            <div class="table-container">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="thead-light">
                            <tr>
                                <th>ID</th>
                                <th>Matricule</th>
                                <th>Nom</th>
                                <th>Prénom</th>
                                <th>Date de Naissance</th>
                                <th>Sexe</th>
                                <th>Filière</th>
                                <th>Date d'Émission</th>
                                <th>Image</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if ($certificats != null && sizeof($certificats) > 0):
                                $i = 0;

                                foreach ($certificats as $c):
                                    $i++;
                                    $update = 'app.php?view=update_certificat&key=' . $c->id_certificat;
                                    $delete = 'controller/certificatcontroller.php?action=delete&key=' . $c->id_certificat;
                                    $visuel = 'app.php?view=generercertificat&key=' . $c->id_certificat;
                            ?>
                            <tr>
                                <td><?= $i; ?></td>
                                <td><?= $c->matricule; ?></td>
                                <td><?= $c->nom; ?></td>
                                <td><?= $c->prenom; ?></td>
                                <td><?= $c->date_naissance; ?></td>
                                <td><?= $c->sexe; ?></td>
                                <td><?= $c->nom_specialite; ?></td>
                                <td><?= $c->date_delivrance; ?></td>
                                <td>
                                    <?php 
                                    $imagePath = htmlspecialchars($c->image ?? '');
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
                                           onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce certificat ?');">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                        <a href="<?= $visuel ?>" class="btn btn-info btn-sm" title="Visualiser">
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
        <?php } ?>

        <?php if ($_SESSION['profil']->role == "Etudiant"): ?>

            <?php if ($certificat==null) { ?>
               <center> <h1>Certificat indisponible</h1></center>
                <?php }elseif ($certificat==true){?>

            <h1 class="mt-4 mb-4 text-center">Mon Certificat</h1>

            <div class="table-container">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="thead-light">
                            <tr>
                                <th>Matricule</th>
                                <th>Nom</th>
                                <th>Prénom</th>
                                <th>Date de Naissance</th>
                                <th>Sexe</th>
                                <th>Filière</th>
                                <th>Date d'Émission</th>
                                <th>Image</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><?= $certificat->matricule; ?></td>
                                <td><?= $certificat->nom; ?></td>
                                <td><?= $certificat->prenom; ?></td>
                                <td><?= $certificat->date_naissance; ?></td>
                                <td><?= $certificat->sexe; ?></td>
                                <td><?= $certificat->nom_specialite; ?></td>
                                <td><?= $certificat->date_emission; ?></td>
                                <td>
                                    <?php 
                                    $imagePath = htmlspecialchars($certificat->image ?? '');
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
                                        <a href="app.php?view=voir_certificat&key=<?= $certificat->id_certificat; ?>" class="btn btn-info btn-sm" title="Visualiser">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php }?>
        <?php endif; ?>
        </main>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>

</body>
</html>