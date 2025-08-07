<?php

require_once 'database.php';

class Utilisateur{

    private  $database;

    public function __construct(){
        $this->database=new Database();
    }
  
    public function create($username,$password,$role,$date_inscription){
          $sql= 'INSERT INTO users(	username,password,role,date_inscription)VALUES(?,?,?,?)';
          $params=array($username,$password,$role,$date_inscription);
           $this->database->request($sql,$params);
    }

    public function lastInsertId() {
        return $this->database->lastInsertId(); // Récupère l'ID du dernier utilisateur inséré
    }

    public function read($iduser){
        $sql= 'SELECT * FROM users WHERE iduser=?';
        $params=array($iduser);
        $req= $this->database->request($sql,$params);
         return $this->database->recover($req,true);
        
    }

    public function readAll(){
        $sql= 'SELECT * FROM users';
        $req= $this->database->request($sql,null);
         return $this->database->recover($req,false);
    }

  
    public function readConnexion($username, $password) {
        $sql = "SELECT * FROM users WHERE username = ? AND password=?";
        $params = array($username,$password);
        $req = $this->database->request($sql, $params);
        return $this->database->recover($req, true);
    }

    public function readRole($role){
        $sql = "SELECT * FROM users WHERE role=?";
        $params = array($role);
        $req=$this->database->request($sql,$params);
        return $this->database->recover($req,true);
    }


	public function update($iduser,$username,$password,$role,$date_inscription){
        $sql = "UPDATE users SET username=?,password=?,role=?,date_inscription=?  WHERE iduser=?";
        $params=array($username,$password,$role,$date_inscription,$iduser);
        $this->database->request($sql,$params);
    }

    public function delete($iduser){
        $sql= 'DELETE FROM users WHERE iduser=?';
        $params=array($iduser);
       $this->database->request($sql,$params);
    }


    public function userCount(){
        $sql = "SELECT COUNT(iduser) AS 'nombre' FROM users";
        $req=$this->database->request($sql, null);
        return $this->database->recover($req, true);

    }

    public function getUserDataByWeek() {

    $sql = "SELECT COUNT(*) as count, WEEKDAY(date_inscription) as weekday
            FROM users 
            WHERE YEAR(date_inscription) = YEAR(CURDATE())
            GROUP BY weekday";
    
    $result = $this->database->request($sql, null);
    $data = $this->database->recover($result, false);
    
    // Tableau avec 7 jours (0 = lundi, 6 = dimanche)
    $userCounts = array_fill(0, 7, 0);

    foreach ($data as $row) {
        $userCounts[$row->weekday] = $row->count;
    }

    return $userCounts;
}
// Tableau d'inscriptions hebdomadaires


    public function userExists($username,$password) {
        $sql = 'SELECT COUNT(*) as count FROM users WHERE username = ? AND password=? ';
        $params = array($$username,$password);
        $req = $this->database->request($sql, $params);
        $result = $this->database->recover($req, true);
        return $result->count > 0;
    }
}
?>