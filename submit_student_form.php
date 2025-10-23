<?php
require 'PHPMailerAutoload.php';
require 'credential.php';
require 'Booking.php';

// $user =$_POST['user'];
// $email=$_POST['email'];
// $mobile=$_POST['mobile'];
// $comment=$_POST['comment'];
$body = "Name : ".$user. "\r\n<br>" .
            "Email : ".$email. "\r\n<br>" .
            "Mobile : " . $mobile. "\r\n<br>" .
            "Comment : ".$comment;

$mail = new PHPMailer;


$mail->SMTPDebug = 0;                               // Enable verbose debug output

$mail->isSMTP();                                      // Set mailer to use SMTP
$mail->Host = 'smtp.gmail.com';  // Specify main and backup SMTP servers
$mail->SMTPAuth = true;                               // Enable SMTP authentication
$mail->Username = 'priyankasherlybhatia@gmail.com';                 // SMTP username
$mail->Password = 'zxhjwtarerrbqmio';                           // SMTP password
$mail->SMTPSecure = 'tls';                            // Enable TLS encryption, `ssl` also accepted
$mail->Port = 587;                                    // TCP port to connect to

$mail->From = $EMAIL;
    $mail->FromName = 'Website';
$mail->addAddress($EMAIL);     // Add a recipient
$mail->addReplyTo( $EMAIL);


// $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
$mail->isHTML(true);                                  // Set email format to HTML

$mail->Subject = 'ENQUIRY';
$mail->Body    = 'Enquiry from Website!</b><br><br><br>'.$body;
// $mail->AltBody = ;

if(!$mail->send()) {
  alert("Enquiry has been sent");
}
?>



<?php

$mail = new PHPMailer;

$mail->SMTPDebug = 0;                                        // Enable verbose debug output

$mail->isSMTP();                                           // Set mailer to use SMTP
$mail->Host = 'smtp.gmail.com';                           // Specify main and backup SMTP servers
$mail->SMTPAuth = true;                                  // Enable SMTP authentication
$mail->Username = 'priyankasherlybhatia@gmail.com';     // SMTP username
$mail->Password = 'zxhjwtarerrbqmio';                  // SMTP password
$mail->SMTPSecure = 'tls';                            // Enable TLS encryption, `ssl` also accepted
$mail->Port = 587;                                   // TCP port to connect to
$mail->From = 'priyankasherlybhatia@gmail.com';
    $mail->FromName = 'Anjar Bhatiya Mahajan';
$mail->addAddress($_POST['email']);     


// $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
$mail->isHTML(true);                                  // Set email format to HTML

$mail->Subject = 'Website';
$mail->Body    = 'Thank you For your Enquiry.<br><br>Your Enquiry will be answered soon';
// $mail->AltBody = ;

if(!$mail->send()) {
   alert("Enquiry has been sent");
}
?>