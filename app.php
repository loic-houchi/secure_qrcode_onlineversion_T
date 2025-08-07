<?php
	/***********Gestion des services**************/
	require_once 'service.php';
	// /***********Fin Gestion des services**************/
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Pragma: no-cache");
	/*************Gestion des erreurs*************/
      if(isset($_SESSION['error'] )== true){
      $package->getErrorMessage($_SESSION['error']);
      unset($_SESSION['error']);
      }
    //   /*************Fin Gestion des erreurs*******/

    
  
// Autoriser accès si un token QR est fourni (cas du scan)
if (!isset($_SESSION['profil'])) {
    if (isset($_GET['token'], $_GET['key'], $_GET['type'])) {

        $cleSecrete = "MaCléSuperSecrète123456";
        $id = $_GET['key'];
        $tokenRecu = $_GET['token'];
        $type = $_GET['type'];

        // Calcul du token attendu à partir de la clé
        $tokenAttendu = hash_hmac('sha256', $id, $cleSecrete);

        if (hash_equals($tokenAttendu, $tokenRecu)) {
            // Token valide : afficher le document public selon le type
           switch ($type) {
                   case 'carte':
    $cleSecrete = "MaCléSuperSecrète123456";

    // Récupérer les paramètres
    $idcarte = $_GET['key'] ?? null;
    $tokenRecu = $_GET['token'] ?? null;
    $modeQRCode = isset($tokenRecu); // Vérifie si on vient du QR Code

    // Cas 1 : Accès sans token et sans session active -> rejeté
    if (!$modeQRCode && !isset($_SESSION['profil'])) {
        $_SESSION['error'] = array(
            'type' => 'danger',
            'message' => 'Tentative de connexion malveillante.'
        );
        header('Location: index.php');
        exit();
    }

  
    if ($modeQRCode) {
        $tokenAttendu = hash_hmac('sha256', $idcarte, $cleSecrete);
        if (!hash_equals($tokenAttendu, $tokenRecu)) {
            die("Tentative de connexion malveillante détectée.");
        }
    }

    // Charger les informations de l'étudiant
    $infoEtudiant = $carte->read($idcarte);

    if (!$infoEtudiant) {
        die("Étudiant introuvable pour l'ID : $idcarte");
    }

    // Toujours générer l'URL avec QR Code, même si on vient déjà d'un QR code
    $ip_serveur = "https://iut-fv-securisationqrcode.isn-bafoussam.com/";
    $token = hash_hmac('sha256', $idcarte, $cleSecrete);
    $type = "carte";
    $urlCarte = $ip_serveur . "app.php?view=generercarte.php&key=" . urlencode($idcarte) . "&token=" . $token . "&type=" . $type;
    $qrCodeImage = "https://api.qrserver.com/v1/create-qr-code/?data=" . urlencode($urlCarte) . "&size=150x150";

    // Chemin vers l’image de l’étudiant
    $imagePath = file_exists('uploads/' . $infoEtudiant->image) ? 'uploads/' . $infoEtudiant->image : 'image/default.png';

    // Inclure la vue publique de la carte
    include 'vue/carte/public_carte.php';
    break;

                    case 'diplome':
                       

// La clé secrète partagée
$cleSecrete = "MaCléSuperSecrète123456"; 

// Récupérer les paramètres dans l'URL
$id_diplome = $_GET['key'] ?? null;
$tokenRecu = $_GET['token'] ?? null;
$modeQRCode = isset($tokenRecu); // Vérifier si on vient du QR Code

// Cas 1 : Accès sans token et sans session active -> rejeté
if (!$modeQRCode && !isset($_SESSION['profil'])) {
    $_SESSION['error'] = array(
        'type' => 'danger',
        'message' => 'Tentative de connexion malveillante.'
    );
    header('Location: index.php');
    exit();
}

// Cas 2 : Accès via QR Code -> Validation du token
if ($modeQRCode) {
    $tokenAttendu = hash_hmac('sha256', $id_diplome, $cleSecrete);
    if (!hash_equals($tokenAttendu, $tokenRecu)) {
        die("Tentative de connexion malveillante détectée.");
    }
}

// Charger les données du diplôme
$dataDiplome = $diplome->read($id_diplome);

if (!$dataDiplome) {
    die("Diplôme introuvable pour l'ID : $id_diplome");
}

// Récupérer l'ID de l'étudiant
$idetudiant = $dataDiplome->idetudiant;

// Calculer les moyennes et mentions
$moyAnnee = $notedb->calculMoyenneAnnuelle($idetudiant);
$mention = $notedb->getMention($moyAnnee);

// Créer l'URL de vérification unique pour le diplôme
$ip_serveur = "https://iut-fv-securisationqrcode.isn-bafoussam.com/"; // URL de l'application
$token = hash_hmac('sha256', $id_diplome, $cleSecrete);
$type = "diplome"; // Spécifier qu'il s'agit d'un diplôme
$urlDiplome = $ip_serveur . "app.php?view=visuel_diplome&key=" . urlencode($id_diplome) . "&token=" . $token . "&type=" . $type;

// Générer le QR Code pour l'URL du diplôme
$qrCodeImage = "https://api.qrserver.com/v1/create-qr-code/?data=" . urlencode($urlDiplome) . "&size=150x150";

// Formater la date de génération du diplôme
$dateGeneration = date('d/m/Y', strtotime($dataDiplome->date_generation));



                        include 'vue/diplome/public_diplome.php';
                        break;
                        
                        
                        
                        
                  case 'certificat':
                      
   $cleSecrete = "MaCléSuperSecrète123456"; 
    $id_certificat = $_GET['key'] ?? null;
    $tokenRecu = $_GET['token'] ?? null;
    $modeQRCode = isset($tokenRecu);

    // Cas 1 : Accès direct sans token et sans session → rejet
    if (!$modeQRCode && !isset($_SESSION['profil'])) {
        $_SESSION['error'] = array(
            'type' => 'danger',
            'message' => 'Tentative de connexion malveillante.'
        );
        header('Location: index.php');
        exit();
    }

    // Cas 2 : Accès via QR code → on vérifie le token
    if ($modeQRCode) {
        $tokenAttendu = hash_hmac('sha256', $id_certificat, $cleSecrete);
        if (!hash_equals($tokenAttendu, $tokenRecu)) {
            die("Tentative de connexion malveillante détectée.");
        }
    }

    // Charger les données du certificat
    $infoCertificat = $certificat->read($id_certificat);
    if (!$infoCertificat) {
        die("Certificat introuvable pour l'ID : $id_certificat");
    }

$ip_serveur = "https://iut-fv-securisationqrcode.isn-bafoussam.com/";
$token = hash_hmac('sha256', $id_certificat, $cleSecrete);
$type = "certificat";

$urlCertificat = $ip_serveur . "app.php?view=generercertificat&key=" . urlencode($id_certificat) . "&token=" . $token . "&type=" . $type;

$qrCodeImage = "https://api.qrserver.com/v1/create-qr-code/?data=" . urlencode($urlCertificat) . "&size=150x150";

    include 'vue/certificatscolarite/public_certificat.php';
    break;
    
    
    
    
    

                  
case 'releve':
    $cleSecrete = "MaCléSuperSecrète123456";  // Clé secrète utilisée pour générer et valider le token
    $id_releve = $_GET['key'] ?? null;        // ID du relevé de notes
    $tokenRecu = $_GET['token'] ?? null;      // Token reçu dans l'URL
    $modeQRCode = isset($tokenRecu);          // Vérifier si on est en mode QR Code

    // Cas 1 : Accès direct sans token et sans session => rejet
    if (!$modeQRCode && !isset($_SESSION['profil'])) {
        $_SESSION['error'] = array(
            'type' => 'danger',
            'message' => 'Tentative de connexion malveillante.'
        );
        header('Location: index.php');
        exit();
    }

    // Cas 2 : Accès via QR code => on vérifie le token
    if ($modeQRCode) {
        $tokenAttendu = hash_hmac('sha256', $id_releve, $cleSecrete);  // Générer le token attendu basé sur l'ID du relevé
        if (!hash_equals($tokenAttendu, $tokenRecu)) {  // Vérification de l'intégrité du token
            die("Tentative de connexion malveillante détectée.");
        }
    }

    // Charger les données du relevé de notes
    $releve = $releve->read($id_releve);
    if (!$releve) {
        die("Relevé introuvable pour l'ID : $id_releve");
    }

    // Récupérer les notes et calculer les moyennes
    $idetudiant = $releve->idetudiant;
    $notesS1 = $notedb->getNotesBySemestre($idetudiant, 1);
    $notesS2 = $notedb->getNotesBySemestre($idetudiant, 2);
    $moyS1 = $notedb->calculMoyenneSemestre($idetudiant, 1);
    $moyS2 = $notedb->calculMoyenneSemestre($idetudiant, 2);
    $moyAnnee = $notedb->calculMoyenneAnnuelle($idetudiant);
    $mention = $notedb->getMention($moyAnnee);

    // Générer l'URL avec token pour vérifier l'intégrité via QR Code
    $ip_serveur = "https://tonsite.com/";  // Change avec ton propre domaine
    $token = hash_hmac('sha256', $id_releve, $cleSecrete);  // Créer un token unique
    $urlReleve = $ip_serveur . "app.php?view=releve&key=" . urlencode($id_releve) . "&token=$token" . "&type=$type";

    $type='releve';
    $qrUrl = "https://api.qrserver.com/v1/create-qr-code/?data=" . urlencode($urlReleve) . "&size=100x100";

    // Inclure la vue pour afficher le relevé
    include 'vue/releve/public_releve.php';  // Afficher le relevé de notes avec l'URL du QR Code
    break;
    
    
    
    
   





                    default:
                        echo "<p>Type de document inconnu.</p>";
                        break;
                }

        } else {
            echo "<p>Le token est invalide ou a été modifié.</p>";
        }

        exit(); // Très important pour ne pas charger l'application complète
    } else {
        $_SESSION['error'] = array(
            'type' => 'danger',
            'message' => 'Tentative de connexion malveillante.'
        );
        header('Location: index.php');
        exit();
    
    }
}



    
    //  /*************Fin Gestion des profils*************/


	/***********Gestion de la vue*****************/
	$view = null;
	if(isset($_GET['view']) == true){
		$view = $_GET['view'];
	}
	/***********Fin Gestion de la vue*****************/

