<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"/>
    <title></title>
    <link rel="stylesheet" href="style.css"/>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Abril+Fatface&family=Lobster&family=Righteous&display=swap" rel="stylesheet">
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
    height: 500px;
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
/*new registration, forget password*/

a:visited {
  text-align: center;
  color: yellow;
  background-color: transparent;
   font-size: 20px;
}

a:hover {
  text-align: center;
  color: red;
  background-color: transparent;
   font-size: 15px;
}
h3 {
   
      color:white;
    margin: 0px auto 25px;
    font-size: 40px;
    font-weight: 300;
    text-align: center;
    font-family: 'Abril Fatface', cursive;
}
p{
        color:white;
    margin: 0px auto 25px;
    font-size: 20px;
    font-weight: 300;
    text-align: center;
    font-family: 'Abril Fatface', cursive;
}
label{
  font-size: 20px;
    color:white;
    font-family: 'Kaushan Script', cursive;
}
    </style>


<?php
    require('db.php');
    session_start();
    // When form submitted, check and create user session.
    if (isset($_POST['username'])) {
        $username = stripslashes($_REQUEST['username']);    // removes backslashes
        $username = mysqli_real_escape_string($con, $username);
        $password = stripslashes($_REQUEST['password']);
        $password = mysqli_real_escape_string($con, $password);
        // Check user is exist in the database
        $query    = "SELECT * FROM `login` WHERE username='$username'
                     AND password='".md5($password)."'";
        $result = mysqli_query($con, $query) or die(mysql_error());
        $rows = mysqli_num_rows($result);
        if ($rows == 1) {
            $_SESSION['username'] = $username;
            // Redirect to user dashboard page
            header("Location: Home.php");
        } else {
            echo "<div class='form'>
                  <h3>Incorrect Username/password.</h3><br/>
                <p> Click here to <a href='login.php'>Login</a> again.</p>
                  </div>";
        }
    } else {
?>
    <form class="form" method="post" name="login">
        <h1 class="login-title">Login</h1>
        <br>
        <br>
        <label>UserName</label>
        <input type="text" class="login-input" name="username" placeholder="Username" autofocus="true"style="border-radius: 20px;"/>
       <label>Password</label>
        <input type="password" class="login-input" name="password" placeholder="Password" style="border-radius: 20px;" />
        <br>
        <br>
        <input type="submit" value="Login" name="submit" class="login-button" style="border-radius: 20px;"/>
        <br>
        <br>
        <center><a href="registration.php">New Registration</a></center><br>
        <center><a href="forgotpassword.php">Forgot Password</a></center><br>



  </form>
<?php
    }
?>
</body>
</html>