<!DOCTYPE html>
<html>
<head>
    
    <title></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lobster&display=swap" rel="stylesheet">
    <!-- CSS Section -->
    <style >
      body{
       background-color: #FAEDCD;
       
}
      .header{
  width: 1100px;
  height: 0px;
  margin: center;
      }

      .text-block {
  position: center;
  bottom: 20px;
  right: 20px;
  color: #FAEDCD;
  padding-left: 20px;
  padding-right: 20px;

}

@media screen and (max-width: 650px) {
  .column {
    width: 100%;
    display: block;
  }
}
h2{
  font-family: 'Lobster', cursive;
}

    </style>
     <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
   <link rel="stylesheet" href ="text/css" href="css/Style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lobster&family=Righteous&display=swap" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Permanent+Marker&display=swap" rel="stylesheet">
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Carter+One&display=swap" rel="stylesheet">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Caveat&display=swap" rel="stylesheet">
<script type="text/javascript">

  function loadContent(selector){
    $("#loadOnClick").html($(selector).html());
  };

  
  $(document).ready(function(){
    
    loadContent("#userGuide");
    
    });
</script>
<style>
div.container11 {
    width: 100%;
    
}
section.container1{
  display: -webkit-flex; /* Safari */
  display: flex;
}

.displayInline{
  -webkit-flex: 1;  /* Safari 6.1+ */
    -ms-flex: 1;  /* IE 10 */    
    flex: auto;
}



nav {
  border-right: 2px solid gray;
}

nav ul {
    list-style-type: none;
    padding-top: 5px;
}
   
nav ul a {
    text-decoration: none;
  line-height: 30px;
}

div#loadOnClick {
  float: right;
}

 .displayOnClick{
  display: none;
 }
</style>
</head>
<body >

 <!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
  <a class="navbar-brand"  style="font-family:MV Boli">SHREE ANJAR BHATIYA MAHAJAN</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav ml-auto">
      <li class="nav-item active  ">
        <a class="nav-link" href="Home.php">Home </a>
      </li>
       <li class="nav-item">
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



    <!-- Wrapper for slides -->
   <div id="demo" class="carousel slide" data-ride="carousel">
  <ul class="carousel-indicators">
    <li data-target="#demo" data-slide-to="0" class="active"></li>
    <li data-target="#demo" data-slide-to="1"></li>
    <li data-target="#demo" data-slide-to="2"></li>
  </ul>
  <div class="carousel-inner" >
    <div class="carousel-item active">
      <img src="Image/10.png" alt="Los Angeles" width="100%" height="400vh">
      <div class="carousel-caption">
         <center><b><h2 style="color: black;">Shree Anjar Bhatiya Mahajan</h2></b>
      <h3 style="color: black;">Welcome</h3></center>
      </div>   
    </div>
    <div class="carousel-item">
      <img src="Image/5.png" alt="Chicago" width="100%" height="400vh">
      <div class="carousel-caption">
         <center><b><h2 style="color: black;">Shree Anjar Bhatiya Mahajan</h2></b>
      <h3 style="color: black;">Welcome</h3></center>
      </div>   
    </div>
    <div class="carousel-item">
      <img src="Image/36.png" alt="New York" width="100%" height="400vh">
      <div class="carousel-caption">
        <style >
          h3{
            font-family: 'Permanent Marker', cursive;
          }
        </style>
         <center><b><h2 style="color: black;">Shree Anjar Bhatiya Mahajan</h2></b>
      <h3 style="color: black"  >Welcome</h3></center>
      </div>   
    </div>
  </div>
<a class="carousel-control-prev" href="#demo" data-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </a>
  <a class="carousel-control-next" href="#demo" data-slide="next">
    <span class="carousel-control-next-icon"></span>
  </a>
</div>
<!-- Information section -->
<style >
  .about-section {
  padding: 50px;
  text-align: center;
background:url('Image/color2.jpg');
}

h1,h2,p{
  color:black;
  font-family: 'Lobster', cursive;
font-family: 'Righteous', cursive;
}

img{
  border-radius: 8px;


}

