<?php
class Registration {
    private $conn;

    public function __construct($conn){
        $this->conn = $conn;
    }

    // Create User
    public function create($name, $email, $password, $phone){
        $password = md5($password); // simple hash
        $sql = "INSERT INTO users_registration (name,email,password,phone) VALUES ('$name','$email','$password','$phone')";
        return $this->conn->query($sql);
    }

    // Read All Users
    public function getAll(){
        $sql = "SELECT * FROM users_registration";
        return $this->conn->query($sql);
    }

    // Get User by ID
    public function getById($id){
        $sql = "SELECT * FROM users_registration WHERE id=$id";
        return $this->conn->query($sql)->fetch_assoc();
    }

    // Update User
    public function update($id,$name,$email,$phone){
        $sql = "UPDATE users_registration SET name='$name', email='$email', phone='$phone' WHERE id=$id";
        return $this->conn->query($sql);
    }

    // Delete User
    public function delete($id){
        $sql = "DELETE FROM users_registration WHERE id=$id";
        return $this->conn->query($sql);
    }
}
 

?>
