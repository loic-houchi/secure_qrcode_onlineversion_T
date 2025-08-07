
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
        @media print {
            .btn-print {
                display: none;
            }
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
        
          .qr-code-below {
    display: flex;
    justify-content: center;
    margin: 20px 0;
  }
    </style>
</head>
<body>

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
    <h1>Diplôme de Réussite</h1>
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

    <div class="signature">Signature de l'Autorité</div>


</div>

 <div class=" .qr-code-below">
        <img src="<?php echo $qrCodeImage; ?>" alt="QR Code" width="100" height="100">
    </div>

</body>
</html>