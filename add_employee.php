<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $position = $_POST['position'];
    $salary = $_POST['salary'];

    $query = "INSERT INTO employee (name, email, phone, position, salary)
              VALUES ('$name', '$email', '$phone', '$position', '$salary')";
              
    $result = mysqli_query($conn, $query);

    if($result){
        header("Location: index.php?success=1");
        exit();
    } else {
        echo "Insert Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Employee</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="login-container">
        <h2>Add Employee</h2>
        <form method="POST">
        <input type="text" name="name" placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="phone" placeholder="Phone">
        <input type="text" name="position" placeholder="Position">
        <input type="number" name="salary" placeholder="Salary">
        <button type="submit" name="add">Add Employee</button>
        </form>
    </div>

</body>
</html>
