<?php

require_once __DIR__ . "/../Creud/database.php";

class Affichage{

    private $db;
    public $result ;
    public function __construct(){
        $this->db = Database::connection();
        $sql = "SELECT * FROM users";
        $stm = $this->db->prepare($sql);
        $stm->execute();
        $this->result = $stm->fetchAll(PDO::FETCH_ASSOC);
    }
}

$affichage = new Affichage();