</style>

        <!-- Page Content -->
        
            <script>
              $(document).ready(function () {
  var trigger = $('.hamburger'),
      overlay = $('.overlay'),
     isClosed = false;

    trigger.click(function () {
      hamburger_cross();      
    });

    function hamburger_cross() {

      if (isClosed == true) {          
        overlay.hide();
        trigger.removeClass('is-open');
        trigger.addClass('is-closed');
        isClosed = false;
      } else {   
        overlay.show();
        trigger.removeClass('is-closed');
        trigger.addClass('is-open');
        isClosed = true;
      }
  }
  
  $('[data-toggle="offcanvas"]').click(function () {
        $('#wrapper').toggleClass('toggled');
  });  
});
            </script>
            <style>
              body,
html { height: 100%;}
.nav .open > a, 
.nav .open > a:hover, 
.nav .open > a:focus {background-color: transparent;}

/*-------------------------------*/
/*           Wrappers            */
/*-------------------------------*/

#wrapper {
    padding-left: 0;
    -webkit-transition: all 0.5s ease;
    -moz-transition: all 0.5s ease;
    -o-transition: all 0.5s ease;
    transition: all 0.5s ease;
}

#wrapper.toggled {
    padding-left: 150px;
}

#sidebar-wrapper {
    z-index: 1000;
    left: 220px;
    width: 0;
    height: 100%;
    margin-left: -220px;
/*    overflow-y: auto;*/
    overflow-x: auto;
    background:darkred;
    -webkit-transition: all 0.5s ease;
    -moz-transition: all 0.5s ease;
    -o-transition: all 0.5s ease;
    transition: all 0.5s ease;
}

#sidebar-wrapper::-webkit-scrollbar {
  display: none;
}

#wrapper.toggled #sidebar-wrapper {
    width: 150px;
}

#page-content-wrapper {
    width: 100%;
    padding-top: 70px;
}

#wrapper.toggled #page-content-wrapper {
    position: absolute;
    margin-right: -220px;
}

/*-------------------------------*/
/*     Sidebar nav styles        */
/*-------------------------------*/
.navbar {
  padding: 0;
}

.sidebar-nav {
    position: absolute;
    top: 0;
    width: 220px;
    margin: 0;
    padding: 0;
    list-style: none;
}

.sidebar-nav li {
    position: relative; 
    line-height: 20px;
    display: inline-block;
    width: 100%;
}

.sidebar-nav li:before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    z-index: -1;
    height: 100%;
    width: 3px;
    background-color: #1c1c1c;
    -webkit-transition: width .2s ease-in;
      -moz-transition:  width .2s ease-in;
       -ms-transition:  width .2s ease-in;
            transition: width .2s ease-in;

}
.sidebar-nav li:hover{
  background: skyblue !important;
  border-radius: 10px;
  margin-left: 10px;
  margin-right: 10px;
}
.sidebar-nav li:hover:before,
.sidebar-nav li.open:hover:before {
    width: 100%;
    -webkit-transition: width .2s ease-in;
      -moz-transition:  width .2s ease-in;
       -ms-transition:  width .2s ease-in;
            transition: width .2s ease-in;

}

.sidebar-nav li a {
    display: block;
    color: #ddd;
    text-decoration: none;
    padding: 10px 15px 10px 30px;    
}

