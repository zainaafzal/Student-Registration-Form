<?php

include("db.php");

$name=$_POST['name'];

$father_name=$_POST['father_name'];

$email=$_POST['email'];

$phone=$_POST['phone'];

$gender=$_POST['gender'];

$dob=$_POST['dob'];

$address=$_POST['address'];

$course=$_POST['course'];

$query="INSERT INTO form(NAME,`FATHER NAME`,EMAIL,PHONE,GENDER,DOB,ADDRESS,COURSE)

VALUES('$name','$father_name','$email','$phone','$gender','$dob','$address','$course')";

if(mysqli_query($conn,$query))
{

echo "<script>

alert('Data Inserted Successfully');

window.location='index.php';

</script>";

}

else

{

echo mysqli_error($conn);

}

?>