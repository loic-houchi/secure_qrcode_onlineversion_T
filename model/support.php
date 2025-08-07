<?php

require_once 'database.php';

class SupportCours {

    private $database;

    public function __construct() {
        $this->database = new Database();
    }

    // 🔹 Créer un support
    public function create($titre, $description, $nom_fichier, $chemin_fichier, $iduser, $acces) {
        $sql = 'INSERT INTO support_cours (titre, description, nom_fichier, chemin_fichier, iduser, acces)
                VALUES (?, ?, ?, ?, ?, ?)';
        $params = array($titre, $description, $nom_fichier, $chemin_fichier, $iduser, $acces);
        $this->database->request($sql,$params);
    }

    // 🔹 Lire un support par ID
    public function read($id) {
        $sql = 'SELECT S.*,U.*
         FROM support_cours as S 
         LEFT JOIN users as U on S.iduser=U.iduser
         WHERE S.id = ?';
        $params = array($id);
        $req = $this->database->request($sql, $params);
        return $this->database->recover($req, true);
    }

    // 🔹 Lire tous les supports
    public function readAll($iduser) {
        $sql = 'SELECT S.*, U.*
                FROM support_cours AS S 
                LEFT JOIN users AS U ON S.iduser = U.iduser
                WHERE S.iduser = ?
                ORDER BY S.id DESC';
        $params = array($iduser);
        $req = $this->database->request($sql, $params);
        return $this->database->recover($req, false);
    }

    public function readTous() {
        $sql = 'SELECT S.*, U.*
                FROM support_cours AS S 
                LEFT JOIN users AS U ON S.iduser = U.iduser
                ORDER BY S.id DESC';
        $req = $this->database->request($sql,null);
        return $this->database->recover($req, false);
    }

    // 🔹 Mettre à jour un support
    public function update($id, $titre, $description, $nom_fichier, $chemin_fichier, $acces) {
        $sql = 'UPDATE support_cours 
                SET titre = ?, description = ?, nom_fichier = ?, chemin_fichier = ?, acces = ?
                WHERE id = ?';
        $params = array($titre, $description, $nom_fichier, $chemin_fichier, $acces, $id);
        $this->database->request($sql, $params);
    }

    // 🔹 Supprimer un support
    public function delete($id) {
        $sql = 'DELETE FROM support_cours WHERE id = ?';
        $params = array($id);
        $this->database->request($sql, $params);
    }

    // 🔹 Compter les supports
    public function supportCount() {
        $sql = 'SELECT COUNT(id) AS nombre FROM support_cours';
        $req = $this->database->request($sql, null);
        return $this->database->recover($req, true);
    }
    
    
public function supportCountByUser($id) {
    $sql = 'SELECT COUNT(id) AS nombre FROM support_cours as S
    LEFT JOIN users as U on S.iduser=U.iduser
            WHERE U.iduser = ?';
    
    $params = array($id);
    
    $req = $this->database->request($sql, $params);
    $result = $this->database->recover($req, false);
    
    // Vérifiez si le résultat n'est pas vide
    if (!empty($result) && isset($result[0]->nombre)) {
        return intval($result[0]->nombre); // Retourne un entier
    } else {
        return 0; // Aucun support trouvé
    }
}
    
    

    // 🔹 Lire les supports d’un enseignant
    public function readByUser($iduser) {
        $sql = 'SELECT * FROM support_cours WHERE iduser = ?';
        $params = array($iduser);
        $req = $this->database->request($sql, $params);
        return $this->database->recover($req, false);
    }

    public function supportExists($titre) {
        $sql = 'SELECT COUNT(*) as count FROM support WHERE titre = ? ';
        $params = array($titre);
        $req = $this->database->request($sql, $params);
        $result = $this->database->recover($req, true);
        return $result->count > 0;
    }
}