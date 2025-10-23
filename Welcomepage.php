<!-- <?php
require 'PHPMailerAutoload.php';
require 'credential.php';
require 'submit_rating.php';


$user =$_POST['user_name'];
$user_review=$_POST['user_review'];
$user_rating=$_POST['user_rating'];

$body = "Name : ".$user. "\r\n<br>" .
            "Review : ".$user_review. "\r\n<br>" .
            "Rating : " . $user_rating;

$mail = new PHPMailer;

$mail->SMTPDebug = 4;                               // Enable verbose debug output

$mail->isSMTP();                                      // Set mailer to use SMTP
$mail->Host = 'smtp.gmail.com';  // Specify main and backup SMTP servers
$mail->SMTPAuth = true;                               // Enable SMTP authentication
$mail->Username = 'priyankasherlybhatia@gmail.com';                 // SMTP username
$mail->Password = 'bhnukmwahvtjmtkn';                           // SMTP password
$mail->SMTPSecure = 'tls';                            // Enable TLS encryption, `ssl` also accepted
$mail->Port = 587;                                    // TCP port to connect to

$mail->From = $EMAIL;
    $mail->FromName = 'Website';
$mail->addAddress($EMAIL);     // Add a recipient
$mail->addReplyTo( $EMAIL);


// $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
$mail->isHTML(true);                                  // Set email format to HTML

$mail->Subject = 'FEEDBACK RECEIVED';
$mail->Body    = 'FEEDBACK FROM CUSTOMER!</b><br><br><br>'.$body;
// $mail->AltBody = ;

if(!$mail->send()) {
    echo 'Message could not be sent.';
    echo 'Mailer Error: ' . $mail->ErrorInfo;
} else {
    echo 'Message has been sent';
}
?> -->