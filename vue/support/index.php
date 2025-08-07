<?php
if ($_SESSION['profil']->role=="Admin" || $_SESSION['profil']->role=="Etudiant") {
   
    $supports=$supportdb->readTous();
}elseif ($_SESSION['profil']->role=="Personnel") {
    
    $iduser= $_SESSION['profil']->iduser;
    $supports = $supportdb->readAll($iduser);
}

?>

<style>
.card-container {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}

.card {
    border: 1px solid #ccc;
    border-radius: 8px;
    padding: 16px;
    width: 300px;
    box-shadow: 2px 2px 12px rgba(0, 0, 0, 0.1);
}

.download-button {
    display: inline-block;
    margin-top: 10px;
    padding: 10px 15px;
    background-color: #007BFF;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}

.download-button:hover {
    background-color: #0056b3;
}
</style>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listes des supports</title>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <main class="col-md-10 md-2">
            <h1 class="mt-4 mb-4 text-center">Liste des Supports</h1>
        <?php if ($_SESSION['profil']->role=="Admin" || $_SESSION['profil']->role=="Personnel") { ?>
            <a href="app.php?view=create_support" class="btn btn-primary mb-3">Ajouter un Support</a>
            
            <?php } ?>

           <div class="card-container">';
<?php
  if ($supports !=null && sizeof($supports)>0){
    foreach ($supports as $support){
        $update="app.php?view=update_support&key=".$support->id;
        $delete="controller\supportcontroller.php?action=delete&key=".$support->id;
        $telecharger="controller\supportcontroller.php?action=pdf&id=" . $support->id;

        ?>
        <div class="card">';
       <h3><?= htmlspecialchars($support->titre)?></h3>
       <p><?=htmlspecialchars($support->description)?></p>
        
        <a href="<?=$telecharger?>" class="download-button">Télécharger le PDF</a>';
        
        
          <?php if ($_SESSION['profil']->role=="Admin" || $_SESSION['profil']->role=="Personnel") { ?>
            
        <center><a href="<?=$update?>" class="btn btn-warning btn-sm mb-1" style="width:80px;broder-raduis:20px;" >
            <i class="fas fa-edit" ></i>
        </a>
        <a href="<?=$delete?>" class="btn btn-danger btn-sm mb-1"  onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?');" 
        style="width:80px;broder-raduis:20px;">
            <i class="fas fa-trash-alt"></i>
        </a></center>
            
            <?php } ?>
       
        </div>


               <?php
              }
             }elseif (($supports =null && sizeof($supports)<0)){
             ?>
                <center> <h1>aucun support disponible</h1></center>
             <?php }?>
            </div>
        </main>
    </div>
</div>



</body>
</html>