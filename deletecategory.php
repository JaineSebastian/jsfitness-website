<?php 
include_once('connection.php');
if(isset($_GET['id'])){
    $cat_id=$_GET['id'];
}
$sql="delete from category where cat_id='".$cat_id."'";
$result=mysqli_query($conn,$sql);