<?php
require_once "../service.php";

$action = $_GET['action'];

if ($action == 'create') {
    $iddocument = $_POST['iddocument'];
    $date_delivrance = date('Y-m-d H:i:s'); // Utilisation de la date actuelle

    if ($certificat->certificatExists($iddocument)) {
        $_SESSION['error'] = array(
            'type' => 'danger',
            'message' => 'Erreur : un certificat pour cet etudiant existe déjà.'
        );
        header('Location: ../app.php?view=certificat');
        exit();
    }
    $certificat->create($iddocument, $date_delivrance);

    $_SESSION['error'] = array(
        'type' => 'success',
        'message' => 'Certificat de scolarité ajouté avec succès.'
    );
    header('Location: ../app.php?view=certificat');
}

if ($action == 'delete') {
    $id_certificat = $_GET['key'];

    // Suppression du certificat
    $certificat = new Certificat();
    $certificat->delete($id_certificat);

    $_SESSION['error'] = array(
        'type' => 'success',
        'message' => 'Certificat supprimé avec succès.'
    );
    header('Location: ../app.php?view=certificat');
}

if ($action == 'update') {
    $id_certificat = $_POST['id_certificat'];
    $iddocument = $_POST['iddocument'];
    $date_delivrance = date('Y-m-d H:i:s'); // Utilisation de la date actuelle

    $certificat->update($id_certificat, $iddocument, $date_delivrance);

    $_SESSION['error'] = array(
        'type' => 'success',
        'message' => 'Certificat modifié avec succès.'
    );
    header('Location: ../app.php?view=certificat');
}
?>