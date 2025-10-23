<!DOCTYPE html>
<html>
<head>
	
	<title></title>
  <style >
  .column {
  float: left;
  width: 70%;
  margin-top: 20px;

}
.card {
  width: 90%;
  height:50%;
}
.container {
  border-radius: 50px;
  background-color: #521004;
}

h1{
  color: black;
  font-family:Forte;
      font-weight: bold;

}
h3,
h4,
p{
  font-family:Bahnschrift ;
  font-size: 20px;
  color: ghostwhite;
}
.splitscreen {
  display: flex;
}

.splitscreen .left,
.splitscreen .right {
  flex: 1;
}

  </style>
	 <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
   <link rel="stylesheet" href ="text/css" href="css/Style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Shrikhand&display=swap" rel="stylesheet">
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
  <div class="dropdown active">
  <a class="nav-link dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="false" aria-expanded="false">
   Services
  </a>

  <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
    <a class="dropdown-item" href="roominfo.php">Rooms</a>
    <a class="dropdown-item" href="hallinfo.php">Halls</a>
  </div>
</div>   
      </li> 
       <li class="nav-item">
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
  </div>
</nav>
  
 <style >
  .circle {
  width: 100%;
  height: 100%;
  border-radius: 100px;
  background-color: #521004;
}
.row:after {
  content: "";
  display: table;
  clear: both;
</style>
<style >
  h1{
   color:black ;
    padding: 10px; 
  }
</style>
<style>
i {
  position: relative;
  display: block;
  width: 700px;
  height: 300px;
  overflow: hidden;
  border-radius: 5px;
border-width: 5px;
border-color: black;
  border-style: solid;

}

i:before, i:after {
  content: '⥪';
  position: absolute;
  top: 50%;
  left: 1rem;
  z-index: 2;
  width: 2rem;
  height: 2rem;
  background: dodgerblue;
  color: white;
  border-radius: 50%;
  display: flex;
  justify-content: center;
  align-items: center;
  pointer-events: none;
}

i:after {
  content: '⥭';
  left: auto;
  right: 1rem;
}

/* I haven't found a way for IE and Edge to let me style inputs that way */
input {
  appearance: none;
  -ms-appearance: none;
  -webkit-appearance: none;
  display: block;
  width: 100%;
  height: 100%;
  position: absolute;
  top: 0;
  left: 0;
  border-radius: 5px;
  background-repeat: no-repeat;
  background-size: cover;
  background-position: center;
  transform: translateX(100%);
  transition: transform ease-in-out 400ms;
  z-index: 1;
}

input:focus {
  outline: none;
}

input:after {
  content: attr(title);
  position: absolute;
  top: 1rem;
  left: 1rem;
  background-color: rgba(0,0,0,0.4);
  color: white;
  font-size: 1rem;
  border-radius: 5px;
}

input:not(checked):before {
  content: '';
  position: absolute;
  width: 2rem;
  height: 2rem;
  border-radius: 50%;
  top: 50%;
  left: calc(-100% + 1rem);
}

input:checked:before {
  display: none;
  left: 1rem;
}

input:checked {
  transform: translateX(0);
  pointer-event: none;
  z-index: 0;
  box-shadow: -5px 10px 20px -15px rgba(0,0,0,1);
}

input:checked + input:before {
  left: -3rem;
}

input:checked + input ~ input:before {
  display: none;
}
</style>
<h1 > 
<center><u>Hall Details</u></center></h1>
 <div class="splitscreen">
<div class="row">
    <div class="left">
  <div class="column">
    <div class="card">
     

      <img src="Image/14.png" alt="room 1" style="width:115%" style="height:50px; "  >
     </div>
  </div>
</div>
  </div>
<div class="container">
  <div class="right">
      <div class="circle">
        <center><h2 style="color:white;" ><br><br>Ground Floor Hall</h2>
        <h4>₹25000</h4>
        <p>Size: 45 x 100 ft</p>
<p>Capacity: Max person 1500</p>
<button type="button" ><a href="Booking.php"> Enquire for Ground Floor Hall!</a></button></center>

</div>
</div>

  </div>
</div>
<br>
<h2 style="color:black" style="font-size:20%;"><center> Ground Floor Hall Images</center></h2>
<br>
<center><i>
  <input checked type="radio" name="s" style="background-image: url('Image/14.png');" >
  <input type="radio" name="s" style="background-image: url('Image/13.png');">
  <input type="radio" name="s" style="background-image: url('Image/41.png');" >
  <input type="radio" name="s" style="background-image: url('Image/42.png');" >
</i> </center>
<br>
 <div class="splitscreen">
<div class="row">
      <div class="left">
  <div class="column">
    <div class="card">
      <img src="Image/40.png" alt="room 2" style="width:115%" style="height:200px">
     </div>
    </div>
  </div>
</div>

<div class="container">
    <div class="right">

      <div class="circle">
       <center> <h3 style="color:white;" ><br>
        <br>First Floor Hall</h3>
       <h4>₹20000</h4>
        <p>Size:45 x 50 ft</p>
<p>Capacity: Max person 1000</p>
<button type="button" ><a href="Booking.php"> Enquire for First Floor Hall!</a></button></center>

 </div>
   </div>
</div>
</div>
<br>
<br>
<h2 style="color:black" ><center>First Floor Hall Images</center></h2>
<br>
<center><i>
  <input checked type="radio" name="s" style="background-image: url('Image/4.png');" >
  <input type="radio" name="s" style="background-image: url('Image/16.png');" >
  <input type="radio" name="s" style="background-image: url('Image/31.png');" >
  <input type="radio" name="s" style="background-image: url('Image/40.png');" >
</i> </center>
 <style>
      body {
background:url('Image/color11.jpg');
      }
      .box {
        width: 20%;
        height: 20%;
      }
      .image {
       width: 230px; 
            height: 150px;  
      }
img{
   width: 100%; 
   height: 500%; 
}
.hover-img {
  background-color:black;
  display: inline-block;
  margin: 8px;
  max-width: 320px;
  min-width: 240px;
  overflow: hidden;
  position: relative;
  text-align: center;
  width: 100%;
}

.hover-img * {
  box-sizing: border-box;
  transition: all 0.45s ease;
}

.hover-img::before,
.hover-img::after {
  background-color: #521004;
  border-top: 32px solid rgba(0, 0, 0, 0.5);
  border-bottom: 32px solid rgba(0, 0, 0, 0.5);
  position: absolute;
  top: 0;
  bottom: 0;
  left: 0;
  right: 0;
  content: '';
  transition: all 0.3s ease;
  z-index: 1;
  opacity: 0;
  transform: scaleY(2);
}

.hover-img img {
  vertical-align: top;
  max-width: 100%;
  backface-visibility: hidden;
}

.hover-img figcaption {
  position: absolute;
  top: 0;
  bottom: 0;
  left: 0;
  right: 0;
  align-items: center;
  z-index: 1;
  display: flex;
  flex-direction: column;
  justify-content: center;
  line-height: 1.1em;
  opacity: 0;
  z-index: 2;
  transition-delay: 0.1s;
  font-size: 24px;
  font-family: sans-serif;
  font-weight: 400;
  letter-spacing: 1px;
  text-transform: uppercase;
}

.hover-img:hover::before,
.hover-img:hover::after {
  transform: scale(1);
  opacity: 10;
}

.hover-img:hover > img {
  opacity: 0.7;
}

.hover-img:hover figcaption {
  opacity: 1;
}
h2,h3{
  color: black;
  font-family: 'Shrikhand', cursive;
}
h3{
  color: black;
  text-align: center;
 
    </style>  
 
  <!-- Adding scripts to use bootstrap -->
  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
      integrity=
"sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN"
      crossorigin="anonymous">
  </script>
  <script src=
"https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"
      integrity=
"sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q"
      crossorigin="anonymous">
  </script>
  <script src=
"https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"
      integrity=
"sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl"
      crossorigin="anonymous">
  </script>
</body>
</html>