$user=$_SESSION['profil']->role;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Université - Page d'Accueil</title>
    <link rel="stylesheet" href="css/fontawesome.css">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/app.css">
    <link rel="icon" type="image/png" href="images/leo.jpg">
</head>
<body>
    
         <!--gestion de l Admin-->
         
 <?php if ($_SESSION['profil']->role == 'Admin') { ?>
<nav class="navbar navbar-expand-lg navbar-dark" id="navbar">
    <a class="navbar-brand" href="#">
        <img src="image/l1iut.jpg" class="mr-5" style="border-radius: 50px;widht:100;height: 100px; margin-left:100px;">
       <span class="mr-5 text-white">Statut : <strong><?php echo $user?></strong></span>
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
        <a href="controller/deconnexionController.php" class="btn btn-light">Deconnexion</a>
    </div>
</nav>

<button class="btn btn-light toggle-btn" id="toggleBtn" onclick="toggleSidebar()">☰ Menu</button>

<div class="sidebar" id="sidebar">
    <h4>Menu</h4><br>

       

   
        <a href="app.php?view=home"><i class="fas fa-home" style="font-size:20px;"></i> Home</a>
        <a href="app.php?view=etudiant"><i class="fas fa-user-graduate" style="font-size:20px;"></i> Etudiant</a>
        <a class="nav-link" data-bs-toggle="collapse" href="#documentsMenu" role="button" aria-expanded="false" aria-controls="documentsMenu">
            <i class="fas fa-folder" style="font-size:20px;"></i> Documents
        </a>
        <div class="collapse" id="documentsMenu">
            <ul class="list-unstyled ps-3">
                <li><a class="nav-link" href="app.php?view=carte"><i class="fas fa-credit-card" style="font-size:18px;"></i> Carte</a></li>
                <li><a class="nav-link" href="app.php?view=certificat"><i class="fas fa-certificate" style="font-size:18px;"></i> Certificat</a></li>
                <li><a class="nav-link" href="app.php?view=support"><i class="fas fa-file-alt" style="font-size:18px;"></i> Support</a></li>
                <li><a class="nav-link" href="app.php?view=releve"><i class="fas fa-file-alt" style="font-size:18px;"></i> Releve</a></li>
                <li><a class="nav-link" href="app.php?view=diplome"><i class="fas fa-file-alt" style="font-size:18px;"></i> Diplome</a></li>
            </ul>
        </div>

        <a class="nav-link" data-bs-toggle="collapse" href="#NoteMenu" role="button" aria-expanded="false" aria-controls="NoteMenu">
            <i class="fas fa-folder" style="font-size:20px;"></i> Gerer les Notes
        </a>
        <div class="collapse" id="NoteMenu">
            <ul class="list-unstyled ps-3">
            <li><a href="app.php?view=specialite"><i class="fas fa-credit-card" style="font-size:20px;"></i> Specialite</a></li>
           <li> <a href="app.php?view=departement"><i class="fas fa-file-alt" style="font-size:20px;"></i> Departement</a></li>
       <li> <a href="app.php?view=listesemestre"><i class="fas fa-credit-card" style="font-size:20px;"></i> Semestre</a></li>
       <li> <a href="app.php?view=liste_matiere"><i class="fas fa-file-alt" style="font-size:20px;"></i> Matiere</a></li>
       <li><a href="app.php?view=liste_matierespecialite"><i class="fas fa-file-alt" style="font-size:20px;"></i> Matiere par specialité</a></li>
       <li> <a href="app.php?view=liste_note"><i class="fas fa-file-alt" style="font-size:20px;"></i> Note</a></li>
            </ul>
        </div>




        <a href="app.php?view=user"><i class="fas fa-users" style="font-size:20px;"></i> Users</a>
        <a href="app.php?view=settings"><i class="fas fa-cog" style="font-size:20px;"></i> Paramètres</a>
        <p><a href="controller/deconnexionController.php"><i class="fas fa-sign-out-alt" style="font-size:20px;"></i> Deconnexion</a></p>
        
       </div>
       
    <?php } ?>

                               <!-- Gestion de la vue du personnel -->

    <?php if ($_SESSION['profil']->role == 'Personnel') { ?>
   
   
   <nav class="navbar navbar-expand-lg navbar-dark" id="navbar">
    <a class="navbar-brand" href="#">
        <img src="image/l1iut.jpg" class="mr-5" style="border-radius: 50px;widht:100;height: 100px; margin-left:100px;">
       <span class="mr-5 text-white">Statut : <strong><?php echo $user?></strong></span>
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
        <a href="controller/deconnexionController.php" class="btn btn-light">Deconnexion</a>
    </div>
</nav>

<button class="btn btn-light toggle-btn" id="toggleBtn" onclick="toggleSidebar()">☰ Menu</button>

<div class="sidebar" id="sidebar">
    <h4>Menu</h4><br>

       

   
        <a href="app.php?view=home"><i class="fas fa-home" style="font-size:20px;"></i> Home</a>
        <a href="app.php?view=etudiant"><i class="fas fa-user-graduate" style="font-size:20px;"></i> Etudiant</a>
        <a class="nav-link" data-bs-toggle="collapse" href="#documentsMenu" role="button" aria-expanded="false" aria-controls="documentsMenu">
            <i class="fas fa-folder" style="font-size:20px;"></i> Documents
        </a>
        <div class="collapse" id="documentsMenu">
            <ul class="list-unstyled ps-3">
                <li><a class="nav-link" href="app.php?view=carte"><i class="fas fa-credit-card" style="font-size:18px;"></i> Carte</a></li>
                <li><a class="nav-link" href="app.php?view=certificat"><i class="fas fa-certificate" style="font-size:18px;"></i> Certificat</a></li>
                <li><a class="nav-link" href="app.php?view=support"><i class="fas fa-file-alt" style="font-size:18px;"></i> Support</a></li>
                <li><a class="nav-link" href="app.php?view=releve"><i class="fas fa-file-alt" style="font-size:18px;"></i> Releve</a></li>
                <li><a class="nav-link" href="app.php?view=diplome"><i class="fas fa-file-alt" style="font-size:18px;"></i> Diplome</a></li>
            </ul>
        </div>

        <a class="nav-link" data-bs-toggle="collapse" href="#NoteMenu" role="button" aria-expanded="false" aria-controls="NoteMenu">
            <i class="fas fa-folder" style="font-size:20px;"></i> Gerer les Notes
        </a>
        <div class="collapse" id="NoteMenu">
            <ul class="list-unstyled ps-3">
            <li><a href="app.php?view=specialite"><i class="fas fa-credit-card" style="font-size:20px;"></i> Specialite</a></li>
           <li> <a href="app.php?view=departement"><i class="fas fa-file-alt" style="font-size:20px;"></i> Departement</a></li>
       <li> <a href="app.php?view=listesemestre"><i class="fas fa-credit-card" style="font-size:20px;"></i> Semestre</a></li>
       <li> <a href="app.php?view=liste_matiere"><i class="fas fa-file-alt" style="font-size:20px;"></i> Matiere</a></li>
       <li><a href="app.php?view=liste_matierespecialite"><i class="fas fa-file-alt" style="font-size:20px;"></i> Matiere par specialité</a></li>
       <li> <a href="app.php?view=liste_note"><i class="fas fa-file-alt" style="font-size:20px;"></i> Note</a></li>
            </ul>
        </div>


        <p><a href="controller/deconnexionController.php"><i class="fas fa-sign-out-alt" style="font-size:20px;"></i> Deconnexion</a></p>
        
       </div>
   
    <?php } ?>


                 <!-- Gestion de la vue de l etudiant -->
    <?php if ($_SESSION['profil']->role == 'Etudiant') { ?>
    <nav class="navbar navbar-expand-lg navbar-dark" id="navbar">
    <a class="navbar-brand" href="#">
        <img src="image/l1iut.jpg" class="mr-5" style="border-radius: 50px;widht:100;height: 100px; margin-left:100px;">
       <span class="mr-5 text-white">Statut : <strong><?php echo $user?></strong></span>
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
        <a href="controller/deconnexionController.php" class="btn btn-light">Deconnexion</a>
    </div>
</nav>

<button class="btn btn-light toggle-btn" id="toggleBtn" onclick="toggleSidebar()">☰ Menu</button>

<div class="sidebar" id="sidebar">
    <h4>Menu</h4><br>

       

   
        <a href="app.php?view=home"><i class="fas fa-home" style="font-size:20px;"></i> Home</a>
        
        <a class="nav-link" data-bs-toggle="collapse" href="#documentsMenu" role="button" aria-expanded="false" aria-controls="documentsMenu">
            <i class="fas fa-folder" style="font-size:20px;"></i> Documents
        </a>
        <div class="collapse" id="documentsMenu">
            <ul class="list-unstyled ps-3">
                <li><a class="nav-link" href="app.php?view=carte"><i class="fas fa-credit-card" style="font-size:18px;"></i> Carte</a></li>
                <li><a class="nav-link" href="app.php?view=certificat"><i class="fas fa-certificate" style="font-size:18px;"></i> Certificat</a></li>
                <li><a class="nav-link" href="app.php?view=support"><i class="fas fa-file-alt" style="font-size:18px;"></i> Support</a></li>
                <li><a class="nav-link" href="app.php?view=releve"><i class="fas fa-file-alt" style="font-size:18px;"></i> Releve</a></li>
                <li><a class="nav-link" href="app.php?view=diplome"><i class="fas fa-file-alt" style="font-size:18px;"></i> Diplome</a></li>
            </ul>
        </div>

        <p><a href="controller/deconnexionController.php"><i class="fas fa-sign-out-alt" style="font-size:20px;"></i> Deconnexion</a></p>
        
       </div>
    <?php } ?>



