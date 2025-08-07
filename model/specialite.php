<?php

require_once 'database.php';

class Specialite{

    private  $database;

    public function __construct(){
        $this->database=new Database();
    }
  
    public function create($nom_specialite){
          $sql= 'INSERT INTO specialite(nom_specialite)VALUES(?)';
          $params=array($nom_specialite);
           $this->database->request($sql,$params);
    }

    public function read($id_specialite){
        $sql= 'SELECT * FROM specialite WHERE id_specialite=?';
        $params=array($id_specialite);
        $req= $this->database->request($sql,$params);
         return $this->database->recover($req,true);
        
    }

    public function readAll(){
        $sql= 'SELECT * FROM specialite';
        $req= $this->database->request($sql,null);
         return $this->database->recover($req,false);
    }

	public function update($id_specialite,$nom_specialite){
        $sql = "UPDATE specialite SET nom_specialite=?  WHERE id_specialite=?";
        $params=array($nom_specialite,$id_specialite);
        $this->database->request($sql,$params);
    }

    public function delete($id_specialite){
        $sql= 'DELETE FROM specialite WHERE id_specialite=?';
        $params=array($id_specialite);
       $this->database->request($sql,$params);
       
    }

    public function specialiteCount(){	
        $sql = "SELECT COUNT(id_specialite) AS 'nombre' FROM specialite";
        $req=$this->database->request($sql, null);
        return $this->database->recover($req, true);

    }

    public function specialiteExists($nom_specialite) {
        $sql = 'SELECT COUNT(*) as count FROM specialite WHERE nom_specialite = ? ';
        $params = array($nom_specialite);
        $req = $this->database->request($sql, $params);
        $result = $this->database->recover($req, true);
        return $result->count > 0;
    }
}
?>