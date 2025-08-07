<?php
require_once '../service.php';

$action = $_GET['action'];

if ($action == 'create') {
    $id_matiere = $_POST['id_matiere'];
    $id_specialite = $_POST['id_specialite'];
    $id_semestre = $_POST['id_semestre'];
    $credit = $_POST['credit'];

    $matierespecialite = $matierespecialitedb->create($id_matiere, $id_specialite, $id_semestre, $credit);

    $_SESSION['error'] = [
        'type' => 'success',
        'message' => 'Association ajoutée avec succès.'
    ];
    header('Location: ../app.php?view=liste_matierespecialite');
}

if ($action == 'delete') {
    $id = $_GET['key'];
    $matierespecialite = $matierespecialitedb->delete($id);

    $_SESSION['error'] = [
        'type' => 'success',
        'message' => 'Association supprimée avec succès.'
    ];
    header('Location: ../app.php?view=liste_matierespecialite');
}

if ($action == 'update') {
    $id = $_POST['id_matiere_specialite'];
    $id_matiere = $_POST['id_matiere'];
    $id_specialite = $_POST['id_specialite'];
    $id_semestre = $_POST['id_semestre'];
    $credit = $_POST['credit'];

    $matierespecialite = $matierespecialitedb->update($id, $id_matiere, $id_specialite, $id_semestre, $credit);

    $_SESSION['error'] = [
        'type' => 'success',
        'message' => 'Association mise à jour avec succès.'
    ];
    header('Location: ../app.php?view=liste_matierespecialite');
}
?>
