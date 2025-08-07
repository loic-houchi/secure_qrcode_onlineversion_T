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
<form action="controller\utilisateurcontroller.php?action=create" method="post">
   <div class="col-md-6">
     <label for="username">Nom d'utilisateur:</label><br>
   <input type="text" id="username" name="username" class="w-50" required>
</div>
<br>
  <div class="col-md-6">
  <label for="password">Mot de passe:</label><br>
  <input type="password" id="password" name="password" class="w-50" required>
  </div>
<br>
   <div class="col-md-6">
   <label for="role">Rôle:</label><br>
    <select id="role" name="role"  class="form-select w-50" required>
   
        <option value="Admin">Administrateur</option>
        <option value="Personnel">Utilisateur</option>
        <option value="Etudiant">Etudiant</option>
        
    </select>
   </div>
<br>
    <button type="submit" class="btn btn-primary w-20">Soumettre</button>
</form>
</div>

</body>
</html>