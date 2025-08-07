<?php  
require_once 'database.php'; // Permet d'appeler le fichier une seule fois dans le programme

class Certificat {
    
    private $database;

    public function __construct() {
        $this->database = new Database();
    }

    public function create($iddocument, $date_delivrance) {
        $sql = "INSERT INTO certificat_scolarite (iddocument, date_delivrance) VALUES (?, ?)";
        $params = array($iddocument, $date_delivrance);
        $this->database->request($sql, $params);
    }

    public function read($id_certificat) {
        $sql = "SELECT C.*, D.*, E.*, S.*, P.*
                FROM certificat_scolarite AS C
                LEFT JOIN document AS D ON C.iddocument = D.iddocument
                LEFT JOIN etudiant AS E ON D.idetudiant = E.idetudiant
                LEFT JOIN specialite AS S ON E.id_specialite = S.id_specialite
                LEFT JOIN departement AS P ON E.iddepartement = P.iddepartement
                WHERE C.id_certificat = ?";
        $params = array($id_certificat);
        $req = $this->database->request($sql, $params);
        return $this->database->recover($req, true);
    }
    
    
      public function readOne($id_certificat) {
        $sql = "SELECT C.*, D.*, E.*, S.*, P.*
                FROM certificat_scolarite AS C
                LEFT JOIN document AS D ON C.iddocument = D.iddocument
                LEFT JOIN etudiant AS E ON D.idetudiant = E.idetudiant
                LEFT JOIN specialite AS S ON E.id_specialite = S.id_specialite
                LEFT JOIN departement AS P ON E.iddepartement = P.iddepartement
                WHERE E.iduser = ?";
        $params = array($id_certificat);
        $req = $this->database->request($sql, $params);
        return $this->database->recover($req, true);
    }
    

    public function readAll() {
        $sql = "SELECT C.*, D.*, E.*, S.*, P.*
                FROM certificat_scolarite AS C
                LEFT JOIN document AS D ON C.iddocument = D.iddocument
                LEFT JOIN etudiant AS E ON D.idetudiant = E.idetudiant
                LEFT JOIN specialite AS S ON E.id_specialite = S.id_specialite
                LEFT JOIN departement AS P ON E.iddepartement = P.iddepartement
                ORDER BY C.id_certificat DESC";
        $req = $this->database->request($sql, null);
        return $this->database->recover($req, false);
    }

    public function update($id_certificat, $iddocument, $date_delivrance) {
        $sql = "UPDATE certificat_scolarite SET iddocument = ?, date_delivrance = ? WHERE id_certificat = ?";
        $params = array($iddocument, $date_delivrance, $id_certificat);
        $this->database->request($sql, $params);
    }

    public function delete($id_certificat) {
        $sql = "DELETE FROM certificat_scolarite WHERE id_certificat = ?";
        $params = array($id_certificat);
        $this->database->request($sql, $params);
    }

    public function certificatCount() {
        $sql = "SELECT COUNT(id_certificat) AS 'nombre' FROM certificat_scolarite";
        $req = $this->database->request($sql, null);
        return $this->database->recover($req, true);
    }

    public function certificatExists($iddocument) {
        $sql = 'SELECT COUNT(*) as count 
		FROM certificat_scolarite as C
        LEFT JOIN document as D on C.iddocument=D.iddocument
        WHERE C.iddocument = ? ';
        $params = array($iddocument);
        $req = $this->database->request($sql,$params);
        $result = $this->database->recover($req, true);
        return $result->count > 0;
    }
}
?>