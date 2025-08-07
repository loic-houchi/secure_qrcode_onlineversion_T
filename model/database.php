<?php

class Database {
    private $dsn, $username, $password;
    private $pdo;

    public function __construct() {
        $this->dsn = 'mysql:host=localhost;dbname=u912442376_sir';
        $this->username = 'u912442376_sir';
        $this->password = 'Houchifirma25@';
        $this->pdo = $this->chaineConnexion(); // Initialisation du PDO ici
    }

    public function chaineConnexion() {
        $pdo = new PDO($this->dsn, $this->username, $this->password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    }

    public function request($sql, $params = null) {
        $req = $this->pdo->prepare($sql);
        if ($params == null) {
            $req->execute();
        } else {
            $req->execute($params);
        }
        return $req;
    }

    public function recover($req, $one = true) {
        $datas = null;
        $req->setFetchMode(PDO::FETCH_OBJ);
        if ($one == true) {
            $datas = $req->fetch();
        } else {
            $datas = $req->fetchAll();
        }
        return $datas;
    }

    public function lastInsertId() {
        return $this->pdo->lastInsertId(); // Retourne l'ID du dernier enregistrement inséré
    }
}

?>