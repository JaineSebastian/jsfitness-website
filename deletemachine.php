<?php 
include_once('connection.php');
if(isset($_GET['id'])){
    $machine_id=$_GET['id'];
}
$sql="delete from machine where machine_id='".$machine_id."'";
$result=mysqli_query($conn,$sql);
header("location:viewmachine.php");