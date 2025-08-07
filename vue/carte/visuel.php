<?php
$idcarte = $_GET['key']; // Récupérer l'ID de l'étudiant depuis l'URL

// Récupérer les informations de l'étudiant
$infoEtudiant = $carte->read($idcarte);

?>

    <!-- Lien vers Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        .profile-photo {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            
            
        }
        
      

    </style>
</head>
<body class="bg-light">

<div class="container certificat mt-5">
    <h1 class="text-center mb-4">Profil de l'Étudiant</h1>

    <div class="card shadow-sm">
        <div class="card-body text-center">
            <!-- Photo de l'étudiant -->
            <img src="<?php echo 'uploads/' . htmlspecialchars($infoEtudiant->image ?? 'default.jpg'); ?>" alt="Photo de l'étudiant" class="profile-photo mb-3">
            
            <!-- Nom et Prénom -->
            <h5 class="card-title"><?php echo htmlspecialchars($infoEtudiant->nom ?? 'Inconnu') . ' ' . htmlspecialchars($infoEtudiant->prenom ?? 'Inconnu'); ?></h5>
            
            <!-- Informations détaillées -->
            <p class="card-text">
                <strong>Matricule:</strong> <?php echo htmlspecialchars($infoEtudiant->matricule ?? 'Inconnu'); ?><br>
                <strong>Spécialité:</strong> <?php echo htmlspecialchars($infoEtudiant->nom_specialite ?? 'Inconnu'); ?><br>
                <strong>Date de Naissance:</strong> <?php echo htmlspecialchars($infoEtudiant->date_naissance ?? 'Inconnu'); ?><br>
                <strong>Sexe:</strong> <?php echo htmlspecialchars($infoEtudiant->sexe ?? 'Inconnu'); ?><br>
                <strong>Lieu de Naissance:</strong> <?php echo htmlspecialchars($infoEtudiant->lieu_naissance ?? 'Inconnu'); ?><br>
                <strong>Département:</strong> <?php echo htmlspecialchars($infoEtudiant->nom_departement ?? 'Inconnu'); ?>
            </p>
            
            <!-- Bouton pour générer la carte -->
            <a href="app.php?view=generercarte&key=<?php echo urlencode($idcarte); ?>" class="btn btn-primary mt-3">
                Générer la Carte d'Étudiant
            </a>
        </div>
    </div>
</div>

<!-- Script Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
