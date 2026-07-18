<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">

        <a class="navbar-brand fw-bold" href="#">
            <i class="bi bi-mortarboard-fill"></i>
            Student Management System
        </a>

        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="add.php">Add Student</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="students.php">View Students</a>
                </li>

            </ul>

        </div>

    </div>
</nav>


<!-- Hero Section -->

<div class="container mt-5">

<div class="row align-items-center">

<div class="col-md-6">

<h1 class="display-4 fw-bold text-primary">
Student Management System
</h1>

<p class="lead mt-4">

Manage student information quickly and efficiently using this CRUD Application built with PHP, MySQL, Bootstrap, HTML, CSS, and JavaScript.

</p>

<a href="add.php" class="btn btn-success btn-lg mt-3">
<i class="bi bi-person-plus-fill"></i>
Add Student
</a>

<a href="students.php" class="btn btn-primary btn-lg mt-3">
<i class="bi bi-table"></i>
View Students
</a>

</div>

<div class="col-md-6 text-center">

<img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png"
class="img-fluid"
width="350">

</div>

</div>

</div>

<!-- Features -->

<div class="container mt-5">

<div class="row">

<div class="col-md-4">

<div class="card shadow p-4">

<h3><a href="add.php" style="text-decoration:none; color:black;">
    <div class="card">
        <h2>Create</h2>
        <p>Add new students into the database.</p>
    </div>
</a></h3>

<p>Add new students into the database.</p>

</div>

</div>

<div class="col-md-4">

<div class="card shadow p-4">

<h3><a href="students.php" style="text-decoration:none; color:black;">
    <div class="card">
        <h2>Read</h2>
        <p>View all student records.</p>
    </div>
</a></h3>

<p>View all student records.</p>

</div>

</div>

<div class="col-md-4">

<div class="card shadow p-4">

<h3><a href="students.php" style="text-decoration:none; color:black;">
    <div class="card">
        <h2>Update & Delete</h2>
        <p>Edit or remove student details anytime.</p>
    </div>
</a></h3>

<p>Edit or remove student details anytime.</p>

</div>

</div>

</div>

</div>

<footer class="bg-dark text-white text-center mt-5 p-3">

© 2026 Student Management System

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>