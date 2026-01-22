<?php
class Login {
    private $conn;

    public function __construct($conn){
        $this->conn = $conn;
    }

    // Check login
    public function check($email, $password){
        $password = md5($password);
        $sql = "SELECT * FROM users_registration WHERE email='$email' AND password='$password'";
        $result = $this->conn->query($sql);
        if($result->num_rows > 0){
            return $result->fetch_assoc();
        }
        return false;
    }
}
?>
