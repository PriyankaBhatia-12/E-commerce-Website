<?php
echo '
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
    background: black;
    animation-duration: 10s;
}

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
    background: linear-gradient(#f07e6e, #84cdfa, #5ad1cd);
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
    content: \'\';
    position: fixed;
    top: 10px;
    left: 10px;
    right: 10px;
    bottom: 10px;
/*    background-color: yellow;*/
    background-image: url("Image/s8.png");
    border: solid black, 10px;
    border-radius: 50%;
    animation-timing-function: 10s;
}
div{
    animation-duration: 3s;
}
/*page transition*/

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

:root {
  --secondary-color: orange;
  --contrast-color: black;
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
  color: #fff;
  animation: expand .8s ease forwards;
  background-color: var(--secondary-color);
  position: relative;
  font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Oxygen, Ubuntu, Cantarell, \'Open Sans\', \'Helvetica Neue\', sans-serif;
  transition: all .8s ease;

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
  animation: slideIn 1.5s ease-in-out forwards;
}


.par {
  height: auto;
  overflow: hidden;
}

.btns {
  height: 100%;
  position: relative;
  width: 150px;
  overflow: hidden;
}

.btns_more {
  background: transparent;
  border: 1px solid var(--contrast-color);
  border-radius: 50px;
  padding: 8px 12px;
  color: #BF307F;
  font-size: 16px;
  text-transform: uppercase;
  position: relative;
  margin-top: 15px;
  outline: none;
  transform: translateY(50px);
  animation: slideUp .5s ease-in-out  forwards 1s;
}

@keyframes slideIn {
  0% {
    transform: translateX(500px) scale(.2);
  }
  100% {
    transform: translateX(0px) scale(1);
  }
}

@keyframes slideUp {
  0% {
    transform: translateY(300px);
  }
  100% {
    transform: translateY(0px);
  }
}

@keyframes expand {
  0% {
    transform: translateX(1400px);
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
    font-size: 50px;
    color: var(--contrast-color);
    margin-bottom: 20px;
    transform: translateY(100px);
    animation: slideUp .8s ease forwards .5s;
}

h3 {
    font-size: 30px;
    color: var(--contrast-color);
    margin-bottom: 20px;
    transform: translateY(100px);
    animation: slideUp .9s ease forwards .5s;
}
h4{
    font-size: 20px;
    color: var(--contrast-color);
    margin-bottom: 50px;
    transform: translateY(100px);
    animation: slideUp .7s ease forwards .5s;
}


    
  </style>
    <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
   <link rel="stylesheet" href ="text/css" href="css/Style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<!--    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" media="screen" href="style.css" />  -->
</head>
<body>
  <div>
  <div class="loader">

        <span></span>
        <span></span>
        <span></span>
        <span></span>

    </div>
  </div>
  <div>
   <div class= \'container\'>
<div class="container_content">
<div class="container_content_inner">
 <div class="title">
  <h2>Shree Anjar Bhatiya Mahajan </h2>
  <h3>Welcome You</h3>
  <h4>Jai Shree Krishna</h4>
</div>
  <a href="Home.php">
<div class="btns">
<button class=\'btns_more\'> See more </button>
</a>
</div>
</div>
</div>
 <div class="container_outer_img">
 <div class="img-inner">
 <img src=\'Image/13.png\' alt="" class="container_img"  />
       </div>
     </div>
  </div>
<div class="overlay"></div>
</div>
</body>
</html>
 
';
?>




<!-- Button to launch a modal -->
 <h2   style="color:black" ><b>Images</b></h2>
  <!-- Button to launch a modal -->
  <button type="button"
    class="btn btn-primary"
    data-toggle="modal"
    data-target="#exampleModal">
            <img src="Image/19.png" class="image" width="100%" height="100%"></img>

   
  </button>

  <!-- Modal -->
  <div class="modal fade"
    id="exampleModal"
    tabindex="-1"
    role="dialog"
    aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    
    <div class="modal-dialog" role="document">
      <div class="modal-content">
      
        <!-- Add image inside the body of modal -->
        <div class="modal-body">
          <img id="image" src=

            alt="Click on button" />
        </div>
        <div class="modal-body">
          <img id="image" src=

            alt="Click on button" />
        </div>
        <div class="modal-body">
          <img id="image" src=

            alt="Click on button" />
        </div>
        <div class="modal-body">
          <img id="image" src=

            alt="Click on button" />
        </div>
<div class="modal-body">
          <img id="image" src=

            alt="Click on button" />
        </div>
        <div class="modal-body">
          <img id="image" src=

            alt="Click on button" />
        </div>
        <div class="modal-body">
          <img id="image" src=

            alt="Click on button" />
        </div>
        <div class="modal-body">
          <img id="image" src=

            alt="Click on button" />
        </div>
        <div class="modal-body">
          <img id="image" src=

            alt="Click on button" />
        </div>

        <div class="modal-footer">
          <button type="button"
            class="btn btn-secondary"
            data-dismiss="modal">
            Close
        </button>
        </div>
      </div>
    </div>
  </div>
