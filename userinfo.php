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


$user= $_POST['user'];
$email= $_POST['email'];
$mobile= $_POST['mobile'];
$community= $_POST['community'];
$comment= $_POST['comment'];


$query= "insert into userinfodata(Username,EmailId,Mobile,community,Comment) values ('$user','$email','$mobile','$community','$comment')";

mysqli_query($conn,$query);
?>
