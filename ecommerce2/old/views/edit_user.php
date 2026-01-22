<?php
include '../config/connection.php';
include '../models/Register.php';
$registration = new Registration($conn);
$user = $registration->getById($_GET['id']);
?>

<form method="post" action="../controller/registrationcontroller.php">
    <input type="hidden" name="id" value="<?= $user['id'] ?>">
    Name: <input type="text" name="name" value="<?= $user['name'] ?>"><br>
    Email: <input type="email" name="email" value="<?= $user['email'] ?>"><br>
    Phone: <input type="text" name="phone" value="<?= $user['phone'] ?>"><br>
    <input type="submit" name="update" value="Update">
</form>
<a href="dash.php">Back</a>
 
