<?php

$cleSecrete = "MaCléSuperSecrète123456";

// Récupérer les paramètres
$id_certificat = $_GET['key'] ?? null;
$tokenRecu = $_GET['token'] ?? null;
$modeQRCode = isset($tokenRecu);

// Cas 1 : Accès direct sans QR code et sans session → rejet
if (!$modeQRCode && !isset($_SESSION['profil'])) {
    $_SESSION['error'] = array(
        'type' => 'danger',
        'message' => 'Tentative de connexion malveillante.'
    );
    header('Location: index.php');
    exit();
}

// Cas 2 : Accès via QR code → on vérifie le token
if ($modeQRCode) {
    $tokenAttendu = hash_hmac('sha256', $id_certificat, $cleSecrete);
    if (!hash_equals($tokenAttendu, $tokenRecu)) {
        die("Tentative de connexion malveillante détectée.");
    }
}

// Charger les données du certificat
$infoCertificat = $certificat->read($id_certificat);

if (!$infoCertificat) {
    die("Certificat introuvable pour l'ID : $id_certificat");
}

// Générer l'URL sécurisée pour affichage via QR code
$ip_serveur = "https://iut-fv-securisationqrcode.isn-bafoussam.com/";
$token = hash_hmac('sha256', $id_certificat, $cleSecrete);
$type = "certificat";

$urlCertificat = $ip_serveur . "app.php?view=generercertificat&key=" . urlencode($id_certificat) . "&token=" . $token . "&type=" . $type;

$qrCodeImage = "https://api.qrserver.com/v1/create-qr-code/?data=" . urlencode($urlCertificat) . "&size=150x150";

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
  
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>

    <style>
        .container {
            max-width: 850px;
            margin: auto;
            padding: 40px;
            border: 2px solid #000;
            background-color: #fff;
        }
        .boder {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 30px;
        }
        .boder > .text-start,
        .boder > .text-end {
            width: 30%;
            font-size: 14px;
        }
        .boder > .text-center {
            width: 40%;
            text-align: center;
            font-size: 14px;
        }
        .text-center h2 {
            font-weight: bold;
            text-decoration: underline;
        }
        .photo {
            width: 100px;
            height: 120px;
            object-fit: cover;
            border: 2px solid #000;
        }
        .qrcode canvas {
            width: 100px !important;
            height: 100px !important;
        }
        .id-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 30px;
        }
        .id-section .left, .id-section .right {
            width: 25%;
            text-align: center;
        }
        .id-section .center {
            width: 50%;
        }
        .content-section {
            text-align: justify;
            font-size: 16px;
            margin-top: 20px;
        }
        .signature {
            margin-top: 40px;
            text-align: right;
            font-size: 16px;
        }
      @media print {
    body {
        -webkit-print-color-adjust: exact !important; /* pour Chrome/Safari */
        print-color-adjust: exact !important;         /* standard */
        background: white;
        margin: 0;
    }
      body * ,.side-bar , .nav-bar {
                visibility: hidden;
            }
            .printable-area, .printable-area * {
                visibility: visible;
            }

    .no-print {
        display: none !important;
    }
    .container {
    border: 2px solid #000;
    background-color: #ffffff !important;
    color: #000 !important;
    max-height: 270mm; /* Légèrement moins que A4 hauteur pour marge */
    overflow: hidden;
}

    html, body {
    width: 210mm;
    height: 297mm;
}

.printable-area {
    page-break-after: avoid;
    page-break-before: avoid;
    page-break-inside: avoid;
}


    .container {
        border: 2px solid #000;
        background-color: #ffffff !important;
        color: #000 !important;
        top:0px;
    }

    .text-start, .text-end, .text-center, .content-section, .signature {
        color: #000 !important;
    }

    img {
        -webkit-filter: none !important;
        filter: none !important;
    }

    .qrcode img {
        width: 100px !important;
        height: 100px !important;
    }
}

@page {
    size: A4 portrait;
    margin: 20mm;
}

        }
    </style>
</head>
<body>
    
       <button class="btn-print" onclick="window.print()">🖨️ Imprimer le Certificat</button>
    <div class="container printable-area">
        <!-- En-tête avec logo et infos -->
        <div class="boder">
            <div class="text-start">
                <strong>REPUBLIC OF CAMEROON</strong><br>
              <small>Peace - Work - Fatherland</small><br>
                <strong>UNIVERSITY OF DSCHANG</strong><br>
              
            </div>
            <div class="text-center">
                <strong>INSTITUT UNIVERSITAIRE DE TECHNOLOGIE FOTSO VICTOR</strong><br>
                <small><img src="image/leo.jpg" style="width:50px;height:50px;"></small><br>
          
            </div>
            <div class="text-end">
                <strong>RÉPUBLIQUE DU CAMEROUN</strong><br>
               <center> <small>paix - travail - patrie</small><br></center>
                <strong>UNIVERSITÉ DE DSCHANG</strong><br>
              
            </div>
        </div>

        <!-- Titre -->
        <div class="text-center my-4">
            <h2 class="text-uppercase">Certificat de Scolarité</h2>
            <h5>Registration Certificate</h5>
        </div>

        <!-- Photo et QR Code -->
        <div class="id-section">
            <div class="left">
                <img src="<?= 'uploads/' . htmlspecialchars($infoCertificat->image ?? 'default.jpg'); ?>" alt="Photo de l'étudiant" class="photo">
            </div>
            <div class="center"></div>
            <div class="right qrcode">
                     <img src="<?php echo $qrCodeImage; ?>" alt="QR Code" width="100" height="100">
            </div>
        </div>

        <!-- Infos étudiant -->
        <div class="content-section">
            <p>Je soussigné(e), le Directeur de l'<strong>Institut Universitaire de Technologie Fotso Victor</strong>, atteste que :</p>
            <p><strong>Nom :</strong> <?= htmlspecialchars($infoCertificat->nom ?? 'Inconnu'); ?></p>
            <p><strong>Prénom :</strong> <?= htmlspecialchars($infoCertificat->prenom ?? 'Inconnu'); ?></p>
              <p><strong>specialite :</strong> <?= htmlspecialchars($infoCertificat->nom_specialite ?? 'Inconnu'); ?></p>
            <p><strong>Date et lieu de naissance :</strong> <?= htmlspecialchars($infoCertificat->date_naissance ?? 'Inconnu') . ' à ' . htmlspecialchars($infoCertificat->lieu_naissance ?? 'Inconnu'); ?></p>
            <p><strong>Matricule :</strong> <?= htmlspecialchars($infoCertificat->matricule ?? 'Inconnu'); ?></p>
            <p>En foi de quoi le présent certificat de scolarité lui est délivré pour servir et valoir ce que de droit.</p>
        </div>

        <!-- Signature -->
        <div class="signature">
            <p>Fait à Bandjoun, le <strong><?= htmlspecialchars($infoCertificat->date_delivrance ?? 'Inconnu'); ?></strong></p>
            <p><strong>Le Directeur</strong></p>
            <p>Professeur Tchinda René</p>
        </div>


    </div>


</body>
</html>
