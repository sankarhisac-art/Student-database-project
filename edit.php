<?php
include 'includes/config.php';

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM students WHERE id=$id");

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Student</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow p-4">

<h2 class="text-center text-warning">Edit Student</h2>

<form action="update.php" method="POST">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<div class="mb-3">

<label>Name</label>

<input
type="text"
name="name"
class="form-control"
value="<?php echo $row['name']; ?>"
required>

</div>

<div class="mb-3">

<label>Age</label>

<input
type="number"
name="age"
class="form-control"
value="<?php echo $row['age']; ?>"
required>

</div>

<div class="mb-3">

<label>Department</label>

<input
type="text"
name="department"
class="form-control"
value="<?php echo $row['department']; ?>"
required>

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
value="<?php echo $row['email']; ?>"
required>

</div>

<div class="mb-3">

<label>Phone</label>

<input
type="text"
name="phone"
class="form-control"
value="<?php echo $row['phone']; ?>"
required>

</div>

<div class="mb-3">

<label>Gender</label>

<select name="gender" class="form-control">

<option <?php if($row['gender']=="Male") echo "selected"; ?>>
Male
</option>

<option <?php if($row['gender']=="Female") echo "selected"; ?>>
Female
</option>

</select>

</div>

<div class="mb-3">

<label>Address</label>

<textarea
name="address"
class="form-control"><?php echo $row['address']; ?></textarea>

</div>

<button class="btn btn-warning">
Update Student
</button>

<a href="students.php" class="btn btn-secondary">
Back
</a>

</form>

</div>

</div>

</body>
</html>