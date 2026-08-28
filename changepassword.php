<?php
session_start();
include_once('connection.php');
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_email = $_SESSION['emailforpwdchange'];
    $usertype=$_SESSION['usertypeforpwdchange'];
    $newpwd=$_POST['newpwd'];
    $confirmpwd=$_POST['confirmpwd'];
    if($newpwd==$confirmpwd){
    $sql="update login set password='".$newpwd."' where uname='".$user_email."'"; 
    $result=mysqli_query($conn,$sql);
   
    
     if($usertype=='customer'){
        $sqluser="update user set password='".$newpwd."' where email='".$user_email."'";
        $rsltuser=mysqli_query($conn,$sqluser);
    }
    header("location:login.php");
    }
    else{
    echo "<script>alert('password does not match');</script>";
    }

}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST" action="">
        <input type="text" name="newpwd">
        <input type="text" name="confirmpwd">
        <input type="submit" name="save" value="change Password">
    </form>
</body>
</html>