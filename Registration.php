<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"/>
    <title>Registration</title>
    <link rel="stylesheet" href="style.css"/>
      <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Kaushan+Script&display=swap" rel="stylesheet">
</head>
<body>
    <style>
        body {
    background: url('Image/color16.jpg');
}
.form {
     border-radius: 100px;
    margin: 50px auto;
    width: 500px;
    height: 700px;
    padding: 30px 25px;
    background: black;
}
h1.login-title {
    color:white;
    margin: 0px auto 25px;
    font-size: 50px;
    font-weight: 300;
    text-align: center;
    font-family: 'Abril Fatface', cursive;
}
.login-input {
    font-size: 15px;
    border: 1px solid #ccc;
    padding: 10px;
    margin-bottom: 25px;
    height: 25px;
    width: calc(100% - 23px);
}
.login-input:focus {
    border-color:#6e8095;
    outline: none;
}
.login-button {
    color: #fff;
    background: #55a1ff;
    border: 0;
    outline: 0;
    width: 100%;
    height: 50px;
    font-size: 16px;
    text-align: center;
    cursor: pointer;
}
a:visited {
  text-align: center;
  color: yellow;
  background-color: transparent;
  text-decoration: none;
   font-size: 20px;
}

a:hover {
  text-align: center;
  color: red;
  background-color: transparent;
  text-decoration: underline;
   font-size: 19px;
}

h3 ,p{
    font-weight: normal;
    text-align: center;
      color:white;
font-family: 'Righteous', cursive;
font-size: 30px;
}
label{
  font-size: 20px;
    color:white;
    font-family: 'Kaushan Script', cursive;
}
    </style>

<?php
    require('db.php');
    // When form submitted, insert values into the database.
    if (isset($_REQUEST['username'])) {
        // removes backslashes
        $username = stripslashes($_REQUEST['username']);
        //escapes special characters in a string
        $username = mysqli_real_escape_string($con, $username);
        $email    = stripslashes($_REQUEST['email']);
        $email    = mysqli_real_escape_string($con, $email);
         $mobile    = stripslashes($_REQUEST['mobile']);
        $mobile    = mysqli_real_escape_string($con, $mobile);

        $address    = stripslashes($_REQUEST['address']);
        $address    = mysqli_real_escape_string($con, $address);

        $password = stripslashes($_REQUEST['password']);
        $password = stripslashes($_REQUEST['password']);
        $password = mysqli_real_escape_string($con, $password);
        $create_datetime = date("Y-m-d H:i:s");
        $query    = "INSERT into `login` (username, password, email,mobile,address, create_datetime)
                     VALUES ('$username', '" .MD5($password) . "','$email', '$mobile','$address',  '$create_datetime')";
        $result   = mysqli_query($con, $query);
        if ($result) {
            echo "<div class='form'>
                  <h3>You are registered successfully.</h3><br/>
                  <p class='link'>Click here to <a href='login.php'>Login</a></p>
                  </div>";
        } else {
            echo "<div class='form' style=' width: 500px;
    height: 400px;'>
                  <h3>Required fields are missing.</h3><br/>
                  <p class='link'>Click here to <a href='registration.php'>registration</a> again.</p>
                  </div>";
        }
    } else {
?>
    <form class="form" action="" method="post">
        <h1 class="login-title">Registration</h1>
        <label>UserName</label>
        <input type="text" class="login-input" name="username" placeholder="Username" required  style="border-radius: 20px;"/>
       <label>Email</label>
        <input type="text" class="login-input" name="email" placeholder="Email " pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"required style="border-radius: 20px;">
        <label>Password</label>
        <input type="password" class="login-input" name="password" placeholder="Password"required style="border-radius: 20px;">
        <label>Mobile</label>
        <input type="mobile" class="login-input" name="mobile" placeholder="mobile number" pattern="[0-9]{10}"  maxlength="10" required style="border-radius: 20px;">
        <label>Address</label>
        <input type="text" class="login-input" name="address" placeholder=" Address"row style="border-radius: 20px;">

        <input type="submit" name="submit" value="Register" class="login-button" style="border-radius: 20px;">
        <br>
        <br>
       <center> <a href="login.php">Click to Login</a></center>
    </form>
<?php
    }
?>
</body>
</html>
