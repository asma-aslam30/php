<?php
include '../config/connection.php';
include '../models/Register.php';

$registration = new Registration($conn);

// Register
if(isset($_POST['register'])){
    $registration->create($_POST['name'],$_POST['email'],$_POST['password'],$_POST['phone']);
    header("Location: ../views/log.php");
}

// Update
if(isset($_POST['update'])){
    $registration->update($_POST['id'],$_POST['name'],$_POST['email'],$_POST['phone']);
    header("Location: ../views/dash.php");
}

// Delete
if(isset($_GET['delete_id'])){
    $registration->delete($_GET['delete_id']);
    header("Location: ../views/dash.php");
}


if(isset($_POST['update'])){
    $id = $_POST['id'];   // ye blank na ho
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $result = $registration->update($id,$name,$email,$phone);
    if($result){
        header("Location: ../views/dash.php");
        exit;
    } else {
        echo "Update failed!";
    }
}

?>


