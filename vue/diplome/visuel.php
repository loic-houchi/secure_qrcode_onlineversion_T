<?php

// La clé secrète partagée
$cleSecrete = "MaCléSuperSecrète123456"; 

// Récupérer les paramètres dans l'URL
$id_diplome = $_GET['key'] ?? null;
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
    $tokenAttendu = hash_hmac('sha256', $id_diplome, $cleSecrete);
    if (!hash_equals($tokenAttendu, $tokenRecu)) {
        die("Tentative de connexion malveillante détectée.");
    }
}

// Charger les données du diplôme
$dataDiplome = $diplome->read($id_diplome);

if (!$dataDiplome) {
    die("Diplôme introuvable pour l'ID : $id_diplome");
}

// Récupérer l'ID de l'étudiant
$idetudiant = $dataDiplome->idetudiant;

// Calculer les moyennes et mentions
$moyAnnee = $notedb->calculMoyenneAnnuelle($idetudiant);
$mention = $notedb->getMention($moyAnnee);

// Créer l'URL de vérification unique pour le diplôme
$ip_serveur = "https://iut-fv-securisationqrcode.isn-bafoussam.com/"; // URL de l'application
$token = hash_hmac('sha256', $id_diplome, $cleSecrete);
$type = "diplome"; // Spécifier qu'il s'agit d'un diplôme
$urlDiplome = $ip_serveur . "app.php?view=visuel_diplome&key=" . urlencode($id_diplome) . "&token=" . $token . "&type=" . $type;

// Générer le QR Code pour l'URL du diplôme
$qrCodeImage = "https://api.qrserver.com/v1/create-qr-code/?data=" . urlencode($urlDiplome) . "&size=150x150";

// Formater la date de génération du diplôme
$dateGeneration = date('d/m/Y', strtotime($dataDiplome->date_generation));

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diplôme de Réussite</title>
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }
        .certificat {
            position: relative;
            border: 5px solid #343a40;
            padding: 20px;
            margin: 50px auto;
            width: 80%;
            max-width: 800px;
            background-color: white;
            text-align: center;
            overflow: hidden;
        }
        .logo {
            max-width: 150px;
            margin-bottom: 20px;
        }
        .en-tete {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .filigrane {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 5rem;
            color: rgba(0, 0, 0, 0.1);
            pointer-events: none;
            white-space: nowrap;
        }
        .qrcode {
            margin: 20px auto;
        }
        .signature {
            margin-top: 40px;
            height: 50px;
            border-top: 1px solid #343a40;
            width: 50%;
            margin-left: auto;
            margin-right: auto;
            text-align: center;
        }
        .btn-print {
            margin-top: 20px;
        }
       

        /* Styles pour l'en-tête avec alignement */
        .border {
            margin-bottom: 30px;
        }

        .border .text-start {
            float: left;
            width: 33%;
            text-align: left;
        }

        .border .text-center {
            float: left;
            width: 33%;
            text-align: center;
        }

        .border .text-end {
            float: right;
            width: 33%;
            text-align: right;
        }

        .border div {
            padding: 5px;
        }

        .clearfix {
            clear: both;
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

    .certificat, .certificat * {
        visibility: visible;
    }

    .certificat {
        position: relative;
        left: 0;
        top: 0;
        width: 100%;
        margin: 0 auto;
        page-break-inside: avoid;
        box-sizing: border-box;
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

    }
    </style>
</head>
<body>
 <button class="btn-print text-start" onclick="window.print()">🖨️ Imprimer le diplôme</button>
<div class="certificat">
    <!-- En-tête avec alignement gauche, centre, et droite -->
    <div class="border">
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
    <div class="clearfix"></div>

    <div class="filigrane">Diplôme</div>
    <h2>Diplôme de Réussite</h2>
    <p>Ceci atteste que</p>
    <h2><?php echo htmlspecialchars($dataDiplome->nom) . ' ' . htmlspecialchars($dataDiplome->prenom); ?></h2>
    <p>a obtenu avec succès le diplôme de</p>
    <h3>Diplôme de <?php echo htmlspecialchars($dataDiplome->nom_specialite); ?></h3>
    <p>avec une moyenne générale de <strong><?php echo htmlspecialchars($moyAnnee); ?></strong></p>
    <p>Mention : <strong><?php echo htmlspecialchars($mention); ?></strong></p>
    <p>Ce diplôme a été délivré le <strong><?php echo $dateGeneration; ?></strong>.</p>

    <div class="qrcode">
        <img src="<?php echo $qrCodeImage; ?>" alt="QR Code" width="100" height="100">
    </div>

 

</body>
</html>
