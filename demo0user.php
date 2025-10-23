<?php 

$con = mysqli_connect('localhost','root');

if($con){
	echo "Connection Successful";

}else{
	echo "no Connection";
}

mysql_select_db($con,'userinfod$ata');
$user = $_POST['user'];
$email = $_POST['email'];
$mobile = $_POST['mobile'];
$comment = $_POST['comments'];



$query = "INSERT INTO userinfodata (Username, Email-Id, Mobile, Comment) VALUES ('$user','$email','$mobile','comments')";

$mysqli_query($con,$query);

echo "$query";

?>
















  <div class="carousel-item ">
      <img src="Image/1.jpg" alt="Los Angeles" width="100%" height="500vh">
      <div class="carousel-caption">
       <b><h2 style="color: black">Shree Anjar Bhatiya Mahajan</h2>
       <h4> <p style="color:black">Welcome</p></b></h4>
      </div>   
    </div>
    <div class="carousel-item">
      <img src="Image/2.jpg" alt="Chicago" width="100%" height="500vh">
      <div class="carousel-caption">
        
           <b> <h2 style="color: black ">Shree Anjar Bhatiya Mahajan</h2>
        <h4><p style="color:black">Welcome</p></b></h4>
   
      </div>   
    </div>
    <div class="carousel-item">
      <img src="Image/3.jpg" alt="New York" width="100%" height="500vh">
      <div class="carousel-caption">
    </div>




   

<button type="submit" class="btn btn-primary">Submit</button>
</form>
</div>
</section> 