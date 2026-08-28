<?php
require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
include_once('connection.php');
session_start();

$otp = rand(100000, 999999);
if ($_SERVER["REQUEST_METHOD"] == "POST") {

$email=$_POST['email'];
echo "EMAIL".$email;
$usertype=$_POST['usertype'];
$_SESSION['usertypeforpwdchange']=$usertype;
$_SESSION['emailforpwdchange']=$email;
echo "EMAIL in session".$_SESSION['emailforpwdchange'];
//$email="aswathyashokmanalil@gmail.com";
 // Generate a 6-digit OTP
 $sql1="select * from login where uname='".$email."'";
 $rslt1=mysqli_query($conn,$sql1);
 if(mysqli_num_rows($rslt1)){
    echo "valid email ".$email;

 
 $sql = "INSERT INTO otp_table (email, otp, timestamp, status) VALUES ('$email', '$otp', NOW(), 'unused')";
$rslt=mysqli_query($conn,$sql);




$mail = new PHPMailer(true); // Passing `true` enables exceptions

try {
    echo "ghghgfhfgh";
    // SMTP configuration
    $mail->isSMTP();
    $mail->SMTPDebug = 3; // Enable verbose debug output
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'your@gmail.com';
    $mail->Password = 'your_gmail_app_password'; // Update with your actual password
    $mail->SMTPSecure = 'ssl';
    $mail->Port = 465;

    // Sender and recipient
    $mail->setFrom('your@gmail.com', 'JS FITNESS');
    $mail->addAddress($email);

    // Email content
    $mail->isHTML(true);
    $mail->Subject = 'OTP for change Password';
    $mail->Body = 'Your OTP for password reset is: ' . $otp;

    // Send the email
    $mail->send();
    echo 'Message has been sent.';
    header("location: varifyotp.php");
} 

catch (Exception $e) {
    echo 'Message could not be sent.';
    echo 'Mailer Error: ' . $mail->ErrorInfo;
    // You might handle the error differently based on your application's requirements
}
echo "ggfhfghfghfh";
}

        }
?>


