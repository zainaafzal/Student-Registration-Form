<!DOCTYPE html>
<html>

<head>

<title>Student Registration Form</title>

<style>

body{

background:#dbeafe;
font-family:Arial;

}

.container{

width:450px;
margin:40px auto;
background:white;
padding:25px;
border-radius:10px;
box-shadow:0px 0px 15px gray;

}

h2{

text-align:center;
color:#2563eb;

}

input,textarea{

width:100%;
padding:10px;
margin-top:8px;
margin-bottom:15px;
border:1px solid #ccc;
border-radius:5px;

}

input[type=radio]{

width:auto;

}

button{

width:100%;
padding:12px;
background:#2563eb;
color:white;
font-size:18px;
border:none;
border-radius:5px;
cursor:pointer;

}

button:hover{

background:#1d4ed8;

}

</style>

</head>

<body>

<div class="container">

<h2>Student Registration Form</h2>

<form action="insert.php" method="POST">

<label>Name</label>

<input type="text" name="name" required>

<label>Father Name</label>

<input type="text" name="father_name" required>

<label>Email</label>

<input type="email" name="email" required>

<label>Phone</label>

<input type="text" name="phone" required>

<label>Gender</label><br>

<input type="radio" name="gender" value="Male"> Male

<input type="radio" name="gender" value="Female"> Female

<br><br>

<label>Date of Birth</label>

<input type="date" name="dob">

<label>Address</label>

<textarea name="address"></textarea>

<label>Course</label>

<input type="text" name="course">

<button type="submit">Register</button>

</form>

</div>

</body>

</html>