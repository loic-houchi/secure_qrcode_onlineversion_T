<?php

$cleSecrete = "MaCléSuperSecrète123456";

// Récupérer les paramètres
$idcarte = $_GET['key'] ?? null;
$tokenRecu = $_GET['token'] ?? null;
$modeQRCode = isset($tokenRecu); // Vérifier si on vient du QR Code

// Cas 1 : Accès sans token et sans session active -> rejeté
if (!$modeQRCode && !isset($_SESSION['profil'])) {
    $_SESSION['error'] = array(
        'type' => 'danger',
        'message' => 'Tentative de connexion malveillante.'
    );
    header('Location: index.php');
    exit();
}

// Cas 2 : Accès via QR Code -> Validation du token
if ($modeQRCode) {
    $tokenAttendu = hash_hmac('sha256', $idcarte, $cleSecrete);
    if (!hash_equals($tokenAttendu, $tokenRecu)) {
        die("Tentative de connexion malveillante détectée.");
    }
}

// Charger les informations de l'étudiant
$infoEtudiant = $carte->read($idcarte);

if (!$infoEtudiant) {
    die("Étudiant introuvable pour l'ID : $idcarte");
}

// Générer le QR Code uniquement si on n'est pas en mode QR Code

    $ip_serveur = "https://iut-fv-securisationqrcode.isn-bafoussam.com/"; // URL de l'application
    $token = hash_hmac('sha256', $idcarte, $cleSecrete);
    // $urlCarte = $ip_serveur . "app.php?view=generercarte.php&key=" . urlencode($idcarte) . "&token=" . $token;
$type = "carte"; // à adapter dynamiquement
$urlCarte = $ip_serveur . "app.php?view=generercarte.php&key=" . urlencode($idcarte) . "&token=" . $token . "&type=" . $type;


    $qrCodeImage = "https://api.qrserver.com/v1/create-qr-code/?data=" . urlencode($urlCarte) . "&size=150x150";


// Chemin de l'image de l'étudiant
$imagePath = file_exists('uploads/' . $infoEtudiant->image) ? 'uploads/' . $infoEtudiant->image : 'image/default.png';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Carte d'Étudiant</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .student-card {
      width: 500px;
      border: 2px solid #004080;
      border-radius: 10px;
      background: #ffffff;
      display: grid;
      grid-template-columns: 1fr 2fr;
      grid-template-rows: auto 1fr auto;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
      font-family: Arial, sans-serif;
      overflow: hidden;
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
    .qr-code img {
      width: 80px;
      height: 80px;
    }
    
      @media print {
    body {
        margin: 0;
        padding: 0;
        background: white;
    }

    body * {
        visibility: hidden;
    }

    .student-card, .student-card * {
        visibility: visible;
    }

  .student-card {
  width: 500px;
  border: 2px solid #004080;
  border-radius: 10px;
  background: #ffffff;
  display: grid;
  grid-template-columns: 1fr 2fr;
  grid-template-rows: auto 1fr auto;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
  font-family: Arial, sans-serif;
  overflow: hidden;
  -webkit-print-color-adjust: exact !important;
  print-color-adjust: exact !important;
}

.card-header {
  background-color: #004080 !important;
  color: white;
  -webkit-print-color-adjust: exact !important;
  print-color-adjust: exact !important;
}


    .btn-print,
    .navbar,
    .sidebar,
    header,
    footer {
        display: none !important;
    }
}

@page {
    size: A4 portrait;
    margin: 20mm;
}
  </style>
</head>
<body>
    <button class="btn-print" onclick="window.print()">🖨️ Imprimer la carte</button>
    <br><br>
  <div class="student-card" id="studentCard">
    <div class="card-header">
      <img src="image/l1iut.jpg" alt="Logo Université">
      <h1>Université FV</h1>
    </div>
    <div class="card-body">
      <div class="profile-photo">
        <img src="<?php echo $imagePath; ?>" alt="Photo de l'étudiant">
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
      <?php if (!$modeQRCode): ?>
      <div class="qr-code">
        <img src="<?php echo $qrCodeImage; ?>" alt="QR Code">
      </div>
      <?php endif; ?>
    </div>
  </div>


 
</body>
</html>
