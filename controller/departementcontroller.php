<?php
require_once "../service.php";

$action=$_GET['action'];

if ($action == 'create') {
    $nom_departement = $_POST['nom_departement'];
    $id_specialite = $_POST['id_specialite']; // nouveau champ

    $departement = $departementdb->create($nom_departement, $id_specialite);

    $_SESSION['error'] = array(
        'type' => 'success',
        'message' => 'Département ajouté avec succès.'
    );
    header('Location: ../app.php?view=departement');
}

if ($action == 'update') {
    
    $iddepartement = $_POST['iddepartement'];
    $nom_departement = $_POST['nom_departement'];
    $id_specialite = $_POST['id_specialite']; // nouveau champ

    $departement = $departementdb->update($iddepartement, $nom_departement, $id_specialite);

    $_SESSION['error'] = array(
        'type' => 'success',
        'message' => 'Département modifié avec succès.'
    );
    header('Location: ../app.php?view=departement');
}


if ($action=='delete') {
    $iddepartement=$_GET['key'];

	$departement=$departementdb->delete($iddepartement);

    $_SESSION['error']= array(
        'type' => 'success',
        'message' => 'departement supprimer avec succes.'
     );
     header('Location: ../app.php?view=departement');
}

?>