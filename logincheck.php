<?php
include_once 'connection.php';
error_reporting(E_ALL);
if($_SERVER["REQUEST_METHOD"]=="POST")
{
    echo "inside post";
    $email=$_POST['username'];
    $password=$_POST['password'];
    echo $email;
    echo $password;
    $sql="select * from login where uname='".$email."' and password='".$password."'";
    $result=mysqli_query($conn,$sql);
    //echo $result;
    $row=mysqli_fetch_array($result);
   // echo $row;
    if($row["usertype"]=="customer")
    {
     //   session_start();
        $_SESSION['email']=$email;
		$sql="select * from user where email='".$email."'";
		$result=mysqli_query($conn,$sql);
		$row=mysqli_fetch_array($result);
		$_SESSION["username"]=$row["name"];
		$_SESSION["userID"]=$row["user_id"];
        header("location:userhome.html");
    }
    elseif($row["usertype"]=="admin")		
    {
        $_SESSION['email']=$email;
        header("location:adminhome.html");
        
    }
    // elseif($row["usertype"]=="staff")
    // {
    //     $_SESSION['email']=$email;
    //     header("location:indexhome.html");
        
    // }
    else
    {
        session_start();
        //echo "invalid usernme or password";
        $message="Invalid username or password";
        $_SESSION['loginMessage']=$message;
        header("location:index.php");
    }
}
else{
    echo "";
}
?>