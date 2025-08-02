<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $salary = $_POST["salary"];

    $sql = "INSERT INTO employees (name, email, salary) VALUES ('$name', '$email', '$salary')";
    $conn->query($sql);
    header("Location: index.php");
}


?>
<form method="POST" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1); width: 300px; text-align: center; margin: 50px auto;">
    <h2 style="margin-bottom: 15px; font-family: Arial, sans-serif;">Add Employee</h2>
    <input type="text" name="name" placeholder="Enter Name" required 
        style="width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; font-size: 16px;">
    <input type="email" name="email" placeholder="Enter Email" required 
        style="width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; font-size: 16px;">
    <input type="number" name="salary" placeholder="Enter Salary" required 
        style="width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; font-size: 16px;">
    <button type="submit" 
        style="width: 100%; padding: 10px; background-color: #28a745; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer;">
        Add Employee
    </button>
</form>

