<?php

$id_certificat=$_GET['key'];
$certificat=$certificat->read($id_certificat);
$document=$document->readAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une certificat</title>
  
</head>
<body>
<div class="container">
    
<h2>Ajouter une certificat</h2>
<form action="controller/certificatcontroller.php?action=update" method="post">

    <div class="col-md-6" style="display:none;">

    <label for="idcertificat">ID</label>
    <input type="text" name="idcertificat" value="<?=$certificat->id_certificat?>">
    </div>
    <a href="app.php?view=certificat" class="btn btn-primary mb-3">Liste Des certificats</a><br>
<div class="col-md-6">
<label for="username">Selectionnez le matricule de l etudiant:</label><br><br>
<select name="iddocument" class="form-select">

<?php
    if($document !=null && sizeof($document)>0):
        foreach ($document as $c):	
?>

<option value="<?=$c->iddocument?>"

<?php  if ($certificat->iddocument==$c->iddocument):?> 
            selected 
        <?php endif; ?>>
        <?= $c->matricule; echo "  ";  $c->nom;?>


</option>

<?php
    endforeach;
    endif;	
?>
                    </select>
</div>

<br>
    <button type="submit" class="btn btn-primary w-20">Soumettre</button>
</form>
</div>

</body>
</html>