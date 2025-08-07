<?php  
	
	require_once 'database.php';//permet d'appeller le fichier u e seule fois dans le programmme
	class Carte{
        	
		private $database;

		public function __construct(){
			$this->database = new Database();
		}

		public function create($iddocument,$date_expiration){
			
			$sql = "INSERT INTO carte_etudiant (iddocument ,date_expiration ) VALUES (?, ?)";
			$params = array($iddocument,$date_expiration);
			    
			$this->database->request($sql, $params);
		}

		public function read($idcarte){
			$sql = "SELECT C.*,D.idetudiant,E.*,S.*,P.*
			FROM carte_etudiant as C
			     LEFT JOIN document as D on C.iddocument=D.iddocument
			     LEFT JOIN etudiant as E on D.idetudiant=E.idetudiant
			     LEFT JOIN specialite as S on E.id_specialite=S.id_specialite
			     LEFT JOIN departement as P on E.iddepartement=P.iddepartement
            where C.idcarte=?";
			$params = array($idcarte);
			$req=$this->database->request($sql, $params);
			return $this->database->recover($req,true);
		}
		public function readOne($idcarte){
			$sql = "SELECT C.*,D.idetudiant,E.*,S.*,P.*
			FROM carte_etudiant as C
			     LEFT JOIN document as D on C.iddocument=D.iddocument
			     LEFT JOIN etudiant as E on D.idetudiant=E.idetudiant
			     LEFT JOIN specialite as S on E.id_specialite=S.id_specialite
			     LEFT JOIN departement as P on E.iddepartement=P.iddepartement
              where E.iduser=?";
			$params = array($idcarte);
			$req=$this->database->request($sql, $params);
			return $this->database->recover($req,true);
		}

		public function readAll(){
			$sql = "SELECT C.*,D.idetudiant,E.*,S.*,P.*
      FROM carte_etudiant as C
     LEFT JOIN document as D on C.iddocument=D.iddocument
     LEFT JOIN etudiant as E on D.idetudiant=E.idetudiant
     LEFT JOIN specialite as S on E.id_specialite=S.id_specialite
     LEFT JOIN departement as P on E.iddepartement=P.iddepartement
             order by C.idcarte desc";
			$req=$this->database->request($sql, null);
			return $this->database->recover($req,false);
		}


		public function update($idcarte,$iddocument,$date_expiration){
			$sql = "UPDATE carte_etudiant SET iddocument =?, date_expiration =?  WHERE idcarte=?";
			$params = array($iddocument, $date_expiration, $idcarte);
			$this->database->request($sql,$params);
		}


		public function delete($idcarte){
			$sql = "DELETE FROM carte_etudiant WHERE idcarte=?";
			$params = array($idcarte);

			$this->database->request($sql, $params);

		 }
        
         public function carteCount(){
			
            $sql = "SELECT COUNT(idcarte) AS 'nombre' FROM carte_etudiant";
            $req=$this->database->request($sql, null);
            return $this->database->recover($req, true);
    
        }


	public function carteExists($iddocument) {
        $sql = 'SELECT COUNT(*) as count 
		FROM carte_etudiant as C
        LEFT JOIN document as D on C.iddocument=D.iddocument
        WHERE C.iddocument = ? ';
        $params = array($iddocument);
        $req = $this->database->request($sql,$params);
        $result = $this->database->recover($req, true);
        return $result->count > 0;
    }
        
	}


?>