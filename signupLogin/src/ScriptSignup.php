<?php

require_once __DIR__ . "/../../Creud/database.php";




class SignUp {
    public $name;
    public $email;
    private $password;
    private $db;
    public function sign(){
        if($_SERVER['REQUEST_METHOD']=='POST'){
            $this->db  = Database::connection();
            $this->name = $_POST['name'];
            $this->email = $_POST['email'];
            $this->password = $_POST['password'];

            $sql = "INSERT INTO users(name,email,password) VALUES ( :name, :email, :password) ;";
            $stm = $this->db->prepare($sql);
            $stm->bindParam(":name",$this->name);
            $stm->bindParam(":email",$this->email);
            $stm->bindParam(":password",$this->password);
            $stm->execute();
            header('Location: login.php');
        }

    } 
}
$signUp = new SignUp();
$signUp->sign();
