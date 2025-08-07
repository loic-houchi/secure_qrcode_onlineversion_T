<?php
$cleSecrete = "MaCléSuperSecrète123456";

// Récupérer les paramètres
$id_releve = $_GET['key'];
$tokenRecu = $_GET['token'];
$modeQRCode = isset($tokenRecu);

// Bloquer l'accès si ni session ni token
if (!$modeQRCode && !isset($_SESSION['profil'])) {
    $_SESSION['error'] = array(
        'type' => 'danger',
        'message' => 'Tentative de connexion malveillante.'
    );
    header('Location: index.php');
    exit();
}

// Vérifier le token si en mode QR Code
if ($modeQRCode) {
    $tokenAttendu = hash_hmac('sha256', $id_releve, $cleSecrete);
    if (!hash_equals($tokenAttendu, $tokenRecu)) {
        die("Tentative de connexion malveillante détectée.");
    }
}

// Récupération des données du relevé
$releve = $releve->read($id_releve);

if (!$releve) {
    die("Relevé introuvable pour l'ID : $id_releve");
}
$idetudiant = $releve->idetudiant;

// Récupérer les données nécessaires
$notesS1 = $notedb->getNotesBySemestre($idetudiant, 1);
$notesS2 = $notedb->getNotesBySemestre($idetudiant, 2);
$moyS1 = $notedb->calculMoyenneSemestre($idetudiant, 1);
$moyS2 = $notedb->calculMoyenneSemestre($idetudiant, 2);
$moyAnnee = $notedb->calculMoyenneAnnuelle($idetudiant);
$mention = $notedb->getMention($moyAnnee);





// Générer l’URL sécurisée pour le QR code
$ip_serveur = "https://iut-fv-securisationqrcode.isn-bafoussam.com/";
$token = hash_hmac('sha256', $id_releve, $cleSecrete);
$type = "releve";
$urlReleve = $ip_serveur . "app.php?view=visuel&key=" . urlencode($id_releve) . "&token=$token&type=$type";
$qrUrl = "https://api.qrserver.com/v1/create-qr-code/?data=" . urlencode($urlReleve) . "&size=100x100";
?>



    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .filigrane {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }
        .filigrane-text {
            font-size: 80px;
            font-weight: bold;
            color: rgba(0, 0, 0, 0.05);
            transform: rotate(-45deg);
            white-space: nowrap;
            user-select: none;
            pointer-events: none;
        }
        .header-section {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .header-section .text-left,
        .header-section .text-right {
            flex: 1;
            text-align: center;
        }
        .header-section .logo {
            flex: 0;
            text-align: center;
        }
        .header-section img {
            max-width: 100px;
            height: auto;
        }
        .table th,
        .table td {
            vertical-align: middle;
            text-align: center;
        }
        .footer-section {
            margin-top: 20px;
        }
        .signature-section {
            text-align: center;
        }
        .signature-section img {
            width: 100px;
            height: auto;
            display: block;
            margin: 0 auto 10px auto;
        }
        .stamp {
            width: 120px;
            height: auto;
            display: block;
            margin: 10px auto 0 auto;
            opacity: 0.8;
        }
        .qr-code img {
            width: 80px;
            height: 80px;
        }

        .releve-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
            border: 2px solid #000;
            border-radius: 10px;
        }
        @media print {
    body * {
        visibility: hidden;
    }

    .releve-container, .releve-container * {
        visibility: visible;
    }

    .header-section h6,
    .text-left h6,
    .text-right h6 {
        font-size: 10px;
        margin: 0;
    }

    .table th,
    .table td {
        padding: 4px;
        font-size: 11px;
    }

    .signature-section img,
    .stamp,
    .qr-code img {
        max-height: 80px;
        width: auto;
    }

    .filigrane-text {
        font-size: 60px;
    }

    button, .btn {
        display: none !important;
    }

    @page {
        size: A4 portrait;
        margin: 5mm;  /* Réduire les marges pour ajuster tout le contenu sur une seule page */
    }

    .releve-container {
        width: 100%;
        page-break-before: auto !important;
        page-break-after: auto !important;
        margin-top: 0;  /* S'assurer que l'élément commence tout en haut de la page */
        padding: 0;  /* Eviter les marges internes qui ajoutent de l'espace inutile */
    }

    .footer-section {
        margin-top: 0;
    }

    /* Optimiser l'espace */
    .container {
        padding-top: 0;
        padding-bottom: 0;
    }

    /* S'assurer qu'il n'y a pas d'espace supplémentaire en haut */
    html, body {
        margin: 0;
        padding: 0;
    }

    /* Réduire un peu la taille de la police pour tenir dans une seule page */
    .table th, .table td, .header-section h6, .signature-section img {
        font-size: 9px !important;  /* Ajuster la taille des textes si nécessaire */
    }

    /* Enlever les marges de l'en-tête */
    .header-section {
        margin-bottom: 0;
    }

    .text-center h5 {
        font-size: 14px;  /* Réduire la taille du titre si nécessaire */
    }
    
      img {
        max-width: none !important;
        max-height: none !important;
        width: auto !important;
        height: auto !important;
        display: inline-block !important;
        vertical-align: middle !important;
    }

    .header-section img,
    .signature-section img,
    .stamp,
    .qr-code img {
        display: inline-block !important;
        margin: 0 auto !important;
        position: relative !important;
        left: 0 !important;
        right: 0 !important;
        transform: none !important;
    }

    .signature-section {
        text-align: center !important;
    }

    .qr-code {
        text-align: center !important;
        margin-top: 10px !important;
    }

    .header-section .logo img {
        display: block !important;
        margin: 0 auto !important;
        max-width: 100px !important;
    }
}


    </style>
