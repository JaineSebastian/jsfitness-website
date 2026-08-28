<?php
error_reporting(0);
session_start();
$host="localhost";
$user="root";
$password="";
$db="fitnessdb";
$conn=mysqli_connect($host,$user,$password,$db);
#checking connected or not
if($conn===false)
{
    //die("connection error");
   // echo "failed";
}
else{
   // echo "success";
}
?>