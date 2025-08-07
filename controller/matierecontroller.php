<?php
require_once '../service.php';

$action = $_GET['action'];

if ($action == 'create') {
    $nom_matiere = $_POST['nom_matiere'];
    $code = $_POST['code'];

    $matieredb->create($nom_matiere, $code);

    $_SESSION['error'] = [
        'type' => 'success',
        'message' => 'Matière ajoutée avec succès.'
    ];
    header('Location: ../app.php?view=liste_matiere');
}

if ($action == 'delete') {
    $id = $_GET['key'];
    $matieredb->delete($id);

    $_SESSION['error'] = [
        'type' => 'success',
        'message' => 'Matière supprimée.'
    ];
    header('Location: ../app.php?view=liste_matiere');
}

if ($action == 'update') {
    $id = $_POST['id_matiere'];
    $nom = $_POST['nom_matiere'];
    $code = $_POST['code'];

    $matieredb->update($id, $nom, $code);

    $_SESSION['error'] = [
        'type' => 'success',
        'message' => 'Matière modifiée.'
    ];
    header('Location: ../app.php?view=liste_matiere');
}
?>
