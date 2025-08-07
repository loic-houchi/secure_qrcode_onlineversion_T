<?php

require_once 'database.php';

class Departement{

    private  $database;

    public function __construct(){
        $this->database=new Database();
    }
  
  public function create($nom_departement, $id_specialite){
    $sql = 'INSERT INTO departement(nom_departement, id_specialite) VALUES(?, ?)';
    $params = array($nom_departement, $id_specialite);
    $this->database->request($sql, $params);
    }

 public function update($iddepartement, $nom_departement, $id_specialite){
    $sql = "UPDATE departement SET nom_departement = ?, id_specialite = ? WHERE iddepartement = ?";
    $params = array($nom_departement, $id_specialite, $iddepartement);
    $this->database->request($sql, $params);
 }


    public function read($iddepartement){
        $sql= 'SELECT * FROM departement WHERE iddepartement=?';
        $params=array($iddepartement);
        $req= $this->database->request($sql,$params);
         return $this->database->recover($req,true);
        
    }

    public function readAll(){
        $sql= 'SELECT d.*, s.nom_specialite
                FROM departement d
                JOIN specialite s ON d.id_specialite = s.id_specialite';
        $req= $this->database->request($sql,null);
         return $this->database->recover($req,false);
    }



    public function delete($iddepartement){
        $sql= 'DELETE FROM departement WHERE iddepartement=?';
        $params=array($iddepartement);
       $this->database->request($sql,$params);
       
    }


    public function departementCount(){
			
        $sql = "SELECT COUNT(iddepartement) AS 'nombre' FROM departement";
        $req=$this->database->request($sql, null);
        return $this->database->recover($req, true);

    }
}
?>