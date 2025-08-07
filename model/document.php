<?php
     require_once 'database.php';

	class Document {
		private $database;
	
		public function __construct() {
			$this->database = new Database();
		}
	
		public function create($idetudiant, $id_historique) {
			$sql = "INSERT INTO document (idetudiant, id_historique) VALUES (?, ?)";
			$params = array($idetudiant, $id_historique);
			$this->database->request($sql, $params);
		}
	
		public function read($iddocument) {
			$sql = "SELECT D.*, E.*FROM document AS D 
					INNER  JOIN etudiant AS E ON D.idetudiant = E.idetudiant 
					WHERE D.iddocument = ?";
			$params = array($iddocument);
			$req = $this->database->request($sql, $params);
			return $this->database->recover($req, true);
		}
	
		public function readAll() {
			$sql = "SELECT D.*, E.* FROM document AS D 
					INNER JOIN etudiant AS E ON D.idetudiant = E.idetudiant";
					
			$req = $this->database->request($sql, null);
			return $this->database->recover($req, false);
		}
	
		public function documentCount() {
			$sql = "SELECT COUNT(iddocument) AS 'nombre' FROM document";
			$req = $this->database->request($sql, null);
			return $this->database->recover($req, true);
		}

		
		// Ajoutez d'autres méthodes comme update et delete si nécessaire
	}
        
         
 
?>