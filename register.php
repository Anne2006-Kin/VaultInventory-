<?php
include("db.php");

if(isset($_POST['register'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $conn->query("INSERT INTO users (username, password) VALUES ('$username','$password')");
    echo "Registered successfully!";
}
?>

<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button name="register">Register</button>
</form>