<?php

require_once 'database.php';
class Historique{

    private $database;


    public function __contruct(){
         $this->database = new Database();
    }
  
    public function create($action,$heure,$date){
          $sql= 'INSERT INTO historique(action,heure,date)VALUES(?,?,?)';
          $params=array($action,$heure,$date);
           $this->database->request($sql,$params);
    }

    public function read($id_historique){
        $sql= 'SELECT * FROM historique WHERE id_historique=?';
        $params=array($id_historique);
        $req= $this->database->request($sql,$params);
         return $this->database->recover($req,true);
        
    }

    public function readAll(){
        $sql= 'SELECT * FROM historique ORDER BY DESC';
        $req= $this->database->request($sql,null);
         return $this->database->recover($req,false);
    }

 

    public function update($id_historique,$action,$heure,$date){
        $sql= 'UPDATE historique SET action=?,heure=?,date=?';
        $params=array($id_historique);
      $this->database->request($sql,$params);
       
    }

    public function delete($id_historique){
        $sql= 'DELETE FROM historique WHERE id_historique=?';
        $params=array($id_historique);
       $this->database->request($sql,$params);
       
    }

    public function userCount(){
			
        $sql = "SELECT COUNT(id_historique) AS 'nombre' FROM historique";
        $req=$this->database->request($sql, null);
        return $this->database->recover($req, true);

    }
}
?>