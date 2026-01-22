<?php
session_start();
include '../config/connection.php';
include '../models/Login.php';

$login = new Login($conn);

if(isset($_POST['login'])){
    $user = $login->check($_POST['email'], $_POST['password']);
    if($user){
        $_SESSION['user'] = $user;
        header("Location: ../views/dash.php");
    } else {
        echo "Invalid Email or Password";
    }
}
?>
