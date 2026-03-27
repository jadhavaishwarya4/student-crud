<?php
include 'db.php';

$fname = $_POST['fname'];
$lname = $_POST['lname'];
$roll = $_POST['roll'];
$pass = $_POST['pass'];
$contact = $_POST['contact'];

$sql = "INSERT INTO students (first_name, last_name, roll_no, password, contact)
VALUES ('$fname', '$lname', '$roll', '$pass', '$contact')";

if ($conn->query($sql)) {
    echo "Inserted Successfully";
} else {
    echo "Error";
}
?>