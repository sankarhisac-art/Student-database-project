<?php

include 'includes/config.php';

$id=$_POST['id'];
$name=$_POST['name'];
$age=$_POST['age'];
$department=$_POST['department'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$gender=$_POST['gender'];
$address=$_POST['address'];

$sql="UPDATE students SET

name='$name',
age='$age',
department='$department',
email='$email',
phone='$phone',
gender='$gender',
address='$address'

WHERE id=$id";

if($conn->query($sql)==TRUE){

header("Location: students.php");
exit();

}else{

echo "Error : ".$conn->error;

}

$conn->close();

?>