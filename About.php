<!DOCTYPE html>
<html>
<head>
    
    <title></title>

     <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
   <link rel="stylesheet" href ="text/css" href="css/Style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lobster&family=Righteous&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Acme&display=swap" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Original+Surfer&display=swap" rel="stylesheet">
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
       <li class="nav-item active">
        <a class="nav-link" href="About.php">About</a>
      </li>
     <div class="dropdown ">
  <a class="nav-link dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="false" aria-expanded="false">
    Services
  </a>

  <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
    <a class="dropdown-item" href="roominfo.php">Rooms</a>
    <a class="dropdown-item" href="hallinfo.php">Halls</a>
  </div>
</div> 
      <li class="nav-item  ">
        <a class="nav-link" href="Booking.php">Booking</a>
      </li>
      <li class="nav-item  ">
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







    <!-- Our Team section -->
<style >
  body{
background: url('Image/color8.jpg');
  }
  .column {
  float: left;
  width: 33.3%;
  margin-bottom: 16px;
  padding: 0 8px;
}
.card {
  box-shadow: 0 10px 30px 0 ;
  margin: 8px;
background-color:  #521004;


}
/*.button {
  border: none;
  outline: 0;
  display: inline-block;
  padding: 8px;
  color: black;
  background-color: black;
  text-align: center;
  cursor: pointer;
  width: 100%;
}

.button:hover {
  background-color: black;
}*/

@media screen and (max-width: 650px) {
  .column {
    width: 100%;
    display: block;
  }
}
   
   h1{
 padding: 10px;
     font-family: 'Lobster', cursive;
   }
   h2 {
    font-family: 'Dancing Script', cursive;
    color:white;
  }
  p{
    font-family: 'Acme', sans-serif;
     color:white;
  }
</style>
<br>
<h1 style="text-align:center;" style="font-family: 'Original Surfer', cursive;" >OUR TEAM</h1 >

<div class="row">
  <div class="column">
    <div class="card">
 <img width="200" height="180" src="Image/53.jpg">     
  <div class="container" >
         <h2>Vinay Ratanshi<br> Kanani</h2>
        <p class="title">President</p>
      </div>
    </div>
  </div>

  <div class="column">
    <div class="card">
 <img width="200" height="180" src="Image/54.jpg">      <div class="container">
        <h2>Ashwin Bhagwandas Monani</h2>
        <p class="title"> Vice President</p>
      </div>
    </div>
  </div>
  
  

  <div class="column">
    <div class="card">
 <img width="200" height="180" src="Image/55.webp">    
   <div class="container">
        <h2> Hardik Maheshbhai Gokulgandhi </h2>
        <p class="title"> Minister</p>
      </div>
    </div>
  </div>

  <div class="column">
    <div class="card">
<img width="200" height="180" src="Image/57.jpg">     <div class="container">
        <h2>Lajjaben Ketanbhai Gujjria</h2>
        <p class="title">Co-Minister</p>
      </div>
    </div>
  </div>
  <div class="column">
    <div class="card">
<img width="200" height="180" src="Image/58.jpg">     <div class="container">
        <h2>Mamtaben Kunalbhai Naigandhi</h2>
        <p class="title">The Treasurer</p>
      </div>
    </div>
  </div>
  <div class="column">
    <div class="card">
 <img width="200" height="180" src="Image/56.jpg">      <div class="container">
        <h2>Dinesh Kalyanji <br>
         Asher</h2>
        <p class="title">Trustee</p>
      </div>
    </div>
  </div>
 
  <div class="column">
    <div class="card">
<img width="200" height="180" src="Image/59.webp">   <div class="container">
        <h2>Meetaben Dharmeshbhai Kanani</h2>
        <p class="title">Trustee</p>
      </div>
    </div>
  </div>
</div>
</body>
</html>
