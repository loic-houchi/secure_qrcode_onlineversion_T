<?php

$idcarte=$_GET['key'];
$carte=$carte->read($idcarte);
$document=$document->readAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une Carte</title>
  
</head>
<body>
<div class="container">
    
<h2>Ajouter une Carte</h2>
<form action="controller/cartecontroller.php?action=update" method="post">

    <div class="col-md-6" style="display:none;">

    <label for="idcarte">ID</label>
    <input type="text" name="idcarte" value="<?=$carte->idcarte?>">
    </div>
    <a href="app.php?view=carte" class="btn btn-primary mb-3">Liste Des Cartes</a><br>
<div class="col-md-6">
<label for="username">Selectionnez le matricule de l etudiant:</label><br><br>
<select name="iddocument" class="form-select">

<?php
    if($document !=null && sizeof($document)>0):
        foreach ($document as $c):	
?>

<option value="<?=$c->iddocument?>"

<?php  if ($carte->iddocument==$c->iddocument):?> 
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