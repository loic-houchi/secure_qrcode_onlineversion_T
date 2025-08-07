
<?php

require_once 'database.php';
class Qrcode{

    private $database;


    public function __contruct(){
         $this->database = new Database();
    }
  
    public function create($iddocument,$donne_encodee,$date_creation){
          $sql= 'INSERT INTO qrcode(	iddocument,donne_encodee,date_creation)VALUES(?,?,?)';
          $params=array($iddocument,$donne_encodee,$date_creation);
           $this->database->request($sql,$params);
    }

    public function read($idqrcode){
        $sql= 'SELECT D.*,C.* 
            FROM qrcode as D
            LEFT JOIN document as C on D.iddocument=C.iddocument
            where D.id_releve=? 
            ';
        $params=array($idqrcode);
        $req= $this->database->request($sql,$params);
         return $this->database->recover($req,true);
        
    }

    public function readAll(){
        $sql= 'SELECT D.*,C.* 
            FROM qrcode as D
            LEFT JOIN document as C on D.iddocument=C.iddocument
            where D.id_releve';
        $req= $this->database->request($sql,null);
         return $this->database->recover($req,false);
    }


    public function update($idqrcode,$iddocument,$donne_encodee,$date_creation){
        $sql= 'UPDATE qrcode SET iddocument=?,donne_encodee=?,date_creation=?';
        $params=array($idqrcode);
      $this->database->request($sql,$params);
       
    }

    public function delete($idqrcode){
        $sql= 'DELETE FROM qrcode WHERE idqrcode=?';
        $params=array($idqrcode);
       $this->database->request($sql,$params);
       
    }

    public function qrcodeCount(){
			
        $sql = "SELECT COUNT(idqrcode) AS 'nombre' FROM qrcode";
        $req=$this->database->request($sql, null);
        return $this->database->recover($req, true);

    }
}
?>
