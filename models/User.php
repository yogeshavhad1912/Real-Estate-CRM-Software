<?php
require_once "../config/config.php";

class User {
    private $conn;

    public function __construct() {
        $this->conn = $GLOBALS['conn']; 
    }

    public function login($email, $password) {
        $pass = md5($password);

        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email=? AND password=?");
        $stmt->bind_param("ss", $email, $pass);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0){
            return $result->fetch_assoc();
        } else {
            return false;
        }
    }
}
?>
