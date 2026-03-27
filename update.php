<?php
include 'db.php';

$id = $_GET['id'];

if(isset($_POST['update'])) {
    $contact = $_POST['contact'];
    $conn->query("UPDATE students SET contact='$contact' WHERE id=$id");
    header("Location: view.php");
}
?>

<form method="POST">
New Contact: <input type="text" name="contact">
<button name="update">Update</button>
</form>