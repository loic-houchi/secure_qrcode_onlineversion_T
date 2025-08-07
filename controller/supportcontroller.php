<?php
require_once '../service.php';

$action =$_GET['action'];



    // 🔹 Ajouter un support
    if ($action=='create') {
        $titre = $_POST['titre'];
        $description = $_POST['description'];
        $iduser=$_SESSION['profil']->iduser;
      


        $acces = $_POST['acces'];
        $nomFichier = '';
        $cheminFichier = '';

        // Upload du fichier PDF
        if (isset($_FILES['fichier']) && $_FILES['fichier']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = 'uploads/supports/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $nomFichier = basename($_FILES['fichier']['name']);
            $cheminFichier = $uploadDir . $nomFichier;

            move_uploaded_file($_FILES['fichier']['tmp_name'], $cheminFichier);
        }

       $support=$supportdb->create($titre,$description,$nomFichier,$cheminFichier,$iduser,$acces);
       $_SESSION['error']= array(
        'type' => 'success',
        'message' => 'support ajouté avec succes.'
     );
     header('Location: ../app.php?view=support');
       
    }

    if ($action=='pdf') {
        
    
       
        $id = $_GET['id']; 
        $support = $supportdb->read($id);
        
        if ($support) {
            $chemin_fichier = $support->chemin_fichier;
        
            
            if (file_exists($chemin_fichier)) {
             
                header('Content-Description: File Transfer');
                header('Content-Type: application/pdf');
                header('Content-Disposition: attachment; filename="' . basename($chemin_fichier) . '"');
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                header('Pragma: public');
                header('Content-Length: ' . filesize($chemin_fichier));
        
               
                readfile($chemin_fichier);
                exit;
            } else {
                echo "Le fichier n'existe pas.";
            }
        } else {
            echo "Support non trouvé.";
        }
      
header('Location: ../app.php?view=support');
    }

    
    if ($action== 'update') {
        $id = $_POST['id'];
        $titre = $_POST['titre'];
        $description = $_POST['description'];
        $acces = isset($_POST['acces']);
        $iduser=$_SESSION['profil']->iduser;

        
        $ancien = $supportdb->read($id);
        $nomFichier = $ancien->nom_fichier;
        $cheminFichier = $ancien->chemin_fichier;

      
        if (isset($_FILES['fichier']) && $_FILES['fichier']['error'] === UPLOAD_ERR_OK) {
            // Supprimer l’ancien si présent
            if (file_exists($cheminFichier)) {
                unlink($cheminFichier);
            }

            $uploadDir = 'uploads/supports/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $nomFichier = basename($_FILES['fichier']['name']);
            $cheminFichier = $uploadDir . uniqid() . '_' . $nomFichier;

            move_uploaded_file($_FILES['fichier']['tmp_name'], $cheminFichier);
        }

        $support=$supportdb->update($id, $titre, $description, $nomFichier, $cheminFichier,$iduser, $acces);

        $_SESSION['error']= array(
            'type' => 'success',
            'message' => 'support modifier avec succes.'
         );
         header('Location: ../app.php?view=support');
       
    }

   
    if ($action== 'delete') {
        $id = $_GET['key'];

        $data = $supportdb->read($id);
        if (isset($data->chemin_fichier) && file_exists($data->chemin_fichier)) {
            unlink($data->chemin_fichier); // Supprimer le fichier
        }

        $support=$supportdb->delete($id);
        $_SESSION['error']= array(
            'type' => 'success',
            'message' => 'support modifier avec succes.'
         );
         header('Location: ../app.php?view=support');
    }





// // 🔹 Lire tous les supports
// $supports = $support->readAll();

// // 🔹 Lire un support (facultatif pour édition)
// if (isset($_GET['id'])) {
//     $support_courant = $support->read($_GET['id']);
// }