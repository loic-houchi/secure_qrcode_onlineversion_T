<?php
require_once 'database.php';

class MatiereSpecialite {
    private $database;

    public function __construct() {
        $this->database = new Database();
    }

    // Créer une association matière-spécialité-semestre avec crédit
    public function create($id_matiere, $id_specialite, $id_semestre, $credit) {
        $sql = 'INSERT INTO matiere_specialite (id_matiere, id_specialite, id_semestre, credit) 
                VALUES (?, ?, ?, ?)';
        $params = array($id_matiere, $id_specialite, $id_semestre, $credit);
        return $this->database->request($sql, $params);
    }

    // Lire toutes les associations avec détails
    public function readAll() {
        $sql = 'SELECT ms.*, m.nom_matiere, s.nom_specialite, sem.nom_semestre 
                FROM matiere_specialite ms
                INNER JOIN matiere m ON ms.id_matiere = m.id_matiere
                INNER JOIN specialite s ON ms.id_specialite = s.id_specialite
                INNER JOIN semestre sem ON ms.id_semestre = sem.id_semestre';
        $req = $this->database->request($sql, null);
        return $this->database->recover($req, false);
    }

    // Lire une association précise
    public function read($id_matiere_specialite) {
        $sql = 'SELECT * FROM matiere_specialite WHERE id_matiere_specialite = ?';
        $params = array($id_matiere_specialite);
        $req = $this->database->request($sql, $params);
        return $this->database->recover($req, true);
    }

    // Mettre à jour une association
    public function update($id_matiere_specialite, $id_matiere, $id_specialite, $id_semestre, $credit) {
        $sql = 'UPDATE matiere_specialite 
                SET id_matiere = ?, id_specialite = ?, id_semestre = ?, credit = ? 
                WHERE id_matiere_specialite = ?';
        $params = array($id_matiere, $id_specialite, $id_semestre, $credit, $id_matiere_specialite);
        return $this->database->request($sql, $params);
    }

    // Supprimer une association
    public function delete($id_matiere_specialite) {
        $sql = 'DELETE FROM matiere_specialite WHERE id_matiere_specialite = ?';
        $params = array($id_matiere_specialite);
        return $this->database->request($sql, $params);
    }
    public function getBySpecialiteSemestre($id_specialite, $id_semestre) {
        $sql = "SELECT ms.*, m.nom_matiere 
                FROM matiere_specialite ms
                JOIN matiere m ON ms.id_matiere = m.id_matiere
                WHERE ms.id_specialite = ? AND ms.id_semestre = ?";
        return $this->database->recover($this->database->request($sql, [$id_specialite, $id_semestre]), false);
    }
    
}
?>
