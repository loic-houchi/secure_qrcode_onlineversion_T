<?php
require_once 'database.php';

class Releve {
    private $database;

    public function __construct() {
        $this->database = new Database();
    }

    // Créer un relevé
    public function create($id_note) {
        $sql = "INSERT INTO releve (id_note) VALUES (?)";
        $params = array($id_note);
        $this->database->request($sql, $params);
    }

    // Lire un relevé par ID
    public function read($id_releve) {
        $sql = "SELECT R.*, N.*, E.*,MS.*,S.*,SS.*,D.*,M.*
                FROM releve AS R
                LEFT JOIN note AS N ON R.id_note = N.id_note
				LEFT JOIN etudiant AS E ON N.idetudiant = E.idetudiant
				LEFT JOIN matiere_specialite AS MS ON N.id_matiere_specialite = MS.id_matiere_specialite

				LEFT JOIN semestre AS SS ON MS.id_semestre = SS.id_semestre
				LEFT JOIN matiere AS M ON MS.id_matiere = M.id_matiere
				LEFT JOIN specialite AS S ON MS.id_specialite = S.id_specialite
				LEFT JOIN departement AS D ON E.iddepartement = D.iddepartement
                WHERE R.id_releve = ?";
        $params = array($id_releve);
        $req = $this->database->request($sql, $params);
        return $this->database->recover($req, true);
    }
    
    
    
     public function readOne($id_releve) {
        $sql = "SELECT R.*, N.*, E.*,MS.*,S.*,SS.*,D.*,M.*
                FROM releve AS R
                LEFT JOIN note AS N ON R.id_note = N.id_note
				LEFT JOIN etudiant AS E ON N.idetudiant = E.idetudiant
				LEFT JOIN matiere_specialite AS MS ON N.id_matiere_specialite = MS.id_matiere_specialite

				LEFT JOIN semestre AS SS ON MS.id_semestre = SS.id_semestre
				LEFT JOIN matiere AS M ON MS.id_matiere = M.id_matiere
				LEFT JOIN specialite AS S ON MS.id_specialite = S.id_specialite
				LEFT JOIN departement AS D ON E.iddepartement = D.iddepartement
                WHERE E.iduser = ?";
        $params = array($id_releve);
        $req = $this->database->request($sql, $params);
        return $this->database->recover($req, true);
    }
    

    // Lire tous les relevés
    public function readAll() {
        $sql = "SELECT  R.*, N.*, E.*,MS.*,S.*,SS.*,D.*,M.*
                FROM releve as R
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
    public function update($id_releve, $id_note) {
        $sql = "UPDATE releve 
                SET id_note = ?
                WHERE id_releve = ?";
        $params = array($id_note, $id_releve);
        $this->database->request($sql, $params);
    }

    // Supprimer un relevé
    public function delete($id_releve) {
        $sql = "DELETE FROM releve WHERE id_releve = ?";
        $params = array($id_releve);
        $this->database->request($sql, $params);
    }

    // Compter les relevés
    public function releveCount() {
        $sql = "SELECT COUNT(id_releve) AS 'nombre' FROM releve";
        $req = $this->database->request($sql, null);
        return $this->database->recover($req, true);
    }

	public function releveExists($id_note) {
        $sql = 'SELECT COUNT(*) as count FROM releve 
        LEFT JOIN note as N on releve.id_note=N.id_note
        WHERE N.id_note = ? ';
        $params = array($id_note);
        $req = $this->database->request($sql, $params);
        $result = $this->database->recover($req, true);
        return $result->count > 0;
    }
}
?>
