<?php 
include_once('connection.php');
if(isset($_GET['id'])){
    $trainer_id=$_GET['id'];
}
$sql="delete from trainer where trainer_id='".$trainer_id."'";
$result=mysqli_query($conn,$sql);
header("location:viewtrainer.php");