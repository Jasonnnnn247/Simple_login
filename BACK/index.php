<?php
session_start();
require 'DB.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND PASSWORD = ?");
    $stmt->execute([$username,$password]);

    if($stmt->rowCount() > 0){
        $_SESSION["user"] = $username;
        header("Location: dashboard.php");
        exit();
}else{
    $error = "Invaled Username or Password";
}}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Log In:</h1>
    <?php if (!empty($error)) echo "<p style = 'color:red'>$error</p>" 
 ?>
<form method="POST">
  <label for="fname">Username:</label><br>
  <input type="text" name="Username"><br>
  <label for="lname">Password:</label><br>
  <input type="Password" name="Password">
  <button type="">Login</button>
</form>
</body>
</html>