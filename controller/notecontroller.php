<?php
require_once "../service.php";

$action = $_GET['action'];

if ($action == 'create') {
    $id_etudiant = $_POST['idetudiant'];
    $id_matiere_specialite = $_POST['id_matiere_specialite'];
    $note = $_POST['note'];

    // Vérifie si une note existe déjà pour cet étudiant et cette matière
    if ($notedb->noteExists($id_etudiant, $id_matiere_specialite)) {
        $_SESSION['error'] = array(
            'type' => 'danger',
            'message' => 'Erreur : Une note pour cet étudiant et cette matière existe déjà.'
        );
        header('Location: ../app.php?view=create_note');
        exit();
    }

    // Sinon, on crée la note
    $notedb->create($id_etudiant, $id_matiere_specialite, $note);

    $_SESSION['error'] = array(
        'type' => 'success',
        'message' => 'Note ajoutée avec succès.'
    );
    header('Location: ../app.php?view=liste_note');
}


if ($action == 'update') {
    $id_note = $_POST['id_note'];
    $id_etudiant = $_POST['idetudiant'];
    $id_matiere_specialite = $_POST['id_matiere_specialite'];
    $note = $_POST['note'];

    $notedb->update($id_note, $id_etudiant, $id_matiere_specialite, $note);

    $_SESSION['error'] = array(
        'type' => 'success',
        'message' => 'Note modifiée avec succès.'
    );
    header('Location: ../app.php?view=liste_note');
}

if ($action == 'delete') {
    $id_note = $_GET['key'];
    
    $notedb->delete($id_note);

    $_SESSION['error'] = array(
        'type' => 'success',
        'message' => 'Note supprimée avec succès.'
    );
    header('Location: ../app.php?view=liste_note');
}
