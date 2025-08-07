<?php 
require_once '../service.php';
$action=$_GET['action'];


if ($action=='connexion') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Vérifiez d'abord si l'utilisateur existe
    $user = $userdb->readConnexion($username, $password);
    
    if ($user==true) {
        // Si l'utilisateur est authentifié
        $_SESSION['profil'] = $user;
        $_SESSION['error'] = array(
            'type' => 'info',
            'message' => 'Bienvenue ' . $user->username
        );
    
        // Vérifiez le rôle de l'utilisateur
        if ($user->role == "Admin" || $user->role == "Personnel") {
            header('Location: ../app.php'); // Redirection pour les professeurs
            exit();
        }else {
            header('Location: ../index.php');
        }
    }
    
    // // Si l'utilisateur n'est pas authentifié, vérifiez dans la table des étudiants
    $etud = $etudiant->readConnexion($username,$password); 
    
    if ($etud==true) {
        // Si c'est un étudiant
        $_SESSION['profil'] = $etud;
        $_SESSION['error'] = array(
            'type' => 'info',
            'message' => 'Bienvenue ' . $etud->nom
        );
        if ($user->role == "Etudiant") {
            header('Location: ../app.php'); // Redirection pour les professeurs
            exit();
        }else {
            header('Location: ../index.php');
        }
    }
    
    // Si aucune connexion n'a réussi
    $_SESSION['error'] = array(
        'type' => 'warning',
        'message' => 'Échec de connexion'
    );
    header('Location: ../index.php');
    exit();
    
}




if ($action == 'inscrire') {
    // Étape 1 : Créer l'utilisateur
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = 'Etudiant'; 
    $date_inscription = date('Y-m-d');

    $userdb->create($username,$password,$role,$date_inscription);
    $iduser = $userdb->lastInsertId(); 

    
   


    // Étape 2 : Récupération des données de l'étudiant
    $iddepartement = $_POST['iddepartement'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $specialite = $_POST['id_specialite'];
    $date_naissance = $_POST['date_naissance'];
    $sexe = $_POST['sexe'];
    $lieu_naissance = $_POST['lieu_naissance'];
    $matricule =$etudiant->generateMatricule();

    // Gestion de l'image
    if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $imageTmpPath = $_FILES['image']['tmp_name'];
        $imageName = $_FILES['image']['name'];
        $imagePath = '../uploads/' . basename($imageName);

        if (move_uploaded_file($imageTmpPath, $imagePath)) {
            // Étape 3 : Ajouter l'étudiant avec l'iduser
            $etudiant->create($iduser, $iddepartement, $matricule, $nom, $prenom, $specialite, $date_naissance, $sexe, $lieu_naissance, $imagePath);
            
            $_SESSION['error'] = array(
                'type' => 'success',
                'message' => 'Étudiant inscrit avec succès.'
            );
        } else {
            $_SESSION['error'] = array(
                'type' => 'error',
                'message' => 'Erreur lors du téléchargement de l\'image.'
            );
        }
    } else {
        $_SESSION['error'] = array(
            'type' => 'error',
            'message' => 'Veuillez sélectionner une image.'
        );
    }

    if ($user->role == "Etudiant") {
        header('Location: ../app.php'); // Redirection pour les professeurs
        exit();
    }else {
        header('Location: ../index.php');
    }
    exit();
}
?>