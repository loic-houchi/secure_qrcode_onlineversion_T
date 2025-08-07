<?php



$notes = $notedb->readAll();



// Organiser les données : groupe par étudiant
$etudiants = []; // ['nom prénom' => ['matiere' => note, ...]]
$listeMatieres = [];

foreach ($notes as $note) {
    $nomEtudiant = $note->nom . ' ' . $note->prenom;
    $etudiants[$nomEtudiant][$note->nom_matiere] = $note->note;

    // Stocker toutes les matières pour l'entête
    if (!in_array($note->nom_matiere, $listeMatieres)) {
        $listeMatieres[] = $note->nom_matiere;
    }
}
?>

<h2>Bulletin de notes</h2>

<div>
    <a href="app.php?view=create_note" class="btn btn-primary">Ajouter une Note</a>
</div>

<style>
    table.bulletin {
        border-collapse: collapse;
        width: 100%;
        text-align: center;
        margin-top: 20px;
    }
    table.bulletin th, table.bulletin td {
        border: 1px solid #000;
        padding: 10px;
    }
    table.bulletin th {
        background-color: #f2f2f2;
    }
</style>

<table class="bulletin">
    <thead>
        <tr>
            <th>Nom de l'étudiant</th>
            <?php foreach ($listeMatieres as $matiere): ?>
                <th><?= htmlspecialchars($matiere) ?></th>
            <?php endforeach; ?>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($etudiants as $nomComplet => $notesEtudiant): ?>
            <tr>
                <td><strong><?= htmlspecialchars($nomComplet) ?></strong></td>
                <?php foreach ($listeMatieres as $matiere): ?>
                    <td>
                        <?= isset($notesEtudiant[$matiere]) ? $notesEtudiant[$matiere] : '-' ?>
                    </td>
                <?php endforeach; ?>
                <td>  <div class="d-flex flex-column">
        <a href="<?=$update?>" class="btn btn-warning btn-sm mb-1" title="Éditer">
            <i class="fas fa-edit"></i>
        </a>
        <a href="<?=$delete?>" class="btn btn-danger btn-sm mb-1" title="Supprimer" 
           onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?');">
            <i class="fas fa-trash-alt"></i>
        </a>
        
    </div></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
