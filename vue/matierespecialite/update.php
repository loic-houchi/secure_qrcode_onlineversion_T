<?php
$id = $_GET['key'];
$assoc = $matierespecialitedb->read($id);
$matieres = $matieredb->readAll();
$specialites = $specialitedb->readAll();
$semestres = $semestredb->readAll();
?>

<h2>Modifier l’Association</h2>

<form action="controller/matierespecialitecontroller.php?action=update" method="post">
    <input type="hidden" name="id_matiere_specialite" value="<?= $assoc->id_matiere_specialite ?>">

    <label for="id_matiere">Matière :</label>
    <select name="id_matiere" required>
        <?php foreach ($matieres as $m): ?>
            <option value="<?= $m->id_matiere ?>" <?= $m->id_matiere == $assoc->id_matiere ? 'selected' : '' ?>>
                <?= htmlspecialchars($m->nom_matiere) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label for="id_specialite">Spécialité :</label>
    <select name="id_specialite" required>
        <?php foreach ($specialites as $s): ?>
            <option value="<?= $s->id_specialite ?>" <?= $s->id_specialite == $assoc->id_specialite ? 'selected' : '' ?>>
                <?= htmlspecialchars($s->nom_specialite) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label for="id_semestre">Semestre :</label>
    <select name="id_semestre" required>
        <?php foreach ($semestres as $sem): ?>
            <option value="<?= $sem->id_semestre ?>" <?= $sem->id_semestre == $assoc->id_semestre ? 'selected' : '' ?>>
                <?= htmlspecialchars($sem->nom_semestre) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label for="credit">Crédit :</label>
    <input type="number" name="credit" step="0.1" min="0" value="<?= $assoc->credit ?>" required><br><br>

    <button type="submit">Mettre à jour</button>
</form>
