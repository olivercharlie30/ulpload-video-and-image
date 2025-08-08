<?php

include("config.php");

class read extends config{

public function getFileVideo(){
        try {
             $pdo = $this->connect();
             $stmt = $pdo->prepare("SELECT * FROM `file`");
             $stmt->execute();

             $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

             foreach($result as $row){

                echo "<source src=$row[video] type='video/mp4'>";
             }

        } catch (PDOException $e) {
            die("getFileVideo Failed." .$e->getMessage());
        }
    }

    

public function getFileImage(){
    try {
        $pdo = $this->connect();
        $stmt = $pdo->prepare("SELECT * FROM `file`");
        $stmt->execute();

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach($result as $row){

            echo "<img src=$row[video] alt='error image' width='300px'/>";
        }
    } catch (PDOException $e) {
        die("getFileImage Failed." .$e->getMessage());
    }
}
}