</head>
<body>
       <button class="btn-print" onclick="window.print()">🖨️ Imprimer le Releve</button><br>
<div class="container mt-5" id="container">
   

    <div class="filigrane">
        <div class="filigrane-text">ORIGINAL</div>
    </div>

    <div class="releve-container">
        <div class="header-section">
            <div class="text-left">
                <h6>Republic of Cameroon</h6>
                <h6>Peace - Work - Fatherland</h6>
                <h6>University of Dschang</h6>
                <h6>Fotso Victor Institute of Technology</h6>
            </div>
            <div class="logo">
                <img src="image/leo.jpg" alt="Logo Université">
            </div>
            <div class="text-right">
                <h6>République du Cameroun</h6>
                <h6>Paix - Travail - Patrie</h6>
                <h6>Université de Dschang</h6>
                <h6>Institut Universitaire de Technologie Fotso Victor</h6>
            </div>
        </div>

        <div class="text-center mb-4">
            <h5>RELEVÉ ANNUEL / YEAR MARKS TRANSCRIPT</h5>
        </div>

        <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
                <p><strong>Nom et Prénoms / Name:</strong> <?php echo $releve->nom . " " . $releve->prenom; ?></p>
                <p><strong>Département:</strong> <?php echo $releve->nom_departement; ?></p>
                <p><strong>Spécialité:</strong> <?php echo $releve->nom_specialite; ?></p>
                <p><strong>Matricule / Registration Number:</strong> <?php echo $releve->matricule; ?></p>
            </div>
            <div class="qr-code ms-3 text-center">
                <p><strong>QR Code</strong></p>
                <img src="<?php echo $qrUrl; ?>" alt="QR Code">
            </div>
        </div>

        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Code UE</th>
                    <th>Intitulé UE/Course</th>
                    <th>Crédits</th>
                    <th>Note</th>
                    <th>Résultat</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($notesS1 as $note): ?>
                    <tr>
                        <td><?php echo $note->code; ?></td>
                        <td><?php echo $note->nom_matiere; ?></td>
                        <td><?php echo $note->credit; ?></td>
                        <td><?php echo $note->note; ?></td>
                        <td><?php echo ($note->note >= 10) ? 'Validé' : 'Non Validé'; ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="4"><strong>TOTAL/MOYENNE SEMESTRE 1</strong></td>
                    <td><strong><?php echo $moyS1; ?></strong></td>
                </tr>
                <?php foreach ($notesS2 as $note): ?>
                    <tr>
                        <td><?php echo $note->code; ?></td>
                        <td><?php echo $note->nom_matiere; ?></td>
                        <td><?php echo $note->credit; ?></td>
                        <td><?php echo $note->note ?></td>
                        <td><?php echo ($note->note >= 10) ? 'Validé' : 'Non Validé'; ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="4"><strong>TOTAL/MOYENNE SEMESTRE 2</strong></td>
                    <td><strong><?php echo $moyS2; ?></strong></td>
                </tr>
                <tr>
                    <td colspan="4"><strong>TOTAL/MOYENNE ANNUELLE</strong></td>
                    <td><strong><?php echo $moyAnnee; ?> (<?php echo $mention; ?>)</strong></td>
                </tr>
            </tbody>
        </table>

        <div class="footer-section">
            <div class="row">
                <div class="col-md-6 signature-section">
                    <p><strong>Chef de Département / Head of Department</strong></p>
                    <img src="https://via.placeholder.com/100" alt="Signature">
                    <img class="stamp" src="https://via.placeholder.com/120" alt="Cachet">
                </div>
                <div class="col-md-6 signature-section">
                    <p><strong>Le Directeur / The Director</strong></p>
                    <img src="https://via.placeholder.com/100" alt="Signature">
                    <img class="stamp" src="https://via.placeholder.com/120" alt="Cachet">
                </div>
            </div>
            <div class="text-end mt-3">
                <p><strong>Date: </strong><?php echo $releve->date_generation ?> </p>
            </div>
        </div>
    </div>
   
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
