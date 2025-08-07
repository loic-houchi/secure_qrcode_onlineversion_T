<?php
require_once "../service.php";

$action = $_GET['action'];

if ($action == 'create') {
    $id_note = $_POST['id_note'];
   

    // Vérifie si un relevé existe déjà pour cette note (clé unique sur id_note)
    if ($diplome->diplomeExists($id_note)) {
        $_SESSION['error'] = array(
            'type' => 'danger',
            'message' => 'Erreur : Un diplome pour ce etudiant existe déjà.'
        );
        header('Location: ../app.php?view=diplome');
        exit();
    }
   
  
    $diplome->create($id_note);

    $_SESSION['error'] = array(
        'type' => 'success',
        'message' => 'Diplome généré avec succès.'
    );
    header('Location: ../app.php?view=diplome');
    exit();
}


if ($action == 'update') {
    $id_diplome = $_POST['id_diplome'];
    $id_note = $_POST['id_note'];
    // $moyenne = $notedb->calculMoyenne($id_note);
    // $mention = $_POST['mention'];

    $diplome->update($id_diplome, $id_note);

    $_SESSION['error'] = array(
        'type' => 'success',
        'message' => 'Diplome modifié avec succès.'
    );
    header('Location: ../app.php?view=diplome');
    exit();
}

if ($action == 'delete') {
    $id_diplome = $_GET['key'];

    $diplome->delete($id_diplome);

    $_SESSION['error'] = array(
        'type' => 'success',
        'message' => 'Diplome supprimé avec succès.'
    );
    header('Location: ../app.php?view=diplome');
    exit();
}
