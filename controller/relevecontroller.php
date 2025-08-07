<?php
require_once "../service.php";

$action = $_GET['action'];

if ($action == 'create') {
    $id_note = $_POST['id_note'];
    // $moyenne = $_POST['moyenne'];
    // $mention = $_POST['mention'];

    // Vérifie si un relevé existe déjà pour cette note (clé unique sur id_note)
    if ($releve->releveExists($id_note)) {
        $_SESSION['error'] = array(
            'type' => 'danger',
            'message' => 'Erreur : Un relevé pour ce etudiant existe déjà.'
        );
        header('Location: ../app.php?view=releve');
        exit();
    }
  
    // Crée le relevé
    $releve->create($id_note);

    $_SESSION['error'] = array(
        'type' => 'success',
        'message' => 'Relevé généré avec succès.'
    );
    header('Location: ../app.php?view=releve');
    exit();
}


if ($action == 'update') {
    $id_releve = $_POST['id_releve'];
    $id_note = $_POST['id_note'];
    // $moyenne = $notedb->calculMoyenne($id_note);
    // $mention = $_POST['mention'];

    $releve->update($id_releve, $id_note, $moyenne, $mention);

    $_SESSION['error'] = array(
        'type' => 'success',
        'message' => 'Relevé modifié avec succès.'
    );
    header('Location: ../app.php?view=releve');
    exit();
}

if ($action == 'delete') {
    $id_releve = $_GET['key'];

    $releve->delete($id_releve);

    $_SESSION['error'] = array(
        'type' => 'success',
        'message' => 'Relevé supprimé avec succès.'
    );
    header('Location: ../app.php?view=releve');
    exit();
}
