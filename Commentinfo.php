<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "userinfo";
// Create connection
$conn = mysqli_connect($servername, $username, $password,$dbname);

// Check connection
if ($conn) {
  
echo "Connected successfully";
}

mysqli_select_db($conn,'userinfo');


$name= $_POST['name'];
$email= $_POST['email'];
$comment= $_POST['comment'];


$query= "insert into comments(Name,Email,Comments) values ('$name','$email','$comment')";

mysqli_query($conn,$query);
?>
