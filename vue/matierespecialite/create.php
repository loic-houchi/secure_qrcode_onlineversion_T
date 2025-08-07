<?php
$matieres = $matieredb->readAll();
$specialites = $specialitedb->readAll();
$semestres = $semestredb->readAll();
?>

<h2>Ajouter une Association Matière - Spécialité - Semestre</h2>

<form action="controller/matierespecialitecontroller.php?action=create" method="post">
    <label for="id_matiere">Matière :</label>
    <select name="id_matiere" required>
        <?php foreach ($matieres as $m): ?>
            <option value="<?= $m->id_matiere ?>"><?= htmlspecialchars($m->nom_matiere) ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label for="id_specialite">Spécialité :</label>
    <select name="id_specialite" required>
        <?php foreach ($specialites as $s): ?>
            <option value="<?= $s->id_specialite ?>"><?= htmlspecialchars($s->nom_specialite) ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label for="id_semestre">Semestre :</label>
    <select name="id_semestre" required>
        <?php foreach ($semestres as $sem): ?>
            <option value="<?= $sem->id_semestre ?>"><?= htmlspecialchars($sem->nom_semestre) ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label for="credit">Crédit :</label>
    <input type="number" name="credit" step="0.1" min="0" required><br><br>

    <button type="submit">Ajouter</button>
</form>
