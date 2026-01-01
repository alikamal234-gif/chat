<?php
require_once __DIR__ . "/../../Creud/database.php";
session_start();

class Login {

    private $db;

    public function __construct() {

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $userId = $this->checking($email, $password);

            if ($userId) {
                $_SESSION['id'] = $userId;
                header('Location: ../index.php');
                exit;
            } else {
                echo "Email ou mot de passe incorrect";
            }
        }
    }

    private function checking($email, $password) {

        if (empty($email) || empty($password)) {
            return false;
        }

        $this->db = Database::connection();

        $sql = "SELECT id, password FROM users WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && $password == $user['password']) {
            return $user['id'];
        }

        return false;
    }
}

// Exécution
new Login();
