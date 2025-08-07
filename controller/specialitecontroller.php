<?php
require_once "../service.php";

$action=$_GET['action'];

if ($action=='create') {
    $nom_specialite=$_POST['nom_specialite'];


	$specialite=$specialitedb->create($nom_specialite);

    $_SESSION['error']= array(
        'type' => 'success',
        'message' => 'Specialite ajouté avec succes.'
     );
     header('Location: ../app.php?view=specialite');
}

if ($action=='delete') {
    $id_specialite=$_GET['key'];

	$specialite=$specialitedb->delete($id_specialite);

    $_SESSION['error']= array(
        'type' => 'success',
        'message' => 'Specialite supprimer avec succes.'
     );
     header('Location: ../app.php?view=specialite');
}

if ($action=='update'){

   $id_specialite=$_POST['id_specialite'];
    $nom_specialite=$_POST['nom_specialite'];


	$specialite=$specialitedb->update($id_specialite,$nom_specialite);

    $_SESSION['error']= array(
        'type' => 'success',
        'message' => 'Specialite modifier avec succes.'
     );
     header('Location: ../app.php?view=specialite');


 
}

?>