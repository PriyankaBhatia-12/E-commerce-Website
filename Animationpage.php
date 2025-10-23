<!DOCTYPE html>
<html>
<head>
 
  
  <title></title>

  <style >
body {
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    background: url('Image/color18.jpg');
;
   animation: slideIn 3s ease-in-out forwards;
     }
 /*logo part*/

.loader {
    position: relative;
    width: 350px;
    height: 350px;
    border-radius: 50%;
    background: linear-gradient(#f07e6e, #84cdfa, #5ad1cd);
    animation: animate 1.2s linear infinite;
}

@keyframes animate {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(0deg);
    }
}

.loader span {
    position: absolute;
    width: 100%;
    height: 100%;
    border-radius: 50%;
    background: linear-gradient(to top left, #660033 19%, #00cc00 100%)
}

.loader span:nth-child(1) {
    filter: blur(5px);
}

.loader span:nth-child(2) {
    filter: blur(10px);
}

.loader span:nth-child(3) {
    filter: blur(25px);
}

.loader span:nth-child(4) {
    filter: blur(50px);
}

.loader:after {
    content: '';
    position: fixed;
    top: 10px;
    left: 10px;
    right: 10px;
    bottom: 10px;
/*    background-color: yellow;*/
    background-image: url("Image/s9.png");
    border: #ffcc00, 10px;
    border-radius: 50%;
    animation-timing-function: 10s;
}

/*page transition*/

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

:root {
  --secondary-color:#FFB6C1 /*pink color*/
;
  --contrast-color:url('Image/color18.jpg') 
;
}
.overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  height: 100%;
  z-index: -10;
  background-color: var(--contrast-color);
}

.container {
  display: flex;
  height: 100vh;
  justify-content: space-around;
  align-items: center;
  color: #802000
;
  animation: expand .3s ease forwards;
  animation: slideIn 5s infinite ease-in-out  ;
  animation-direction: alternate;

  background-color: var(--secondary-color);
  position: relative;
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
  transition: all .20s ease;

      border-radius: 50%;

}

.container_content {
 width: 90%;
}

.container_content_inner {
  width: 80%;
  margin-left: 100px;
}

.container_outer_img {
  margin: 100px;
  width: 80%;
  overflow: hidden;
}   
    
.container_img {

  border-radius: 10px;
  background: black;
  height: 350px; 
  width: 90%;
  animation: slideIn 3s ease-in-out forwards;
}


.par {
  height: auto;
  overflow: hidden;
}


/*container*/
@keyframes slideIn {
  0% {
    transform: translateX(500px) scale(.2);
  }
  100% {
    transform: translateX(0px) scale(1);
  }
}
/*text*/

@keyframes slideUp {
  0% {
    transform: translateY(500px);
  }
  100% {
    transform: translateY(0px);
  }
}

@keyframes expand {
  0% {
    transform: translateX(100px);
  }
  100% {
    transform: translateX(0px);
  }
}

.title {
  overflow: hidden;
  height: auto;
}


h2 {
    font-size: 40px;
    color: var(--contrast-color);
    margin-bottom: 20px;
    transform: translateY(100px);
    animation: slideUp .8s ease forwards .2s;
}

h3 {
    font-size: 30px;
    color: var(--contrast-color);
    margin-bottom: 20px;
    transform: translateY(100px);
    animation: slideUp .9s ease forwards .3s;
}
h4{
    font-size: 20px;
    color: var(--contrast-color);
    margin-bottom: 50px;
    transform: translateY(100px);
    animation: slideUp .7s ease forwards .4s;
}
 @media screen and (max-width: 600px) {
  .column {
    width: 100%;
    display: block;
  }
}
 

    
  </style>
</head>
<body>
  <?php

echo "<meta http-equiv=\"refresh\" content=\"9;url=login.php\"/>";

?>
  <div>
  <div class="loader">

        <span></span>
        <span></span>
        <span></span>
        <span></span>

    </div>
  </div>
  <div>
   <div class= 'container'>
<div class="container_content">
<div class="container_content_inner">
 <div class="title">
  <h2 style="color:url('Image/color18.jpg')">Shree Anjar Bhatiya Mahajan </h2>
  <h3>Welcome You</h3>
  <h4>Jai Shree Krishna</h4>
</div>
 
</div>
</div>
 <div class="container_outer_img">
 <div class="img-inner">
 <img src='Image/5.png'  class="container_img" media="{max-width:600px} " />
       </div>
     </div>
  </div>
<div class="overlay"></div>
</div>
</body>
</html>
 