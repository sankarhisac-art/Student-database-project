<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Add Student</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="css/style.css">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow p-4">

<h2 class="text-center text-primary mb-4">
Add Student
</h2>

<form action="insert.php" method="POST">

<div class="row">

<div class="col-md-6 mb-3">

<label>Name</label>

<input
type="text"
name="name"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label>Age</label>

<input
type="number"
name="age"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label>Department</label>

<input
type="text"
name="department"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label>Phone</label>

<input
type="text"
name="phone"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label>Gender</label>

<select
name="gender"
class="form-control">

<option>Male</option>
<option>Female</option>

</select>

</div>

<div class="col-12 mb-3">

<label>Address</label>

<textarea
name="address"
class="form-control"
rows="4"></textarea>

</div>

</div>

<button
class="btn btn-success"
type="submit">

Save Student

</button>

<a
href="index.php"
class="btn btn-secondary">

Home

</a>

</form>

</div>

</div>

</body>

</html>