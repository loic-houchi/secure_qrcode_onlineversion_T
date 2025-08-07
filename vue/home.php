<?php


if ($_SESSION['profil']->role=="Admin") {
        $nombre_user=$userdb->userCount();
        $nombre_Etudiant=$etudiant->etudiantCount();
        $nombre_specialite=$specialitedb->specialiteCount();
        $nombre_departement=$departementdb->departementCount();
        $nombre_carte=$carte->carteCount();
         $nombre_releve=$releve->releveCount();
          $nombre_diplome=$diplome->diplomeCount();
           $nombre_certificat=$certificat->certificatCount();
           
        $nombre_support=$supportdb->supportCount();
        $userCounts = $userdb->getUserDataByWeek();
        
          
      
        
      
        


}elseif($_SESSION['profil']->role == "Etudiant") {
    
   $idetudiant= $_SESSION['profil']->iduser;
   
   $idcarte= $_SESSION['profil']->iduser;
   $id_diplome= $_SESSION['profil']->iduser;
   
   $id_releve= $_SESSION['profil']->iduser;
   
   $id_certificat= $_SESSION['profil']->iduser;
   
   
   $etudiant = $etudiant->readOne($idetudiant);
     
    $diplome = $diplome->readOne($id_diplome);
    
    $carte = $carte->readOne($idcarte);
    $releve = $releve->readOne($id_releve);
    $certificat = $certificat->readOne($id_certificat);
    
  
}elseif($_SESSION['profil']->role == "Personnel"){
    
    $id= $_SESSION['profil']->iduser;
     
     $nombre_Etudiant=$etudiant->etudiantCount();
        $nombre_specialite=$specialitedb->specialiteCount();
        $nombre_departement=$departementdb->departementCount();
        $nombre_carte=$carte->carteCount();
         $nombre_releve=$releve->releveCount();
          $nombre_diplome=$diplome->diplomeCount();
          $nombre_certificat=$certificat->certificatCount();
           
        $nombre_support=$supportdb->supportCountByuser($id);
        
      
       
        
        
 
    
}
?>

<script>
    var userCounts = <?php echo json_encode($userCounts); ?>; // Convertir en JSON
</script>




