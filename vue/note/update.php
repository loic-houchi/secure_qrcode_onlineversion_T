<?php
$note = $notedb->read($_GET['key']);
$etudiants = $etudiant->readAll();
$matieres_specialites = $matierespecialitedb->readAll();
?>

<h2>Modifier une Note</h2>

<form action="controller/notecontroller.php?action=update" method="POST">
    <input type="hidden" name="id_note" value="<?= $note->id_note ?>">

    <label>Étudiant :</label>
    <select name="idetudiant" required>
        <?php foreach ($etudiants as $etudiant): ?>
            <option value="<?= $etudiant->idetudiant ?>" <?= ($etudiant->idetudiant == $note->idetudiant) ? 'selected' : '' ?>>
                <?= $etudiant->nom . ' ' . $etudiant->prenom ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Matière :</label>
    <select name="id_matiere_specialite" required>
        <?php foreach ($matieres_specialites as $ms): ?>
            <option value="<?= $ms->id_matiere_specialite ?>" <?= ($ms->id_matiere_specialite == $note->id_matiere_specialite) ? 'selected' : '' ?>>
                <?= $ms->nom_matiere ?> - <?= $ms->nom_specialite ?> (<?= $ms->nom_semestre ?>)
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Note :</label>
    <input type="number" name="note" step="0.01" value="<?= $note->note ?>" required><br><br>

    <button type="submit">Modifier</button>
</form>
