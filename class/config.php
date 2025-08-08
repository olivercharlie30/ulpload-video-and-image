<?php

class config {

    public $host="localhost";
    public $user="root";
    public $password="";
    public $dbname = "staytuned";
    public $pdo=null;

    public function connect(){
  
     try {
        $this->pdo = new PDO("mysql:host=$this->host; dbname=$this->dbname", $this->user, $this->password);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

      //echo "connected to database.";
        return $this->pdo;

     } catch (PDOException $e) {
         die("connection failed." .$e->getMessage());
     }

    }
}

