<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "student_management";

// Step 1: Connect to MySQL Server
$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// Step 2: Create Database if it doesn't exist
$sql = "CREATE DATABASE IF NOT EXISTS $database";

if (!$conn->query($sql)) {
    die("Database Creation Failed: " . $conn->error);
}

// Step 3: Select Database
$conn->select_db($database);

// Step 4: Create Students Table if it doesn't exist
// Step 4: Import student.sql automatically

$sqlFile = __DIR__ . "/../database/student.sql";

if (file_exists($sqlFile)) {

    $sql = file_get_contents($sqlFile);

    if (!$conn->multi_query($sql)) {
        die("SQL Import Failed: " . $conn->error);
    }

    while ($conn->more_results() && $conn->next_result()) {
        // Clear remaining results
    }
}

?>