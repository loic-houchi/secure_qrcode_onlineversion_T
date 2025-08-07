<?php
require_once "../service.php";

$action=$_GET['action'];

if ($action=='create') {
    $username=$_POST['username'];
	$password=$_POST['password'];
    $role=$_POST['role'];
    $date_inscription = date('Y-m-d H:i:s');


    if ($userdb->readConnexion($username, $password)) {
        $_SESSION['error'] = array(
            'type' => 'danger',
            'message' => 'Erreur : Le Username ou le Password est deja utiliser pas un utilisateur'
        );
        header('Location: ../app.php?view=create_user');
        exit();
    }


	$user=$userdb->create($username,$password,$role,$date_inscription);

    $_SESSION['error']= array(
        'type' => 'success',
        'message' => 'Utilisateur ajouté avec succes.'
     );
     header('Location: ../app.php?view=user');
}

if ($action=='delete') {
    $iduser=$_GET['key'];

	$user=$userdb->delete($iduser);

    $_SESSION['error']= array(
        'type' => 'success',
        'message' => 'Utilisateur supprimer avec succes.'
     );
     header('Location: ../app.php?view=user');
}

if ($action=='update'){

   $iduser=$_POST['iduser'];
    $username=$_POST['username'];
	$password=$_POST['password'];
    $role=$_POST['role'];
    $date_inscription = date('Y-m-d H:i:s');

	$user=$userdb->update($iduser,$username,$password,$role,$date_inscription);

    $_SESSION['error']= array(
        'type' => 'success',
        'message' => 'Utilisateur modifier avec succes.'
     );
     header('Location: ../app.php?view=user');



}

?>