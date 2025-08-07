<?php
$iduser=$_GET['key'];

$user=$userdb->read($iduser);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire d'Inscription</title>
  
</head>
<body>


<div class="container">
<h2>Formulaire d'Inscription</h2>
<div class="d-flex justify-content-end mb-3">
        <a href="app.php?view=user" class="btn btn-primary">Liste Des Utilisateurs</a>
    </div>
<form action="controller\utilisateurcontroller.php?action=update" method="post">

 <div class="col-md-6" style="display:none;">

 <label for="username">ID</label><br>
    <input type="text" id="iduser" name="iduser" value="<?=$user->iduser?>"  required>
 </div>
<br>
 <div class="col-md-6">
    <label for="username">Nom d'utilisateur:</label><br>
    <input type="text" id="username" name="username" value="<?=$user->username?>"  required>
</div>
<br>
<div class="col-md-6">
    <label for="password">Mot de passe:</label><br>
    <input type="text" id="password" name="password" value="<?=$user->password?>" required>
</div>
<br>
<div class="col-md-6">
    <label for="role">Rôle:</label><br>
  
        <select name="role" id="role" class="from-select w-50" style="height:30px;">
                    <option value="Admin"  <?php if($user->role=='Admin'):?>selected <?php endif;?> >Admin</option>
                    <option value="Personnel" <?php if($user->role=='Personnel'):?> selected<?php endif;?>>Personnel</option>
                        <option value="Etudiant" <?php if($user->role=='Etudiant'):?> selected<?php endif;?>>Etudiant</option>
                </select>
                        </div>
<br>
    <button type="submit" class="btn btn-primary w-20">Soumettre</button>
</form>
</div>

</body>
</html>