    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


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
      
                
                      .qr-code-below {
        display: flex;
        justify-content: center;
        margin: 20px 0;
  }
    </style>
</head>
<body>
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
             <p><strong>Specialite :</strong> <?= htmlspecialchars($infoCertificat->nom_specialite ?? 'Inconnu'); ?></p>
            <p><strong>Date et lieu de naissance :</strong> <?= htmlspecialchars($infoCertificat->date_naissance ?? 'Inconnu') . ' à ' . htmlspecialchars($infoCertificat->lieu_naissance ?? 'Inconnu'); ?></p>
            <p><strong>Matricule :</strong> <?= htmlspecialchars($infoCertificat->matricule ?? 'Inconnu'); ?></p>
            <p>En foi de quoi le présent certificat de scolarité lui est délivré pour servir et valoir ce que de droit.</p>
        </div>

        <!-- Signature -->
        <div class="signature">
            <p>Fait à Bandjoun, le <strong><?= htmlspecialchars($infoCertificat->date_delivrance ?? 'Inconnu'); ?></strong></p>
            <p><strong>Le Directeur</strong></p>
            <p>Professeur Tschinda René</p>
        </div>

        
    </div>
    
                <div class="qr-code-below">
                     <img src="<?php echo $qrCodeImage; ?>" alt="QR Code" width="100" height="100">
            </div>
    
    