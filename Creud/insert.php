<?php
require_once "Creud/database.php";

class Insert {
    private $db;
    public function __construct() {
        $this->db = Database::connection();
    }

    public function insertMessage($user_id, $message) {
        $sql = "INSERT INTO message (id_user, message, send_at)
                VALUES (:id, :msg, NOW())";
        $stm = $this->db->prepare($sql);
        $stm->execute([
            ':id' => $user_id,
            ':msg' => $message
        ]);
    }
}

class Select {
    private $db;
    public function __construct() {
        $this->db = Database::connection();
    }

    public function SelectMessage() {
        $sql = "SELECT
            m.id_user AS sender_id,
            m.message AS message_text,
            m.send_at,
            u.name AS user_name
        FROM message m
        JOIN users u ON m.id_user = u.id
        ORDER BY m.send_at ASC";
        $stm = $this->db->prepare($sql);
        $stm->execute();
        return $stm->fetchAll(PDO::FETCH_ASSOC);
    }
}

class Info {
    public $result;
    private $db;

    public function __construct($id) {
        $this->db = Database::connection();
        $sql = "SELECT * FROM users WHERE id = :id";
        $stm = $this->db->prepare($sql);
        $stm->execute([':id' => $id]);
        $this->result = $stm->fetch(PDO::FETCH_ASSOC);
    }
}
