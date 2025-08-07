<?php
require_once 'database.php';

class Matiere {
    private $database;

    public function __construct() {
        $this->database = new Database();
    }

    public function create($nom_matiere, $code) {
        $sql = 'INSERT INTO matiere (nom_matiere, code) VALUES (?, ?)';
        $params = array($nom_matiere, $code);
        return $this->database->request($sql, $params);
    }

    public function read($id_matiere) {
        $sql = 'SELECT * FROM matiere WHERE id_matiere = ?';
        $params = array($id_matiere);
        $req = $this->database->request($sql, $params);
        return $this->database->recover($req, true);
    }

    public function readAll() {
        $sql = 'SELECT * FROM matiere';
        $req = $this->database->request($sql, null);
        return $this->database->recover($req, false);
    }

    public function update($id_matiere, $nom_matiere, $code) {
        $sql = 'UPDATE matiere SET nom_matiere = ?, code = ? WHERE id_matiere = ?';
        $params = array($nom_matiere, $code, $id_matiere);
        return $this->database->request($sql, $params);
    }

    public function delete($id_matiere) {
        $sql = 'DELETE FROM matiere WHERE id_matiere = ?';
        $params = array($id_matiere);
        return $this->database->request($sql, $params);
    }
}
?>