<div class="content" id="content">
    <?php



    if ($view == null || $view == 'home') {
        include("vue/home.php");
    } elseif ($view == 'etudiant') {
        include("vue/etudiant/index.php");
    } elseif ($view == 'create_etudiant') {
        include("vue/etudiant/create.php");
    } elseif ($view == 'update_etudiant') {
        include("vue/etudiant/update.php");
    } elseif ($view == 'visuel_etudiant') {
        include("vue/etudiant/visuel.php");
    } elseif ($view == 'user') {
        include("vue/users/index.php");
    } elseif ($view == 'create_user') {
        include("vue/users/create.php");
    } elseif ($view == 'update_user') {
        include("vue/users/update.php");
    } elseif ($view == 'departement') {
        include("vue/departement/index.php");
    } elseif ($view == 'create_departement') {
        include("vue/departement/create.php");
    } elseif ($view == 'update_departement') {
        include("vue/departement/update.php");
    } elseif ($view == 'support') {
        include("vue/support/index.php");
    } elseif ($view == 'create_support') {
        include("vue/support/create.php");
    } elseif ($view == 'update_support') {
        include("vue/support/update.php");
    } elseif ($view == 'specialite') {
        include("vue/specialite/index.php");
    } elseif ($view == 'create_specialite') {
        include("vue/specialite/create.php");
    } elseif ($view == 'update_specialite') {
        include("vue/specialite/update.php");
    } 
    elseif ($view == 'carte') {
        include("vue/carte/index.php");
    }  elseif ($view == 'create_carte') {
        include("vue/carte/create.php");
    }  elseif ($view == 'update_carte') {
        include("vue/carte/update.php");
    } 
    elseif ($view == 'voircarte') {
        include("vue/carte/visuel.php");
    } elseif ($view=='generercarte') {
     include("vue/carte/generercarte.php");
    }elseif ($view == 'listesemestre') {
        include("vue/semestre/index.php");
    }elseif ($view == 'create_semestre') {
        include("vue/semestre/create.php");
    }elseif ($view == 'update_semestre') {
        include("vue/semestre/update.php");

    }elseif ($view == 'update_matiere') {
        include("vue/matiere/update.php");
    }elseif ($view == 'liste_matiere') {
        include("vue/matiere/index.php");
    }elseif ($view == 'create_matiere') {
        include("vue/matiere/create.php");
    }
    elseif ($view == 'liste_matierespecialite') {
        include("vue/matierespecialite/index.php");
    }elseif ($view == 'create_matierespecialite') {
        include("vue/matierespecialite/create.php");
    }elseif ($view == 'update_matierespecialite') {
        include("vue/matierespecialite/update.php");

    }elseif ($view == 'create_note') {
        include("vue/note/create.php");
    }elseif ($view == 'update_note') {
        include("vue/note/update.php");
    }elseif ($view == 'liste_note') {
        include("vue/note/index.php");

    } elseif ($view == 'create_releve') {
    include("vue/releve/create.php");
}elseif ($view == 'update_releve') {
    include("vue/releve/update.php");
}elseif ($view == 'releve') {
    include("vue/releve/index.php");
}elseif ($view == 'visuel') {
    include("vue/releve/visuel.php");
}
elseif ($view == 'diplome') {
    include("vue/diplome/index.php");
}elseif ($view == 'create_diplome') {
    include("vue/diplome/create.php");
}elseif ($view=='update_diplome') {
    include("vue/diplome/update.php");
}elseif ($view=='visuel_diplome') {
    include("vue/diplome/visuel.php");
}
elseif ($view == 'certificat') {
    include("vue/certificatscolarite/index.php");
} elseif ($view == 'create_certificat') {
    include("vue/certificatscolarite/create.php");
} elseif ($view == 'update_certificat') {
    include("vue/certificatscolarite/update.php");
} elseif ($view == 'voir_certificat') {
    include("vue/certificatscolarite/visuel.php");
} elseif ($view == 'generercertificat') {
    include("vue/certificatscolarite/generer_certificat.php");
}
    ?>
</div>

<script src="script/jquery-3.5.1.slim.min.js"></script>
<script src="script/popper.min.js"></script>
<script src="script/bootstrap.min.js"></script>
<script src="script/bootstrap.bundle.min.js"></script>

<script>
    function toggleSidebar() {
        var sidebar = document.getElementById('sidebar');
        var content = document.getElementById('content');
        var navbar = document.getElementById('navbar');
        var toggleBtn = document.getElementById('toggleBtn');

        sidebar.classList.toggle('open');
        content.classList.toggle('shift');
        navbar.classList.toggle('shift');
        toggleBtn.classList.toggle('shift'); // Déplace le bouton toggle
    }
</script>
</body>
</html>