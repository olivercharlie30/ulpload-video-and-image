<?php

include_once("config.php");


class insert extends config{

       public $file; 

 public function __construct($file){

        $this->file = $file;
    }

 public function uploadFile(){
        
        try {
            $pdo = $this->connect();
            $stmt = $pdo->prepare("INSERT INTO `file` (`video`) VALUES (:files)");
            $stmt->bindParam(':files', $this->file);
            $stmt->execute();
       
            echo "Uploads Successfully.";

        } catch (PDOException $e) {
            die("upload failed." .$e->getMessage());
        }
    }
}