<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
    <title>Dashboard</title>
    <style>
      
        .card {
            cursor: pointer;
            transition: transform 0.2s;
        }
        .card:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body>



    <div class="container-fluid p-4">
        <h2 class="mb-4">Tableau de Bord</h2>
        <div class="row">

            <!-- Gestion de la vue de l admin -->
        <?php if ($_SESSION['profil']->role == 'Admin') { ?>
            <div class="col-md-4">
                <div class="card bg-primary text-white mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Utilisateurs</h5>
                        <p class="card-text">Nombre total: <strong><?= $nombre_user->nombre ;?></strong></p>
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="card bg-primary text-white mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Etudiants</h5>
                        <p class="card-text">Nombre total: <strong><?= $nombre_Etudiant->nombre ;?></strong></p>
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Documents</h5>
                        <p class="card-text"> Total Cartes: <strong><?= $nombre_carte->nombre;  echo "  ,   ";   ?></strong> Total  Certificat: <strong><?= $nombre_certificat->nombre ;?></strong><br>
                           Total Diplome: <strong><?= $nombre_diplome->nombre;  echo "  ,   ";   ?></strong> Total  Releve: <strong><?= $nombre_releve->nombre ;?></strong>
                                                             
                    </p>
                         
                        <!-- <p class="card-text">Cartes: <?= $nombre_Etudiant->nombre ;?></p>
                        <p class="card-text">Cartes: <?= $nombre_Etudiant->nombre ;?></p> -->
                        <i class="fas fa-file-alt fa-2x"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Specialites</h5>
                        <p class="card-text">Nombre Total: <strong><?= $nombre_specialite->nombre ;?></strong></p>
                        <i class="fas fa-file-alt fa-2x"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Departement</h5>
                        <p class="card-text">Nombre Total: <strong><?=$nombre_departement->nombre?></strong></p>
                        <i class="fas fa-file-alt fa-2x"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-primary text-white mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Support de Cours</h5>
                        <p class="card-text"> Total  Supports: <strong><?= $nombre_support->nombre ;?></strong> </p>
                        <i class="fas fa-chart-line fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-6">
                <canvas id="barChart" width="300" heigt="150"></canvas>
            </div>
            <div class="col-md-6">
            <canvas id="lineChart" width="400" height="200"></canvas>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card bg-info text-white mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Résumé des activités</h5>
                        <p class="card-text">Aperçu des dernières actions effectuées.</p>
                        <i class="fas fa-tasks fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php }?>
    
   <?php if ($_SESSION['profil']->role == 'Personnel') { ?>

    <div class="col-md-4">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <h5 class="card-title">Etudiants</h5>
                    <p class="card-text">Nombre total: <strong><?= $nombre_Etudiant->nombre ;?></strong></p>
                    <i class="fas fa-users fa-2x"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white mb-4">
                <div class="card-body">
                    <h5 class="card-title">Documents</h5>
                    <p class="card-text"> Total Cartes: <strong><?= $nombre_carte->nombre;  echo "  ,   ";   ?></strong> Total  Certificat: <strong><?= $nombre_certificat->nombre ;?></strong><br>
                       Total Diplome: <strong><?= $nombre_diplome->nombre;  echo "  ,   ";   ?></strong> Total  Releve: <strong><?= $nombre_releve->nombre ;?></strong>
                                                         
                </p>
                    <i class="fas fa-file-alt fa-2x"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white mb-4">
                <div class="card-body">
                    <h5 class="card-title">Specialites</h5>
                    <p class="card-text">Nombre Total: <strong><?= $nombre_specialite->nombre ;?></strong></p>
                    <i class="fas fa-file-alt fa-2x"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white mb-4">
                <div class="card-body">
                    <h5 class="card-title">Departement</h5>
                    <p class="card-text">Nombre Total: <strong><?=$nombre_departement->nombre?></strong></p>
                    <i class="fas fa-file-alt fa-2x"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <h5 class="card-title">Mes Supports</h5>
                    <p class="card-text">Nombre Total: <strong><?php echo $nombre_support; ?></strong></p>
                    <i class="fas fa-chart-line fa-2x"></i>
                </div>
            </div>
        </div>
    </div>

    <?php }?>

         <!-- Gestion des Etudiants  -->




  <?php if ($_SESSION['profil']->role == 'Etudiant') { ?>
<div class="container mt-4">
    <div class="alert alert-info d-flex justify-content-between align-items-center shadow-sm">
        <div>
            <h4>Bienvenue, <?= $_SESSION['profil']->nom . ' ' . $_SESSION['profil']->prenom ?> 🎓</h4>
            <p>Voici un aperçu de votre espace personnel.</p>
        </div>
            <?php 
            $imagePath = htmlspecialchars($etudiant->image ?? '');
            $fullImagePath = 'uploads/' . basename($imagePath);
            $imgStyle = 'width: 80px; height: 80px; object-fit: cover; border-radius: 50%;';
            
            if (!empty($imagePath) && file_exists($fullImagePath)) {
                echo "<img src=\"$fullImagePath\" alt=\"Image\" style=\"$imgStyle\" class=\"img-circle\">";
            } else {
                echo "<img src=\"path/to/default/image.jpg\" alt=\"Image par défaut\" style=\"$imgStyle\" class=\"img-circle\">";
            }
            ?>

    </div>

     Statistiques 
   <div class="row text-center mb-4">
    <div class="col-md-3 mb-3">
        <div class="p-3 bg-light border rounded shadow-sm">
            <i class="fas fa-id-card fa-2x text-primary mb-2"></i>
            <h6>Carte Étudiant</h6>
            <span class="badge bg-primary">
                <?= $carte == null ? "non disponible" : "disponible"; ?>
            </span>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="p-3 bg-light border rounded shadow-sm">
            <i class="fas fa-file-alt fa-2x text-success mb-2"></i>
            <h6>Relevé de notes</h6>
            <span class="badge bg-success">
                <?= $releve == null ? "non disponible" : "disponible"; ?>
            </span>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="p-3 bg-light border rounded shadow-sm">
            <i class="fas fa-certificate fa-2x text-warning mb-2"></i>
            <h6>Certificat</h6>
            <span class="badge bg-warning text-dark">
                <?= $certificat == null ? "non disponible" : "disponible"; ?>
            </span>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="p-3 bg-light border rounded shadow-sm">
            <i class="fas fa-graduation-cap fa-2x text-danger mb-2"></i>
            <h6>Diplôme</h6>
            <span class="badge bg-danger">
                <?= $diplome == null ? "non disponible" : "disponible"; ?>
            </span>
        </div>
    </div>
</div>


   <!-- Tableau des documents avec descriptions à la place des dates -->

<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white">
        📄 Mes documents officiels
    </div>
    <div class="card-body p-0">
        <table class="table table-striped m-0">
            <thead class="table-light">
                <tr>
                    <th>Document</th>
                    <th>Description</th>
                    <th>Date de génération</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $documents = [
                    [
                        'nom' => 'Carte Étudiant',
                        'texte' => 'Identifiant visuel officiel de l’étudiant',
                        'dispo' => $carte != null,
                        'lien' => $carte != null ? 'app.php?view=generercarte&key='.$carte->idcarte : '',
                        'btn' => 'primary',
                        'date' => $carte->date_expiration ?? null
                    ],
                    [
                        'nom' => 'Relevé de Notes',
                        'texte' => 'Notes et moyennes obtenues durant les semestres',
                        'dispo' => $releve != null,
                        'lien' => $releve != null ? 'app.php?view=visuel&key='.$releve->id_releve : '',
                        'btn' => 'success',
                        'date' => $releve->date_generation ?? null
                    ],
                    [
                        'nom' => 'Diplôme',
                        'texte' => 'Document officiel de fin de formation',
                        'dispo' => $diplome != null,
                        'lien' => $diplome != null ? 'app.php?view=visuel_diplome&key='.$diplome->id_diplome : '',
                        'btn' => 'secondary',
                        'date' => $diplome->date_generation ?? null
                    ],
                    [
                        'nom' => 'Certificat de scolarité',
                        'texte' => 'Attestation prouvant que vous êtes inscrit',
                        'dispo' => $certificat != null,
                        'lien' => $certificat != null ? 'app.php?view=generercertificat&key='.$certificat->id_certificat : '',
                        'btn' => 'secondary',
                        'date' => $certificat->date_delivrance ?? null
                    ],
                ];

                foreach ($documents as $doc) {
                    $badge = $doc['dispo']
                        ? "<span class='badge bg-success'>Disponible</span>"
                        : "<span class='badge bg-danger'>Indisponible</span>";

                    $button = $doc['dispo']
                        ? "<a href='{$doc['lien']}' class='btn btn-sm btn-outline-{$doc['btn']}'>Voir</a>"
                        : "<button class='btn btn-sm btn-outline-secondary' disabled>Voir</button>";

                    $dateGen = $doc['dispo']
                        ? date('d/m/Y H:i:s', strtotime($doc['date']))
                        : "<span class='text-muted'> -- -- --</span>";

                    echo "<tr>
                            <td>{$doc['nom']}</td>
                            <td>{$doc['texte']}</td>
                            <td>$dateGen</td>
                            <td>$badge</td>
                            <td>$button</td>
                        </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>




     Objectifs ou messages 
    <div class="alert alert-secondary shadow-sm">
        <h5>🎯 Vos objectifs</h5>
        <ul>
            <li>⚡ Valider tous vos modules ce semestre</li>
            <li>📥 Télécharger votre certificat de scolarité</li>
            <li>👨‍🎓 Préparer votre dossier de diplôme</li>
        </ul>
    </div>

     Informations personnelles 
<div class="card shadow-sm mb-3">
    <div class="card-header bg-dark text-white">👤 Informations personnelles</div>
    <div class="card-body">
        <div class="row">
             
            <div class="col-md-8">
                 <p><strong>Matricule :</strong> <?php echo $etudiant->matricule ?></p>
                <p><strong>Département :</strong> <?php echo $etudiant->nom_departement ?></p>
                <p><strong>Spécialité :</strong> <?php echo $etudiant->nom_specialite ?></p>
                 <p><strong>Sexe :</strong> <?php echo $etudiant->sexe ?></p>
            </div>

          
            <div class="col-md-4">
                <p><strong>Nom :</strong> <?= $_SESSION['profil']->nom ?></p>
                <p><strong>Prénom :</strong> <?= $_SESSION['profil']->prenom ?></p>
                <p><strong>Date Naissance :</strong> <?= $etudiant->date_naissance ?></p>
                <p><strong>Lieu Naissance :</strong> <?= $etudiant->lieu_naissance ?></p>
            </div>
        </div>
    </div>
</div>

<?php } ?>






</div>


<script src="script/chart.js"></script>

<script>
    // Bar Chart
    
var ctxBar = document.getElementById('barChart').getContext('2d');

// Libellés des jours
var labels = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];

var barChart = new Chart(ctxBar, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Inscriptions par jour de la semaine',
            data: userCounts, // injecté par PHP
            backgroundColor: 'rgba(75, 192, 192, 0.6)',
            borderColor: 'rgba(75, 192, 192, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});


        // Exemple de code pour créer un graphique avec Chart.js
        var ctx = document.getElementById('studentChart').getContext('2d');
        var studentChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Cartes', 'Certificats', 'Diplômes', 'Relevés'],
                datasets: [{
                    label: 'Nombre',
                    data: [<?= $nombre_carte->nombre; ?>, <?= $nombre_certificat->nombre; ?>, <?= $nombre_diplome->nombre; ?>, <?= $nombre_releve->nombre; ?>],
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    
</script>
</body>
</html>