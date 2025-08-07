<?php
require_once "../service.php";

$action = $_GET['action'];

if ($action == 'create') {
    $nom_semestre = $_POST['nom_semestre'];
    $id_specialite = $_POST['id_specialite'];

    $semestre = $semestredb->create($nom_semestre, $id_specialite);

    $_SESSION['error'] = array(
        'type' => 'success',
        'message' => 'Semestre ajouté avec succès.'
    );
    header('Location: ../app.php?view=listesemestre');
}

if ($action == 'delete') {
    $id_semestre = $_GET['key'];

    $semestre = $semestredb->delete($id_semestre);

    $_SESSION['error'] = array(
        'type' => 'success',
        'message' => 'Semestre supprimé avec succès.'
    );
    header('Location: ../app.php?view=listesemestre');
}

if ($action == 'update') {
    $id_semestre = $_POST['id_semestre'];
    $nom_semestre = $_POST['nom_semestre'];
    $id_specialite = $_POST['id_specialite'];

    $semestre = $semestredb->update($id_semestre, $nom_semestre, $id_specialite);

    $_SESSION['error'] = array(
        'type' => 'success',
        'message' => 'Semestre modifié avec succès.'
    );
    header('Location: ../app.php?view=listesemestre');
}
?>
