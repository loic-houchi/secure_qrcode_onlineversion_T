<?php
// On récupère toutes les spécialités et tous les semestres depuis la base de données
$specialites = $specialitedb->readAll();
$semestres = $semestredb->readAll();

// On initialise les variables à partir du POST (après soumission du formulaire de sélection)
$id_specialite = $_POST['id_specialite'] ?? null;
$id_semestre = $_POST['id_semestre'] ?? null;

$etudiants = [];
$matieres = [];

// Si une spécialité et un semestre ont été sélectionnés
if ($id_specialite && $id_semestre) {
    // On récupère les étudiants appartenant à cette spécialité
    $etudiants = $etudiant->getBySpecialite($id_specialite);
    // On récupère les matières liées à cette spécialité ET à ce semestre
    $matieres = $matierespecialitedb->getBySpecialiteSemestre($id_specialite, $id_semestre);
}
?>

<h2>Ajouter une note</h2>

<!-- Premier formulaire : choisir la spécialité et le semestre -->
<form method="POST" action="app.php?view=create_note">
    <label>Spécialité</label>
    <select name="id_specialite" required>
        <option value="">-- Choisir --</option>
        <?php foreach ($specialites as $s): ?>
            <option value="<?= $s->id_specialite ?>" <?= ($id_specialite == $s->id_specialite) ? 'selected' : '' ?>>
                <?= $s->nom_specialite ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Semestre</label>
    <select name="id_semestre" required>
        <option value="">-- Choisir --</option>
        <?php foreach ($semestres as $sem): ?>
            <option value="<?= $sem->id_semestre ?>" <?= ($id_semestre == $sem->id_semestre) ? 'selected' : '' ?>>
                <?= $sem->nom_semestre ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Charger</button>
</form>

<!-- Si les étudiants et les matières ont été récupérés, on affiche le formulaire de saisie des notes -->
<?php if (!empty($etudiants) && !empty($matieres)): ?>
    <form method="POST" action="controller/notecontroller.php?action=create">
        <input type="hidden" name="id_specialite" value="<?= $id_specialite ?>">
        <input type="hidden" name="id_semestre" value="<?= $id_semestre ?>">

        <label>Étudiant</label>
        <select name="idetudiant" required>
            <?php foreach ($etudiants as $e): ?>
                <option value="<?= $e->idetudiant ?>"><?= $e->nom ?> <?= $e->prenom ?></option>
            <?php endforeach; ?>
        </select>

        <label>Matière</label>
        <select name="id_matiere_specialite" required>
            <?php foreach ($matieres as $m): ?>
                <option value="<?= $m->id_matiere_specialite ?>"><?= $m->nom_matiere ?></option>
            <?php endforeach; ?>
        </select>

        <label>Note</label>
        <input type="number" step="0.01" name="note" required>

        <button type="submit">Enregistrer</button>
    </form>
<?php else: ?>
    <p>Aucun étudiant ou matière trouvé pour cette spécialité et ce semestre.</p>
<?php endif; ?>
