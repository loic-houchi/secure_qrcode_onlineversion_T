<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
  .student-card {
    width: 500px;
    margin: 30px auto 10px;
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
  .card-body {
    grid-column: 1 / 3;
    display: flex;
    padding: 15px;
  }
  .profile-photo img {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #004080;
  }
  .student-info {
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
  .qr-code-below {
    display: flex;
    justify-content: center;
    margin: 20px 0;
  }
  
   .qr-code img {
      width: 80px;
      height: 80px;
    }
</style>

<!-- ✅ Carte étudiant -->
<div class="student-card">
  <div class="card-header">
    <img src="image/l1iut.jpg" alt="Logo Université" height="50">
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
    <div class="qr-code">
  <img src="<?php echo $qrCodeImage ?>">
</div>
  </div>
</div>

<!-- ✅ QR Code affiché même en mode QRCode -->
<div class="qr-code-below">
  <img src="<?php echo $qrCodeImage ?>">
</div>
