<?php 
require_once '../service.php';

$action = $_GET['action'];


if ($action == 'create') {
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

    // Redirection après traitement
    header('Location: ../app.php?view=etudiant');
    exit();
}
if ($action == 'update') {
    $id_etudiant = $_POST['idetudiant']; // Récupérer l'ID de l'étudiant
    $iddepartement = $_POST['iddepartement'];
    $matricule = $_POST['matricule'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $specialite = $_POST['id_specialite'];
    $date_naissance = $_POST['date_naissance'];
    $sexe = $_POST['sexe'];
    $lieu_naissance = $_POST['lieu_naissance'];

    // Gérer l'image si elle est téléchargée
    if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $imageTmpPath = $_FILES['image']['tmp_name'];
        $imageName = $_FILES['image']['name'];
        $imagePath = '../uploads/' . basename($imageName);

        if (move_uploaded_file($imageTmpPath, $imagePath)) {
            // Mise à jour avec la nouvelle image
            $etudiant=$etudiant->update($iduser, $iddepartement, $matricule, $nom, $prenom, $specialite, $date_naissance, $sexe, $lieu_naissance, $imagePath, $id_etudiant);
            $_SESSION['error'] = array(
                'type' => 'success',
                'message' => 'Étudiant modifié avec succès.'
            );
        } else {
            $_SESSION['error'] = array(
                'type' => 'error',
                'message' => 'Erreur lors du téléchargement de l\'image.'
            );
        }
    } else {
        // Si aucune nouvelle image n'est uploadée, utiliser l'ancienne image
        $currentImagePath = $etudiant->getImagePath($id_etudiant); // Récupérer le chemin de l'image actuelle
        if ($currentImagePath) {
            $etudiant=$etudiant->update($iduser, $iddepartement, $matricule, $nom, $prenom, $specialite, $date_naissance, $sexe, $lieu_naissance, $imagePath, $id_etudiant);
            $_SESSION['error'] = array(
                'type' => 'success',
                'message' => 'Étudiant modifié avec succès sans changement d\'image.'
            );
        } else {
            $_SESSION['error'] = array(
                'type' => 'error',
                'message' => 'Erreur : image actuelle introuvable.'
            );
        }
    }
    header('Location: ../app.php?view=etudiant');
    exit();
}
if ($action == 'delete') {
    $idetudiant = $_GET['key'];
    $etudiant->delete($idetudiant);
    $_SESSION['error'] = array(
        'type' => 'success',
        'message' => 'Étudiant supprimé avec succès.'
    );
    header('Location: ../app.php?view=etudiant');
    exit();
}
