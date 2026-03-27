<!DOCTYPE html>
<html>
<head>
    <title>Student Form</title>
</head>
<body>

<h2>Student Registration</h2>

<form action="insert.php" method="POST">
    First Name: <input type="text" name="fname" required><br>
    Last Name: <input type="text" name="lname" required><br>
    Roll No: <input type="text" name="roll" required><br>
    Password: <input type="password" name="pass" required><br>
    Contact: <input type="text" name="contact" required><br>
    <button type="submit">Submit</button>
</form>

<a href="view.php">View Students</a>

</body>
</html>