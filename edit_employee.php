<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include "db.php";

$id = $_GET['id'];

// Fetch employee details
$result = mysqli_query($conn, "SELECT * FROM employee WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $position = $_POST['position'];
    $salary = $_POST['salary'];

    mysqli_query($conn, "UPDATE employee SET 
        name='$name', email='$email', phone='$phone', position='$position', salary='$salary'
        WHERE id=$id");

    header("Location: index.php?updated=1");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Employee</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="login-container">
        <h2>Edit Employee</h2>

        <form method="POST">
            <input type="text" name="name" value="<?= $row['name'] ?>" required>
            <input type="email" name="email" value="<?= $row['email'] ?>" required>
            <input type="text" name="phone" value="<?= $row['phone'] ?>">
            <input type="text" name="position" value="<?= $row['position'] ?>">
            <input type="number" name="salary" value="<?= $row['salary'] ?>">
            <button type="submit" name="update">Update</button>
        </form>
    </div>

</body>
</html>
