<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == "admin" && $password == "12345"){
        $_SESSION['admin'] = $username;
        header("Location: index.php");
    } else{
        $error = "Invalid login!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="login-container">
        <h2>Admin Login</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
            <p class="error"><?php if(isset($error)) echo $error; ?></p>
        </form>
    </div>
</body>
</html>