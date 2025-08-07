<?php

require_once '../service.php';

$idcarte = $_GET['key']; 


$infoEtudiant = $carte->read($idcarte);



?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Carte d'Étudiant</title>

  <style>
    .student-card {
      width: 500px;
      height: auto;
      border: 2px solid #004080;
      border-radius: 10px;
      background: #ffffff;
      display: grid;
      grid-template-columns: 1fr 2fr;
      grid-template-rows: auto 1fr auto;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
      overflow: hidden;
      font-family: Arial, sans-serif;
    }
    .card-header {
      grid-column: 1 / 3;
      display: flex;
      align-items: center;
      justify-content: space-between;
      background-color: #004080;
      color: #ffffff;
      padding: 10px 20px;
    }
    .card-header img {
      height: 50px;
    }
    .card-body {
      grid-column: 1 / 3;
      display: flex;
      padding: 15px;
    }
    .profile-photo {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .profile-photo img {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #004080;
    }
    .student-info {
      flex: 2;
      padding-left: 15px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .student-info p {
      margin: 5px 0;
      font-size: 14px;
      color: #333;
    }
    .signature-section {
      grid-column: 1 / 3;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px 20px;
      background-color: #f1f1f1;
    }

  </style>
</head>
<body>
  <div class="student-card" id="studentCard">
    <div class="card-header">
      <img src="image/l1iut.jpg" alt="Logo Université">
      <h1>Université FV</h1>
    </div>
    <div class="card-body">
      <div class="profile-photo">
        <img src="<?php echo 'uploads/' . $infoEtudiant->image ?>" alt="Photo de l'étudiant">
      </div>
      <div class="student-info">
        <p><strong>Matricule :</strong> <?php echo $infoEtudiant->matricule ?></p>
        <p><strong>Nom et Prénom :</strong> <?php echo $infoEtudiant->nom . " " . $infoEtudiant->prenom ?></p>
        <p><strong>Date de Naissance :</strong> <?php echo $infoEtudiant->date_naissance ?></p>
        <p><strong>Sexe :</strong> <?php echo $infoEtudiant->sexe ?></p>
        <p><strong>Filière :</strong> <?php echo $infoEtudiant->nom_specialite ?></p>
      </div>
    </div>
    <div class="signature-section">
      <div class="signature">
        <p>Prof. Roger</p>
        <p><strong>Recteur</strong></p>
      </div>
     
    </div>
  </div>




</body>
</html>