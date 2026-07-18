<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'includes/config.php';

$name = $_POST['name'];
$age = $_POST['age'];
$department = $_POST['department'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$gender = $_POST['gender'];
$address = $_POST['address'];

$sql = "INSERT INTO students (name, age, department, email, phone, gender, address)
VALUES ('$name', '$age', '$department', '$email', '$phone', '$gender', '$address')";

if ($conn->query($sql) === TRUE) {
    header("Location: students.php");
    exit();
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>