<?php

require_once 'database.php';

class Semestre {

    private $database;

    public function __construct(){
        $this->database = new Database();
    }

    // Créer un semestre
    public function create($nom_semestre, $id_specialite) {
        $sql = 'INSERT INTO semestre (nom_semestre, id_specialite) VALUES (?, ?)';
        $params = array($nom_semestre, $id_specialite);
        $this->database->request($sql, $params);
    }

    // Lire un semestre par ID
    public function read($id_semestre) {
        // Jointure entre semestre et spécialité pour récupérer aussi le nom de la spécialité
        $sql = 'SELECT s.*, sp.nom_specialite 
                FROM semestre s 
                INNER JOIN specialite sp ON s.id_specialite = sp.id_specialite 
                WHERE s.id_semestre = ?';
        $params = array($id_semestre);
        $req = $this->database->request($sql, $params);
        return $this->database->recover($req, true);
    }
    // Lire tous les semestres
    public function readAll() {
        // Jointure entre semestre et spécialité pour récupérer le nom de la spécialité pour chaque semestre
        $sql = 'SELECT s.*, sp.nom_specialite 
                FROM semestre s 
                INNER JOIN specialite sp ON s.id_specialite = sp.id_specialite';
        $req = $this->database->request($sql, null);
        return $this->database->recover($req, false);
    }

    // Mettre à jour un semestre
    public function update($id_semestre, $nom_semestre, $id_specialite) {
        $sql = 'UPDATE semestre SET nom_semestre = ?, id_specialite = ? WHERE id_semestre = ?';
        $params = array($nom_semestre, $id_specialite, $id_semestre);
        $this->database->request($sql, $params);
    }

    // Supprimer un semestre
    public function delete($id_semestre) {
        $sql = 'DELETE FROM semestre WHERE id_semestre = ?';
        $params = array($id_semestre);
        $this->database->request($sql, $params);
    }

    public function semestreExists($nom_semestre) {
        $sql = 'SELECT COUNT(*) as count FROM semestre WHERE nom_semestre = ? ';
        $params = array($nom_semestre);
        $req = $this->database->request($sql, $params);
        $result = $this->database->recover($req, true);
        return $result->count > 0;
    }
}
?>
