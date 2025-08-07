<?php

require_once 'service.php';

$specialite = $specialitedb->readAll();
$departement = $departementdb->readAll();

/*************Gestion des erreurs*************/
if(isset($_SESSION['error'] )== true){
$package->getErrorMessage($_SESSION['error']);
unset($_SESSION['error']);
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Université - Page d'Accueil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


    <link rel="stylesheet" href="css/fontawesome.css">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/index.css">
     <link rel="icon" type="image/png" href="image/leo.jpg">
    <style>
        /* Style pour l'image de fond de la modale */
        .modal-content {
            background-image:linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('image/bg2iut.jpg'); /* Remplacez par le chemin de votre image */
            background-size: cover;
            background-position: center;
            color: white;
            padding: 20px; /* Change la couleur du texte pour qu'il soit visible */
        }
        
        .carousel-item{
            width: 600px;
            height: 300px;
        }
      .carousel-item  .carousel-caption{
            font-size: 12px;
        }
        
        
            .video-wrapper {
              width: 1000px;
              height: 500px;
              margin: 0 auto;
            
            }
            
            .video-wrapper iframe {
              width: 100%;
              height: 100%;
              border-radius: 8px;
              box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            }

    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <a class="navbar-brand" href="#">
        <img src="image/l1iut.jpg" style="border-radius: 50px;" alt="Logo de l'Université">
    </a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav mx-auto">
            <li class="nav-item"><a class="nav-link text-white" href="#">Accueil</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="#">Programmes</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="#">Contact</a></li>
        </ul>
        <a href="#" class="btn btn-light" data-toggle="modal" data-target="#loginModal">Se connecter</a>
        <a href="#" class="btn btn-light" data-toggle="modal" data-target="#signupModal">S'inscrire</a>
    </div>
    
</nav><header class="header">
    <h1>Bienvenue à l'Institut Universitaire de Technologie Fotso Victor de Bandjoun</h1>
    
    <p><a href="#" class="btn btn-light" data-toggle="modal" data-target="#loginModal">Se connecter</a></p>
    <a href="#" class="color-primary" style="text-decoration :none; color:white;" data-toggle="modal" data-target="#signupModal"><p>S'inscrire</p></a>
</header>


<!-- SECTION : Pourquoi choisir notre université -->
<section class="features-section py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-5">Pourquoi choisir notre université ?</h2>
    <div class="row text-center">
      <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <i class="bi bi-mortarboard fs-1 text-primary mb-3"></i>
            <h5 class="card-title">Formations de qualité</h5>
            <p class="card-text">Des programmes adaptés aux besoins du marché et dispensés par des experts.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <i class="bi bi-people fs-1 text-primary mb-3"></i>
            <h5 class="card-title">Encadrement personnalisé</h5>
            <p class="card-text">Un suivi rigoureux pour garantir la réussite de chaque étudiant.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <i class="bi bi-globe fs-1 text-primary mb-3"></i>
            <h5 class="card-title">Ouverture internationale</h5>
            <p class="card-text">Des partenariats avec des universités du monde entier.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SECTION : Témoignages -->
<section class="section-testimonials py-5 bg-white">
  <div class="container">
    <h2 class="text-center mb-4">Ils parlent de nous</h2>
    <div class="row">
      <div class="col-md-4">
        <blockquote class="blockquote text-center p-4 shadow-sm">
          <p>"Grâce à l'IUT, j'ai décroché un emploi dès la fin de ma formation."</p>
          <footer class="blockquote-footer">Arnaud, Génie Logiciel</footer>
        </blockquote>
      </div>
      <div class="col-md-4">
        <blockquote class="blockquote text-center p-4 shadow-sm">
          <p>"Des enseignants passionnés, un encadrement parfait !"</p>
          <footer class="blockquote-footer">Fatou, Réseaux & Télécoms</footer>
        </blockquote>
      </div>
      <div class="col-md-4">
        <blockquote class="blockquote text-center p-4 shadow-sm">
          <p>"Une expérience inoubliable, tant sur le plan humain que professionnel."</p>
          <footer class="blockquote-footer">Jean, Maintenance Industrielle</footer>
        </blockquote>
      </div>
    </div>
  </div>
</section>

<!-- SECTION : Statistiques -->
<section class="stats-section py-5 text-white" style="background-color: #003366;">
  <div class="container text-center">
    <h2 class="mb-5">Quelques chiffres</h2>
    <div class="row">
      <div class="col-md-3">
        <h3>30+</h3>
        <p>Spécialités</p>
      </div>
      <div class="col-md-3">
        <h3>100+</h3>
        <p>Enseignants qualifiés</p>
      </div>
      <div class="col-md-3">
        <h3>90%</h3>
        <p>D'insertion professionnelle</p>
      </div>
      <div class="col-md-3">
        <h3>3000+</h3>
        <p>Étudiants formés</p>
      </div>
    </div>
  </div>
</section>

<!-- SECTION : Vidéo -->

<section class="video-section py-5 bg-light">
  <div class="container text-center">
    <h2 class="mb-4">Découvrez notre campus en vidéo</h2>
    <div class="video-wrapper mx-auto">
      <iframe src="image/video.mp4" title="Présentation campus" allowfullscreen></iframe>
    </div>
  </div>
</section>


<!-- SECTION : Actualités -->
<section class="news-section py-5 bg-white">
  <div class="container">
    <h2 class="text-center mb-4">Actualités récentes</h2>
    <div class="row">
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <h5 class="card-title">Forum de l'emploi 2025</h5>
            <p class="card-text">Rencontrez plus de 50 entreprises du secteur technologique.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <h5 class="card-title">Lancement du Master Pro</h5>
            <p class="card-text">Nouvelle formation en cybersécurité à partir de septembre.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <h5 class="card-title">Hackathon interuniversitaire</h5>
            <p class="card-text">Nos étudiants remportent le 1er prix avec un projet innovant.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- Modale de connexion -->
<div class="modal fade" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content p-4"> <!-- Ajout de padding pour le contenu -->
            <div class="modal-header">
                <h5 class="modal-title" id="loginModalLabel">Connexion</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="controller/connexionController.php?action=connexion" method="POST">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Mot de passe</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="modal-footer">
                        <input type="reset" class="btn btn-secondary" value="Annuler" data-dismiss="modal">
                        <input type="submit" class="btn btn-primary" value="Se connecter">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modale d'inscription -->
<div class="modal fade" id="signupModal" tabindex="-1" role="dialog" aria-labelledby="signupModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content p-4">
            <div class="modal-header">
                <h5 class="modal-title" id="signupModalLabel">Inscription</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="controller/connexionController.php?action=inscrire" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="username">Nom d'utilisateur</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Mot de passe</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="form-group">
                        <label for="nom">Nom</label>
                        <input type="text" class="form-control" id="nom" name="nom" required>
                    </div>
                    <div class="form-group">
                        <label for="prenom">Prénom</label>
                        <input type="text" class="form-control" id="prenom" name="prenom" required>
                    </div>
                    <div class="form-group">
                        <label for="iddepartement">Département</label>
                        <select name="iddepartement" id="iddepartement" class="form-select" required>
                        <?php
                        if ($departement != null && sizeof($departement) > 0):
                            foreach ($departement as $c):
                        ?>
                            <option value="<?= $c->iddepartement ?>">
                                (<?= $c->nom_departement ?>)
                            </option>
                        <?php
                            endforeach;
                        endif;
                        ?>
                    </select>
                    </div>
                    <div class="form-group">
                        <label for="id_specialite">Spécialité</label>
                        <select name="id_specialite" id="id_specialite" class="form-select" required>
                        <?php
                        if ($specialite != null && sizeof($specialite) > 0):
                            foreach ($specialite as $c):
                        ?>
                            <option value="<?= $c->id_specialite ?>">
                                (<?= $c->nom_specialite ?>)
                            </option>
                        <?php
                            endforeach;
                        endif;
                        ?>
                    </select>
                    </div>
                    <div class="form-group">
                        <label for="date_naissance">Date de Naissance</label>
                        <input type="date" class="form-control" id="date_naissance" name="date_naissance" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Sexe</label>
                        <div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="sexe" id="masculin" value="Masculin" required>
                                <label class="form-check-label" for="masculin">Masculin</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="sexe" id="feminin" value="Feminin" required>
                                <label class="form-check-label" for="feminin">Féminin</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="lieu_naissance">Lieu de Naissance</label>
                        <input type="text" class="form-control" id="lieu_naissance" name="lieu_naissance" required>
                    </div>
                    <div class="form-group">
                        <label for="image">Photo</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
                    </div>
                    <div class="modal-footer">
                        <input type="reset" class="btn btn-secondary" value="Annuler" data-dismiss="modal">
                        <input type="submit" class="btn btn-primary" value="S'inscrire">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="script/jquery-3.5.1.slim.min.js"></script>
<script src="script/popper.min.js"></script>
<script src="script/bootstrap.min.js"></script>
<script src="script/bootstrap.bundle.min.js"></script>
</body>
</html>