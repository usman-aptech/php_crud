<?php
include "config.php";
$id = $_GET["id"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $salary = $_POST["salary"];

    $sql = "UPDATE employees SET name='$name', email='$email', salary='$salary' WHERE id=$id";
    $conn->query($sql);
    header("Location: index.php");
}

$result = $conn->query("SELECT * FROM employees WHERE id=$id");
$row = $result->fetch_assoc();
?>

<form method="POST">
    <input type="text" name="name" value="<?= $row['name']; ?>" required>
    <input type="email" name="email" value="<?= $row['email']; ?>" required>
    <input type="number" name="salary" value="<?= $row['salary']; ?>" required>
    <button type="submit">Update Employee</button>
</form>
