<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include "db.php";
$result = mysqli_query($conn, "SELECT * FROM employee");
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="styles.css">
<title>Dashboard</title>
</head>

<body>
<div class="container">

    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h2 style="margin:0;">Employee Management</h2>

        <div>
            <a href="add_employee.php" class="btn">+ Add Employee</a>
            <a href="logout.php" class="btn" style="background:#ff4b4b; color:#fff;">Logout</a>
        </div>
    </div>

    <table>
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Position</th><th>Salary</th><th>Actions</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)){ ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['phone'] ?></td>
            <td><?= $row['position'] ?></td>
            <td><?= $row['salary'] ?></td>
            <td>
                <a href="edit_employee.php?id=<?= $row['id'] ?>">✏️ Edit</a> |
                <a href="delete_employee.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this employee?');" style="color:#ff4b4b;">🗑 Delete</a>
            </td>
        </tr>
        <?php } ?>

    </table>

</div>
</body>
</html>
