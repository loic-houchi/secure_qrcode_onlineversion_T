<?php  
require_once 'database.php'; // Permet d'appeler le fichier une seule fois dans le programme

class Etudiant {
    
    private $database;

    public function __construct() {
        $this->database = new Database();
    }

    // public function create($iddepartement, $matricule, $nom, $prenom, $specialite, $date_naissance, $sexe, $lieu_naissance, $image) {
    //     try {
    //         $sql = "INSERT INTO etudiant (iddepartement, matricule, nom, prenom, id_specialite, date_naissance, sexe, lieu_naissance, image) 
    //                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    //         $params = array($iddepartement, $matricule, $nom, $prenom, $specialite, $date_naissance, $sexe, $lieu_naissance, $image);
    //         $this->database->request($sql, $params);
    //     } catch (Exception $e) {
    //         die("Erreur lors de l'insertion : " . $e->getMessage());
    //     }
    // }

    public function create($iduser, $iddepartement, $matricule, $nom, $prenom, $specialite, $date_naissance, $sexe, $lieu_naissance, $image) {
        try {
            $sql = "INSERT INTO etudiant (iduser, iddepartement, matricule, nom, prenom, id_specialite, date_naissance, sexe, lieu_naissance, image) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $params = array($iduser, $iddepartement, $matricule, $nom, $prenom, $specialite, $date_naissance, $sexe, $lieu_naissance, $image);
            $this->database->request($sql, $params);
        } catch (Exception $e) {
            die("Erreur lors de l'insertion : " . $e->getMessage());
        }
    }

    public function read($idetudiant) {
        $sql = "SELECT E.*,S.*,D.*,U.username,U.password
		 FROM etudiant as E
		 LEFT JOIN specialite as S on E.id_specialite=S.id_specialite
		 LEFT JOIN departement as D on E.iddepartement=D.iddepartement
          LEFT JOIN users as U on E.iduser=U.iduser
		  WHERE E.idetudiant=?";
        $params = array($idetudiant);
        $req = $this->database->request($sql, $params);
        return $this->database->recover($req, true);
    }

    public function readOne($idetudiant) {
        $sql = "SELECT E.*,S.*,D.*,U.username,U.password
		 FROM etudiant as E
		 LEFT JOIN specialite as S on E.id_specialite=S.id_specialite
		 LEFT JOIN departement as D on E.iddepartement=D.iddepartement
          LEFT JOIN users as U on E.iduser=U.iduser
		  WHERE E.iduser=?";
        $params = array($idetudiant);
        $req = $this->database->request($sql, $params);
        return $this->database->recover($req, true);
    }

    public function readAll() {
        $sql = "SELECT E.*,S.*,D.*
		 FROM etudiant as E
		 LEFT JOIN specialite as S on E.id_specialite=S.id_specialite
		 LEFT JOIN departement as D on E.iddepartement=D.iddepartement
		  ORDER BY E.idetudiant DESC";
        $req = $this->database->request($sql, null);
        return $this->database->recover($req, false);
    }

    // public function update($iddepartement, $matricule, $nom, $prenom, $specialite, $date_naissance, $sexe, $lieu_naissance, $image, $idetudiant) {
    //     $sql = "UPDATE etudiant SET iddepartement=?, matricule=?, nom=?, prenom=?, id_specialite=?, date_naissance=?, sexe=?, lieu_naissance=?, image=? WHERE idetudiant=?";
    //     $params = array($iddepartement, $matricule, $nom, $prenom, $specialite, $date_naissance, $sexe, $lieu_naissance, $image, $idetudiant);
    //     $this->database->request($sql, $params);
    // }

    public function update($iduser, $iddepartement, $matricule, $nom, $prenom, $specialite, $date_naissance, $sexe, $lieu_naissance, $image, $idetudiant) {
        $sql = "UPDATE etudiant SET iduser = ?, iddepartement = ?, matricule = ?, nom = ?, prenom = ?, id_specialite = ?, date_naissance = ?, sexe = ?, lieu_naissance = ?, image = ? WHERE idetudiant = ?";
        $params = array($iduser, $iddepartement, $matricule, $nom, $prenom, $specialite, $date_naissance, $sexe, $lieu_naissance, $image, $idetudiant);
        $this->database->request($sql, $params);
    }

    public function getImagePath($idetudiant) {
        $sql = "SELECT image FROM etudiant WHERE idetudiant=?";
        $params = array($idetudiant);
        $req = $this->database->request($sql, $params);
        $result = $this->database->recover($req, true);
        return $result ? $result->image : null; // Retourne le chemin de l'image ou null si non trouvé
    }

    public function delete($idetudiant) {
        $sql = "DELETE FROM etudiant WHERE idetudiant=?";
        $params = array($idetudiant);
        $this->database->request($sql, $params);
    }

    public function etudiantCount() {
        $sql = "SELECT COUNT(idetudiant) AS 'nombre' FROM etudiant";
        $req = $this->database->request($sql, null);
        return $this->database->recover($req, true);
    }


    public function readConnexion($username, $password) {
        $sql = "SELECT E.*, U.password,U.username,U.role
                FROM etudiant AS E
                JOIN users AS U ON E.iduser = U.iduser
                WHERE U.username = ? AND U.password=?";
        $params = array($username,$password);
        $req = $this->database->request($sql, $params);
         return $this->database->recover($req, true);
       
    }

      public  function generateMatricule() {
        $randomNumber = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
        return "CM-UDS-25IUT" . $randomNumber;
    }
 
	public function getBySpecialite($id_specialite) {
        // Requête SQL pour récupérer les étudiants ayant la spécialité donnée
        $sql = "SELECT * FROM etudiant WHERE id_specialite = ?";
        $params = array($id_specialite);
        
        // Exécution de la requête
        $req = $this->database->request($sql, $params);
        
        // Retourne les résultats sous forme d'objets
        return $this->database->recover($req, false);
    }


}
?>