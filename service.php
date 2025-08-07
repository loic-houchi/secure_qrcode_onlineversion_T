<?php

session_start();

// Inclusion des modèles
require_once 'model/carte.php';
require_once 'model/certificat.php';
require_once 'model/diplome.php';
require_once 'model/etudiant.php';
require_once 'model/historique.php';
require_once 'model/matiere.php';
require_once 'model/qrcode.php';
require_once 'model/departement.php';
require_once 'model/specialite.php';
require_once 'model/support.php';
require_once 'model/document.php';
require_once 'model/utilisateur.php';
require_once 'model/semestre.php';
require_once 'model/releve.php';
require_once 'model/note.php';
require_once 'model/matierespecialite.php';
require_once 'package.php';

// Instanciation des objets
$carte = new Carte();
$certificat = new Certificat();
$diplome = new Diplome();
$etudiant = new Etudiant();
$historique = new Historique();
$matieredb = new Matiere();
$matierespecialitedb = new MatiereSpecialite();
$notedb = new Note();
$qrcode = new Qrcode();
$releve = new Releve();
$semestredb = new Semestre();
$specialitedb = new Specialite();
$departementdb = new Departement();
$supportdb = new SupportCours();
$document = new Document();
$userdb = new Utilisateur();
$package = new Package();

?>
