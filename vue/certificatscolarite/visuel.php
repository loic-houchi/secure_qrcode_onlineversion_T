<?php
$id_certificat = $_GET['key']; // Récupérer l'ID du certificat depuis l'URL

// Récupérer les informations du certificat
$infoCertificat = $certificat->read($id_certificat);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
   
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  

    <style>
        .container {
            max-width: 800px; /* Limiter la largeur pour l'impression */
            margin: auto; /* Centrer le contenu */
            padding: 20px;
            border: 1px solid #000; /* Bordure autour du certificat */
            border-radius: 10px; /* Arrondir les coins */
            background-color: #fff; /* Fond blanc pour le certificat */
        }
        .f {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        @media print {
            body * {
                visibility: hidden;
            }
            .printable-area, .printable-area * {
                visibility: visible;
            }
            .printable-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            .no-print {
                display: none !important;
            }
        }
        body {
            padding: 20px;
            font-family: Arial, sans-serif; /* Choisir une police de base */
        }
        .photo {
            width: 100px; /* Réduite pour s'adapter à la page */
            height: 130px; /* Réduite pour s'adapter à la page */
            border: 1px solid #000;
            margin: 0 auto; /* Centrer l'image */
        }
        .qrcode {
            width: 100px; /* Taille réduite pour le QR Code */
            height: 100px; /* Taille réduite pour le QR Code */
            margin: 10px auto;
            text-align: center;
        }
        .content-section {
            text-align: justify; /* Justifier le texte */
            margin-top: 20px; /* Espacement supplémentaire */
        }
    </style>
</head>
<body>
    <div class="container printable-area">

        <!-- Header -->
        <div class="row mb-4">
            <div class="f d-flex justify-content-between">
                <div class="text-start">
                    <strong>RÉPUBLIQUE DU CAMEROUN</strong><br>
                    <small>REPUBLIC OF CAMEROON</small><br>
                    <small>Peace - Work - Fatherland</small><br>
                    <strong>UNIVERSITÉ DE DSCHANG</strong><br>
                    <small>UNIVERSITY OF DSCHANG</small>
                </div>
                <div class="text-end">
                    <strong>INSTITUT UNIVERSITAIRE DE TECHNOLOGIE FOTSO VICTOR</strong><br>
                    <small>FOTSO VICTOR INSTITUTE OF TECHNOLOGY</small><br>
                    <small>La Direction</small><br>
                    <small>The Head Office</small>
                </div>
            </div>
        </div>

        <!-- Title -->
        <div class="text-center my-4">
            <h2 class="text-uppercase">Certificat de Scolarité</h2>
            <h5>Registration Certificate</h5>
        </div>

        <!-- Photo et QR Code -->
        <div class="row mt-2 text-center">
            <div class="col-md-2">
                <div class="qrcode">
                    <canvas id="qrcode"></canvas>
                </div>
                <small>Zone QR Code</small>
            </div>
            <div class="col-md-8"></div> <!-- Colonne vide pour espacer -->
            <div class="col-md-2">
                <div class="photo border" style="background-image: url('<?php echo 'uploads/' . htmlspecialchars($infoCertificat->image ?? 'default.jpg'); ?>');">
                    Photo
                </div>
                <small>Photo de l'étudiant</small>
            </div>
        </div>

        <!-- Infos étudiant -->
        <div class="content-section">
            <p>Je soussigné(e), le Directeur de l'<strong>Institut Universitaire de Technologie Fotso Victor</strong>, atteste que :</p>
            <p><strong>Nom :</strong> <?= htmlspecialchars($infoCertificat->nom ?? 'Inconnu'); ?></p>
            <p><strong>Prénom :</strong> <?= htmlspecialchars($infoCertificat->prenom ?? 'Inconnu'); ?></p>
            <p><strong>Date et lieu de naissance :</strong> <?= htmlspecialchars($infoCertificat->date_naissance ?? 'Inconnu') . ' à ' . htmlspecialchars($infoCertificat->lieu_naissance ?? 'Inconnu'); ?></p>
            <p><strong>Matricule :</strong> <?= htmlspecialchars($infoCertificat->matricule ?? 'Inconnu'); ?></p>
            <p>En foi de quoi le présent certificat de scolarité lui est délivré pour servir et valoir ce que de droit.</p>
        </div>

        <!-- Footer -->
        <div class="f d-flex justify-content-between mb-4">
            <div class="text-start"></div>
            <div class="text-end">
                <p>Fait à Bandjoun, le <strong><?= htmlspecialchars($infoCertificat->date_emission ?? 'Inconnu'); ?></strong></p>
                <p><strong>Le Directeur</strong></p>
                <p>Professeur Tschinda René</p>
            </div>
        </div>

        <!-- Boutons -->
        <div class="text-center mt-4 no-print">
            <a href="app.php?view=generercertificat&key=<?php echo urlencode($id_certificat); ?>" class="btn btn-primary mt-3">
                Générer le certificat de scolarité
            </a>
        </div>

    </div>

   
</body>
</html>