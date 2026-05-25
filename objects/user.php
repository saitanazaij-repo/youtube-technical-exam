<?php

class User {

    private $conn;
    private $table_name = "users";


    public $id;
    public $google_id;
    public $name;
    public $email;
    public $profile_picture;

    function __construct($db){
        $this->conn = $db;
    }

    function createUser(){
        $query = "INSERT INTO 
                    " . $this->table_name . " 
                    SET 
                        google_id = :google_id,
                        name = :name,
                        email = :email,
                        profile_picture = :profile_picture
                    ";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":google_id", $this->google_id);
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":profile_picture", $this->profile_picture);

        if($stmt->execute()){
            return true;
        }
        return false;
    }

    function getUserByGoogleId($google_id){
        $query = "SELECT * FROM " . $this->table_name . " WHERE google_id = :google_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":google_id", $google_id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

?>