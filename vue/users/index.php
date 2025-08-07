<?php
$users=$userdb->readAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau d'Informations</title>
   
    
</head>
<body>

<div class="table-container">
    <div class="d-flex justify-content-end mb-3">
        <a href="app.php?view=create_user" class="btn btn-primary">Ajouter un Utilisateur</a>
    </div>
    <table class="table table-bordered table-striped">
        <thead class="thead-dark">
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Password</th>
                <th>Role</th>
                <th>Date D inscription</th>
                <th>Option</th>
               
            </tr>
        </thead>
        <?php
        if ($users !=null && sizeof($users)>0):
           $i=0;
               foreach ($users as $u):
                $i++;

                $update = 'app.php?view=update_user&key='.$u->iduser;
                $delete = 'controller\utilisateurcontroller.php?action=delete&key='.$u->iduser;
        
        ?>
        <tbody>
            <tr>
                <td><?=$i;?></td>
                <td><?=$u->username;?></td>
                <td><?=$u->password;?></td>
                <td><?=$u->role;?></td>
                <td><?=$u->date_inscription;?></td>
                <td>
                <div class="d-flex flex-column">
        <a href="<?=$update?>" class="btn btn-warning btn-sm mb-1" title="Éditer">
            <i class="fas fa-edit"></i>
        </a>
        <a href="<?=$delete?>" class="btn btn-danger btn-sm mb-1" title="Supprimer" 
           onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?');">
            <i class="fas fa-trash-alt"></i>
        </a>
        
    </div>
                </td>
            </tr>
           
        </tbody>

        <?php
        endforeach;
    endif;
        ?>
    </table>
</div>


</body>
</html>