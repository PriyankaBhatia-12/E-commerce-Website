<!DOCTYPE html>
<html>
<head>
	
	<title></title>
	 <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
   <link rel="stylesheet" href ="text/css" href="css/Style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

</head>
<body>

 
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
  <a class="navbar-brand"  style="font-family:MV Boli">SHREE ANJAR BHATIYA MAHAJAN</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav ml-auto">
      <li class="nav-item ">
        <a class="nav-link" href="Home.php">Home</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="About.php">About</a>
      </li>
      <div class="dropdown ">
  <a class="nav-link dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="false" aria-expanded="false">
    Services
  </a>

  <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
    <a class="dropdown-item" href="roominfo.php" style="color:black;">Rooms</a>
    <a class="dropdown-item" href="hallinfo.php" style="color:black;">Halls</a>
  </div>
</div> 
      <li class="nav-item active ">
        <a class="nav-link" href="Booking.php">Booking</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="contact.php">Contact</a>
      </li>
    <li class="nav-item">
        <a class="nav-link" href="Review.php">Review</a>
      </li>
        <div class="dropdown ">
  <a class="nav-link dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="false" aria-expanded="false">
    
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="white" class="bi bi-person" viewBox="0 0 16 16">
  <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0Zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4Zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10Z"/>
</svg> </a>

<div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
    <a class="dropdown-item" href="logout.php">Logout</a>
  </div>
</div>
    </ul>
   
    
     <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  </div>
</nav>
<style>
body, html {
  height: 100%;
  font-family: Arial, Helvetica, sans-serif;
}

* {
  box-sizing: border-box;
}

.bg-img {
  /* The image used */
  background-image: url("Image/color7.jpg");

  min-height: 118%;
 filter: blur(2spx);
  /* Center and scale the image nicely */
  background-position: center;
  background-repeat: no-repeat;
  background-size: cover;
  position: relative;
}

.bg-text {
  background-color: rgb(0,0,0); /* Fallback color */
  background-color: rgba(0,0,0, 0.4); /* Black w/opacity/see-through */
  color: black;
  font-weight: bold;
  border: 2px solid black;
  position: absolute;
  top: 70%;
  left: 50%;
  transform: translate(-50%, -50%);
  z-index: 2;
  width: 80%;
  padding: 10px;
  text-align: center;
}

/* Add styles to the form container */
.container {
  position: absolute;
  right: 0;
  margin: 10px;
  max-width: 150px;
  padding: 2px;
  background-color: black;
}

/* Full-width input fields */
input[type=text], input[type=password] {
  width: 100%;
  padding: 0px;
  margin: 0px 0 0px 0;
  border: none;
  background: #f1f1f1;
}

input[type=text]:focus, input[type=password]:focus {
  background-color: white;
  outline: none;
}

/* Set a style for the submit button */
.btn {
  background-color: #04AA6D;
  color: white;
  padding: 16px 20px;
  border: none;
  cursor: pointer;
  width: 100%;
  opacity: 0.9;
}

.btn:hover {
  opacity: 1;
}
a:visited {
  color: Red;
}
a:hover {
  color: green;
  }
</style>
</head>
<body>

<div class="bg-img"></div>
  
    <div class="bg-text">
    <div class="py-3">
        <h1 class="text-center"  style="font-family:MV Boli"><b> Booking</b></h1>
    <div class ="w-50 m-auto">
        <form class="submit-student-form" action="submit_student_form.php" method="post" >
         <div class="form-group">
            <label>Name</label>
            <input type="text" name="user" autocomplete="off" class="form-control" required>
    </div>
     <div class="form-group">
            <label>Email-Id</label>
            <input type="text" name="email" autocomplete="off" class="form-control" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" required>
    </div>
     <div class="form-group">
            <label>Mobile</label>
            <input type="text" name="mobile" autocomplete="off" class="form-control"     pattern="[0-9]{10}" required>
    </div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<label><b>You Are A?</b></label>
<br>
<input type="radio" name="community" value="bhatiya" />Bhatiya
<input type="radio" name="community" value="other Community" /> Other Community<br>
 <label><b>Click here for payment</b></label>
          <h4> <a href="QRcode.php">Payment</a> </h4>
         
            <label>Enquiry</label>
<textarea class="form-control" name="comment"required>
</textarea>
       </div> 
    </div>
<style>
  .button{
    width: 250px;
    color: white;
    background-color: darkgreen;
  }
</style>
<button  class="button" type="submit" class="btn btn-primary" name="save_radio" value="submit" onclick="myFunction()">Submit</button>

</form>
</div>
</div>
<script>
function myFunction(href="Booking.php") {
  alert("We will check it to you soon!!");


}
</script>



<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "userinfo";
// Create connection
$conn = mysqli_connect($servername, $username, $password,$dbname);

// Check connection
if ($conn) {
  
}

mysqli_select_db($conn,'userinfo');

if(isset($_POST['save_radio']))
{
$user= $_POST['user'];
$email= $_POST['email'];
$mobile= $_POST['mobile'];
$community= $_POST['community'];
$comment= $_POST['comment'];


$query= "insert into userinfodata(Username,EmailId,Mobile,community,Comment) values ('$user','$email','$mobile','$community','$comment')";

$query_run=mysqli_query($conn,$query);
}
?>

</body>
</html>