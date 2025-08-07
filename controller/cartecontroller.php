<?php
require_once "../service.php";

$action=$_GET['action'];

if ($action=='create') {
    $iddocument=$_POST['iddocument'];
    $date_expiration = date('Y-m-d H:i:s');

    if ($carte->carteExists($iddocument)) {
        $_SESSION['error'] = array(
            'type' => 'danger',
            'message' => 'Erreur : Une Carte pour cet etudiant existe déjà.'
        );
        header('Location: ../app.php?view=carte');
        exit();
    }

    // $carte = new Carte();

	$carte=$carte->create($iddocument,$date_expiration);

    $_SESSION['error']= array(
        'type' => 'success',
        'message' => 'Carte ajouté avec succes.'
     );
     header('Location: ../app.php?view=carte');
}

if ($action=='delete') {
    $idcarte=$_GET['key'];

	$carte=$carte->delete($idcarte);

    $_SESSION['error']= array(
        'type' => 'success',
        'message' => 'Carte supprimer avec succes.'
     );
     header('Location: ../app.php?view=carte');
}

if ($action=='update'){

   $idcarte=$_POST['idcarte'];
    $iddocument=$_POST['iddocument'];
    $date_expiration =  date('Y-m-d H:i:s');;
   

	$carte=$carte->update($idcarte,$iddocument,$date_expiration);

    $_SESSION['error']= array(
        'type' => 'success',
        'message' => 'Carte modifier avec succes.'
     );
     header('Location: ../app.php?view=carte');



}

?>