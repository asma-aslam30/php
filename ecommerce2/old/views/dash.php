<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}
include '../config/connection.php';
include '../models/Register.php';
$registration = new Registration($conn);
$result = $registration->getAll();
?>

<h2>Dashboard</h2>
<table border="1">
<tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['name'] ?></td>
    <td><?= $row['email'] ?></td>
    <td><?= $row['phone'] ?></td>
    <td>
        <a href="edit_user.php?id=<?= $row['id'] ?>">Edit</a> |
        <a href="../controller/registrationcontroller.php?delete_id=<?= $row['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
    </td>
</tr>
<?php endwhile; ?>
</table>
<a href="logout.php">Logout</a>