.sidebar-nav li a:hover,
.sidebar-nav li a:active,
.sidebar-nav li a:focus,
.sidebar-nav li.open a:hover,
.sidebar-nav li.open a:active,
.sidebar-nav li.open a:focus{
    color: #fff;
    text-decoration: none;
    background-color: transparent;
}
.sidebar-header {
    text-align: center;
    font-size: 20px;
    position: relative;
    width: 100%;
    display: inline-block;
}
.sidebar-brand {
    height: 65px;
    position: relative;
    background:#212531;
    background: linear-gradient(to right bottom, #2f3441 50%, #212531 50%);
   padding-top: 1em;
}
.sidebar-brand a {
    color: #ddd;
}
.sidebar-brand a:hover {
    color: #fff;
    text-decoration: none;
}
.dropdown-header {
    text-align: center;
    font-size: 1em;
    color: #ddd;
    background:#212531;
    background: linear-gradient(to right bottom, #2f3441 50%, #212531 50%);
}
.sidebar-nav .dropdown-menu {
    position: relative;
    width: 100%;
    padding: 0;
    margin: 0;
    border-radius: 0;
    border: none;
    background-color: #222;
    box-shadow: none;
}
.dropdown-menu.show {
    top: 0;
}
/*Fontawesome icons*/
.nav.sidebar-nav li a::before {
    font-family: fontawesome;
    content: "\f12e";
    vertical-align: baseline;
    display: inline-block;
    padding-right: 5px;
}
a[href*="#History"]::before {
  content: "\f015" !important;
}
a[href*="#Images"]::before {
  content: "\f129" !important;
}
a[href*="#video"]::before {
  content: "\f073" !important;
}

/*-------------------------------*/
/*       Hamburger-Cross         */
/*-------------------------------*/

.hamburger {
  position: fixed;
  top: 20px;  
  z-index: 999;
  display: block;
  width: 32px;
  height: 32px;
  margin-left: 15px;
  background: transparent;
  border: none;
}
.hamburger:hover,
.hamburger:focus,
.hamburger:active {
  outline: none;
}
.hamburger.is-closed:before {
  content: '';
  display: block;
  width: 70px;
  font-size: 10px;
  color: white;

  line-height: 20spx;
  text-align: center;
  opacity: 0;
  -webkit-transform: translate3d(0,0,0);
  -webkit-transition: all .35s ease-in-out;
}
.hamburger.is-closed:hover:before {
  opacity: 1;
  display: block;
  -webkit-transform: translate3d(-100px,0,0);
  -webkit-transition: all .35s ease-in-out;
}

.hamburger.is-closed .hamb-top,
.hamburger.is-closed .hamb-middle,
.hamburger.is-closed .hamb-bottom,
.hamburger.is-open .hamb-top,
.hamburger.is-open .hamb-middle,
.hamburger.is-open .hamb-bottom {
  position: absolute;
  left: 0;
  height: 4px;
  width: 100%;
}
.hamburger.is-closed .hamb-top,
.hamburger.is-closed .hamb-middle,
.hamburger.is-closed .hamb-bottom {
  background-color: #1a1a1a;
}
.hamburger.is-closed .hamb-top { 
  top: 5px; 
  -webkit-transition: all .35s ease-in-out;
}
.hamburger.is-closed .hamb-middle {
  top: 50%;
  margin-top: -2px;
}
.hamburger.is-closed .hamb-bottom {
  bottom: 5px;  
  -webkit-transition: all .35s ease-in-out;
}

.hamburger.is-closed:hover .hamb-top {
  top: 0;
  -webkit-transition: all .35s ease-in-out;
}
.hamburger.is-closed:hover .hamb-bottom {
  bottom: 0;
  -webkit-transition: all .35s ease-in-out;
}
.hamburger.is-open .hamb-top,
.hamburger.is-open .hamb-middle,
.hamburger.is-open .hamb-bottom {
  background-color: #1a1a1a;
}
.hamburger.is-open .hamb-top,
.hamburger.is-open .hamb-bottom {
  top: 50%;
  margin-top: -2px;  
}
.hamburger.is-open .hamb-top { 
  -webkit-transform: rotate(45deg);
  -webkit-transition: -webkit-transform .2s cubic-bezier(.73,1,.28,.08);
}
.hamburger.is-open .hamb-middle { display: none; }
.hamburger.is-open .hamb-bottom {
  -webkit-transform: rotate(-45deg);
  -webkit-transition: -webkit-transform .2s cubic-bezier(.73,1,.28,.08);
}
.hamburger.is-open:before {
  content: '';
  display: block;
  width: 100px;
  font-size: 14px;
  color: #fff;
  line-height: 32px;
  text-align: center;
  opacity: 0;
  -webkit-transform: translate3d(0,0,0);
  -webkit-transition: all .35s ease-in-out;
}
.hamburger.is-open:hover:before {
  opacity: 1;
  display: block;
  -webkit-transform: translate3d(-100px,0,0);
  -webkit-transition: all .35s ease-in-out;
}

/*-------------------------------*/
/*            Overlay            */
/*-------------------------------*/


            </style>
<!-- About Section -->
<div class="about-section">
<section class ="my-1">
    <div class="py-1">
        <h1 class="text-center"> About Us</h1>
    </div>
    <br><br>
           <div class ="container-fluid">

<div class="row">
    <div class ="col-lg-6 col-md-6 col-12">
        <img src="Image/5.png"  width="500" height="250"class="img-fluid" border-radius="25px"  style="
box-shadow: 5px 5px 15px black;" abouting>
    </div>

    <div class ="col-lg-6 col-md-6 col-12">
    <h2 class="display-4"> Shree Anjar Bhatiya Mahajan </h2>
    <p class="py-3" style="font-size:20px">Shree Anjar Bhatiya Mahajan is a Bhatiya Community Hall
   Located in Anjar(Kutchh), Behind telephone exchange,Beside townhall,Bus Station Road.
    It is a best place to organise an occasion and enjoy the best days of your lif</p>
    </div>

  <br>
 <br>

<div id="wrapper">
   <div class="overlay"></div>
    
        <!-- Sidebar -->
    <nav class="navbar navbar-inverse fixed-top" id="sidebar-wrapper" role="navigation">
     <ul class="nav sidebar-nav">
  <nav class="displayInLine" style="width: 20%; float: left;">
    <ul><br>
      <br>
      <br>
    <li><h5><a href="#History" class="quickLinks" onclick='loadContent("#History")' style="color:yellow;">History</a></h5></li>
    <br>
   <li><h5><a href="#Images" class="quickLinks" onclick='loadContent("#Images")' style="color:yellow">Images</a></h5></li>
   <br>
   <li><h5><a href="#video" class="quickLinks" onclick='loadContent("#video")' style="color:yellow"><b>Videos</b></a></h5></li> 

</ul>
</nav>
<div id="page-content-wrapper">
            <button type="button" class="hamburger animated fadeInLeft is-closed"   style="background-color:white;"data-toggle="offcanvas">
                <span class="hamb-top"></span>
          <span class="hamb-middle"></span>
        <span class="hamb-bottom"></span>
            </button>
    </ul>
  </nav>

  <div class="displayInLine" id="loadOnClick" style="width:75%; float: right;">
  </div>
</div>
       <br>
       <br>

  <div id="History" class="displayOnClick">
      <h3 style=" color: brown;
  font-family: 'Carter One', cursive;"><u>History</u></h3>
<br><br>
      <b><h4 style="color:red; font-family: 'Caveat', cursive;">*Some interesting facts about Bhatia history:*<br><br><br>

1. Bhatti Rajputs were the rulers of Jaisalmer, who resisted the advent of Topi ka, Rakshas Allauddin Khilji when came to Bharat! The Rajput Maharaja had 5 sons - Jessa, Rai, Nawal, Jodha and Veera, who led the different divisions of their army, and we learn that they resisted the foreigners so valiantly, that though their heads were chopped off, their bodies continued to contain the advancing forces for three days! They were later known as Panchlothias (5 bold & brave bodies of young Rajput lads).<br><br>

2. The Bhatias are originally Yaduvanshi Sama dynasty of Bhatti Rajputs from Jaisalmer. In 1316 AD, about 2,000 Bhatia families migrated to Sindh & Punjab.<br><br>

3. In the 14 century, the Bhatias were agriculturists & fishermen in Sindh! Vallabhacharya made them Vaishnavs & vegetarians. They began to wear Janoi-thread.<br><br>

4. Around 1350 AD, some Bhatia families migrated to Kutch from Sindh. Here they settled down in Tera, Vinjan & Kothara towns of Abhdasa Taluka of Kutch.<br><br>

5. In the 16th century, the Bhatias spread from Abhdasa Taluka to some newly founded Kutch cities of Mandvi, Mundra & Anjar and further South into Saurashtra. They became active traders with a wide network.<br><br>

6. When the Maharaja of Kutch Khengarji founded Mandvi city in 1581,he invited a strong Sindhi merchant Bhatia Topan to Mandvi to develop trade & shipping thru this city.<br><br>

7. In the 16 century, Nagarsheth Bhatia Topan & his castes traders made Mandvi Kutch a major port of western India in middle ages. He built and developed the Topan Lake.<br><br>

8. Nagarsheth Bhatia Topan built the grand Lakshminarayan Temple at Mandvi Kutch in 1607 AD. The, Temple is adorned with fine sculpture & stone carvings.<br><br>

9. Kutchi Bhatias, whose surname is Toprani, are descendants of the 16th century Mandvi Kutch Nagarsheth Topan Bhatia.<br><br>

10. In the 18th century, Madhavji Sheth started his Paper Business in Jamnagar, with his son Topan's name in 1703 AD. Today, it continues to flourish as Topan Madhavji Kagdi, even after 315 years.<br><br>

11. In the mid 19th century, Sheth Gokuldas Tejpal Bhatia of Kothara, Kutch settled down in Mumbai, and was one of richest merchants of India. He built the GT Hospital opposite Mahatma Phule Market.<br><br>

12. Gujarati merchants had close relationships with Zanzibar in East Africa for centuries together. Kutchi Bhatia & Khoja merchanrs played a major role in the development of the Zanzibar economy in the 19th century.<br><br>

13. In the mid 19th century, the Zanzibar ruler from Muscat, now Oman Sultan Sayyid Said, encouraged Gujarati & especially Kutchi Bhatias to settle down in Zanzibar.<br><br>

14. In the 19 century, Bhatia Jeram Shivji was one of biggest slave merchants of the world at Zanzibar. When slavery was abolished, he freed stock of 10,000 slaves.<br><br>

15. In the 18th & 19th centuries, Gujarati merchant communities Parsi, Bhatia, Vanik, Lohana, Meman, Khoja & Vora contributed in developing newly founded Mumbai and Karachi.<br><br>

16. 241 years ago, in 1780 AD the population of Mumbai was 47,170 - of this, Gujarati Brahmin community was 177, Vanik was 1637, Bhatia was 290, Surati Patel was 39 & Parsi was 3,087.<br><br>

17. In 1840, the Karachi population was 13,850. Of this, Hindus were 9,000, Muslims 4,850. Brahmins 900, Sindhis & Kutchi Bhatias 600, Khatris 1,400, Khojas & Memons 250.<br><br>

18. In the 18th & 19th centuries, Bhatia merchants of Kutch Gujarat were financial advisers to the Sultans of Muscat & Oman, who were also Sultans of East Africa.<br><br>

19. The 20th century Bhatia philanthropist Khimji Ramdas Thakarshi of Mandvi Kutch was the business tycoon of Muscat, now Oman.</b><br><br>




</h4>
 </div>
 <br>
 <br>
 <div id="Images" class="displayOnClick">
      <h3 style=" color: brown;
  font-family: 'Carter One', cursive;"><u>Images</u></h3>
 
   <style >
   .box {
        width: 30%;
        height: 30%;
      }
      .image {
       width: 230px; 
            height: 150px;  
      }

.hover-img {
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
  transition: all 0.45s ease;
}

.hover-img::before,
.hover-img::after {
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
  opacity: 1;
}

.hover-img:hover > img {
  opacity: 0.7;
}

.hover-img:hover figcaption {
  opacity: 1;
}


  
  
  </style>
<style>
i {
  position: relative;
  display: block;
  width: 700px;
  height: 300px;
  overflow: hidden;
 
 
    box-shadow: -5px 10px 20px -15px rgba(0,0,0,1);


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
  padding: .5rem;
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

<center><i>
  <input checked type="radio" name="s" style="background-image: url('Image/48.png');" >
  <input type="radio" name="s" style="background-image: url('Image/49.png');">
  <input type="radio" name="s" style="background-image: url('Image/46.png');">
  <input type="radio" name="s" style="background-image: url('Image/45.png');" >
  <input type="radio" name="s" style="background-image: url('Image/44.png');" >
  <input type="radio" name="s" style="background-image: url('Image/43.png');" >

</i> </center>
    

      <div id="video" class="displayOnClick">
      <h3 style=" color: brown;
  font-family: 'Carter One', cursive;"><u>Videos</u></h3>
 
  <video  width="500" height="240"controls>
  <source src="Image/1.mp4" type="video/mp4">
  <source src="video/video.html" type="video/html">
  
</video>
</div> 
    
</section>








<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>




</body>
</html>