<?php
$conn = new mysqli("localhost","root","","thinkhub");
$message = "";

if($_SERVER['REQUEST_METHOD'] == "POST"){
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    if($conn->query("INSERT INTO admin (username,password) VALUES ('$username','$password')")){
        $message = "Admin Registered Successfully!";
    } else {
        $message = "Error: ".$conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Registration</title>
</head>
<body>
<h2>Register Admin</h2>
<form method="POST">
    Username: <input type="text" name="username" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <input type="submit" value="Register">
</form>
<p><?php echo $message; ?></p>
<a href="login.php">Already have an account? Login</a>
</body>
</html>