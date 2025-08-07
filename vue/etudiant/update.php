    <?php

$specialites = $specialitedb->readAll();
$departements = $departementdb->readAll();
$idetudiant=$_GET['key'];
$etudiant=$etudiant->read($idetudiant);


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Étudiant</title>
    <style>
        .img-preview {
            width:100px;
            height: auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="mb-4 text-center">Enregistrement d'un Étudiant</h2>
        <a href="app.php?view=etudiant" class="btn btn-primary mb-3"> Liste des Étudiants</a>

        <form action="controller/etudiantcontroller.php?action=update" method="POST" enctype="multipart/form-data">
            <div class="row mb-3">
            <div class="col-md-6">
                    <label for="matricule" class="form-label" style="display:none">ID</label>
                    <input type="text" class="form-control" id="idetudiant" style="display:none" name="idetudiant" value="<?= $etudiant->idetudiant ?>" readonly required>
                </div>
                <div class="col-md-6">
                    <label for="matricule" class="form-label">Matricule</label>
                    <input type="text" class="form-control" id="matricule" name="matricule" value="<?= $etudiant->matricule ?>" readonly required>
                </div>
                <div class="col-md-6">
                    <label for="iddepartement" class="form-label">Département</label>
                    <select name="iddepartement" >

                            <?php
                                if($departements !=null && sizeof($departements)>0):
                                    foreach ($departements as $c):	
                            ?>

                            <option value="<?=$c->iddepartement?>"

                            <?php  if ($etudiant->iddepartement==$c->iddepartement):?> 
                                        selected 
                                    <?php endif; ?>>

                                
                            (  <?=$c->nom_departement?> )


                            </option>

                            <?php
                                endforeach;
                                endif;	
                            ?>

                            </select>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="id_specialite" class="form-label">Spécialité</label>
                    <select name="id_specialite" >

                            <?php
                                if($specialites !=null && sizeof($specialites)>0):
                                    foreach ($specialites as $c):	
                            ?>

                            <option value="<?=$c->id_specialite?>"

                            <?php  if ($etudiant->id_specialite==$c->id_specialite):?> 
                                        selected 
                                    <?php endif; ?>>

                                
                            (  <?=$c->nom_specialite?> )


                            </option>

                            <?php
                                endforeach;
                                endif;	
                            ?>

                            </select>
                </div>
                <div class="col-md-6">
                    <label for="nom" class="form-label">Nom</label>
                    <input type="text" class="form-control" id="nom" name="nom" value="<?= $etudiant->nom ?>" placeholder="Entrez le nom" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="prenom" class="form-label">Prénom</label>
                    <input type="text" class="form-control" id="prenom" name="prenom" value="<?= $etudiant->prenom ?>" placeholder="Entrez le prénom" required>
                </div>
                <div class="col-md-6">
                    <label for="date_naissance" class="form-label">Date de Naissance</label>
                    <input type="date" class="form-control" name="date_naissance" id="date_naissance"value="<?= $etudiant->date_naissance ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" name="username" id="username"value="<?= $etudiant->username ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="password" class="form-label">Password</label>
                    <input type="text" class="form-control" name="password" id="password"value="<?= $etudiant->password ?>" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Sexe</label>
                    <div>
                    <div class="form-check">
            <input class="form-check-input" type="radio" name="sexe" id="masculin" value="Masculin" <?php if($etudiant->sexe=='Masculin'):?>checked <?php endif;?> required>
            <label class="form-check-label" for="masculin">Masculin</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="sexe" id="feminin" value="Feminin" <?php if($etudiant->sexe=='Feminin'):?>checked <?php endif;?> required>
            <label class="form-check-label" for="feminin">Féminin</label>
        </div>

                    </div>
                </div>
                <div class="col-md-6">
                    <label for="lieu_naissance" class="form-label">Lieu de Naissance</label>
                    <input type="text" class="form-control" id="lieu_naissance" name="lieu_naissance" value="<?= $etudiant->lieu_naissance ?>" placeholder="Entrez le lieu de naissance" required>
                </div>
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Photo</label>
                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                <div class="image-preview mt-3" id="imagePreview">
                    <?php if (!empty($etudiant->image)): ?>
                        <img src="uploads/<?= $etudiant->image ?>" alt="Photo de l'étudiant" class="img-preview">
                    <?php else: ?>
                        <span class="text-muted">Aucune image chargée</span>
                    <?php endif; ?>
                </div>

            </div>
            <input type="submit" class="btn btn-primary w-100" value="Enregistrer">
        </form>
    </div>

    <script>
        const imageInput = document.getElementById('image');
        const imagePreview = document.getElementById('imagePreview');

        imageInput.addEventListener('change', () => {
            const file = imageInput.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    imagePreview.innerHTML = `<img src="${e.target.result}" alt="Photo de l'étudiant" class="img-preview">`;
                };
                reader.readAsDataURL(file);
            } else {
                imagePreview.innerHTML = '<span class="text-muted">Aucune image chargée</span>';
            }
        });
    </script>
</body>
</html>