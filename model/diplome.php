<?php
require_once 'database.php';

class Diplome {
    private $database;

    public function __construct() {
        $this->database = new Database();
    }

    // Créer un relevé
    public function create($id_note) {
        $sql = "INSERT INTO diplome (id_note) VALUES (?)";
        $params = array($id_note);
        $this->database->request($sql, $params);
    }

    // Lire un relevé par ID
    public function read($id_diplome) {
        $sql = "SELECT R.*, N.*, E.*,MS.*,S.*,SS.*,D.*,M.*
                FROM diplome AS R
                LEFT JOIN note AS N ON R.id_note = N.id_note
				LEFT JOIN etudiant AS E ON N.idetudiant = E.idetudiant
				LEFT JOIN matiere_specialite AS MS ON N.id_matiere_specialite = MS.id_matiere_specialite

				LEFT JOIN semestre AS SS ON MS.id_semestre = SS.id_semestre
				LEFT JOIN matiere AS M ON MS.id_matiere = M.id_matiere
				LEFT JOIN specialite AS S ON MS.id_specialite = S.id_specialite
				LEFT JOIN departement AS D ON E.iddepartement = D.iddepartement
                WHERE R.id_diplome = ?";
        $params = array($id_diplome);
        $req = $this->database->request($sql, $params);
        return $this->database->recover($req, true);
    }
    
        public function readOne($id_diplome) {
        $sql = "SELECT R.*, N.*, E.*,MS.*,S.*,SS.*,D.*,M.*
                FROM diplome AS R
                LEFT JOIN note AS N ON R.id_note = N.id_note
				LEFT JOIN etudiant AS E ON N.idetudiant = E.idetudiant
				LEFT JOIN matiere_specialite AS MS ON N.id_matiere_specialite = MS.id_matiere_specialite

				LEFT JOIN semestre AS SS ON MS.id_semestre = SS.id_semestre
				LEFT JOIN matiere AS M ON MS.id_matiere = M.id_matiere
				LEFT JOIN specialite AS S ON MS.id_specialite = S.id_specialite
				LEFT JOIN departement AS D ON E.iddepartement = D.iddepartement
                WHERE E.iduser = ?";
        $params = array($id_diplome);
        $req = $this->database->request($sql, $params);
        return $this->database->recover($req, true);
    }

    // Lire tous les relevés
    public function readAll() {
        $sql = "SELECT R.*, N.*, E.*,MS.*,S.*,SS.*,D.*,M.*
                FROM diplome as R
                LEFT JOIN note as N on R.id_note = N.id_note
				LEFT JOIN etudiant as E ON N.idetudiant = E.idetudiant
				LEFT JOIN matiere_specialite as MS ON N.id_matiere_specialite = MS.id_matiere_specialite

				LEFT JOIN semestre as SS ON MS.id_semestre = SS.id_semestre
				LEFT JOIN matiere AS M ON MS.id_matiere = M.id_matiere
				LEFT JOIN specialite AS S ON MS.id_specialite = S.id_specialite
				LEFT JOIN departement AS D ON E.iddepartement = D.iddepartement";
        $req = $this->database->request($sql, null);
        return $this->database->recover($req, false);
    }

    // Mettre à jour un relevé
    public function update($id_diplome, $id_note) {
        $sql = "UPDATE diplome 
                SET id_note = ?
                WHERE id_diplome = ?";
        $params = array($id_note, $id_diplome);
        $this->database->request($sql, $params);
    }

    // Supprimer un relevé
    public function delete($id_diplome) {
        $sql = "DELETE FROM diplome WHERE id_diplome = ?";
        $params = array($id_diplome);
        $this->database->request($sql, $params);
    }

    // Compter les relevés
    public function diplomeCount() {
        $sql = "SELECT COUNT(id_diplome) AS 'nombre' FROM diplome";
        $req = $this->database->request($sql, null);
        return $this->database->recover($req, true);
    }

	public function diplomeExists($id_note) {
        $sql = 'SELECT COUNT(*) as count FROM diplome 
        LEFT JOIN note as N on diplome.id_note=N.id_note
        WHERE N.id_note = ? ';
        $params = array($id_note);
        $req = $this->database->request($sql, $params);
        $result = $this->database->recover($req, true);
        return $result->count > 0;
    }
}
?>
