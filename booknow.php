<?php
session_start();
include_once 'connection.php';
if (isset($_GET['id'])) {

  $slotid = $_GET['id'];
 
  $sql1 = "SELECT * FROM timeslot WHERE slot_id = '" . $slotid . "'";
  $rslt = mysqli_query($conn, $sql1);
  $row = mysqli_fetch_array($rslt); // Fixed the variable name here
 
  $fill = $row['filled'];
  $vac=$row['vacant'];
  $fill = $fill + 1;
  $vac=$vac-1;
  
}

$custid=$_SESSION['userID'];
$today = date("Y-m-d");
?>
<?php
//session_start();
 
error_reporting(E_ALL) ;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['selected_products'])) {
        $selectedProducts = $_POST['selected_products'];
         $count = count($selectedProducts);
       // $connid=$_SESSION['connid'];
        if($count>=1)
        { 
        foreach ($selectedProducts as $product_id) {
            // Process the selected products (e.g., add to a cart, store in a database, etc.)
            
           // echo "Product with ID $product_id is selected.<br>";  
            $sql="insert into appoinment(slotid,catid,custid,appdate) values('$slotid','$product_id','$custid','$today')";
            $result=mysqli_query($conn,$sql);
            
            $sql="update timeslot set filled='".$fill."',vacant='".$vac."' where slot_id='".$slotid."'";
            mysqli_query($conn,$sql);
        
      }
    }
      
    } else {
       // echo "No category selected.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Product Display with Checkbox</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
</head>
<body>
<style>
    .container {
        padding: 20px;
        width: 90%;
        margin: auto;
    }

    .row {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-around;
    }

    .card {
        margin: 20px 0;
        box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
        transition: 0.3s;
        border-radius: 8px;
    }

    .card:hover {
        box-shadow: 0 8px 16px 0 rgba(0, 0, 0, 0.2);
    }

    .card-img-top {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 8px 8px 0 0;
    }

    .card-body {
        padding: 15px;
        text-align: center;
    }

    h2 {
        margin-top: 10px;
        margin-bottom: 5px;
        font-size: 24px;
    }

    p {
        margin-bottom: 10px;
        font-size: 18px;
    }

    input[type="checkbox"] {
        margin-bottom: 10px;
    }

    input[type="submit"] {
        margin-top: 20px;
        padding: 10px 20px;
        font-size: 18px;
        background-color: #007bff;
        color: #fff;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    input[type="submit"]:hover {
        background-color: #0056b3;
    }
    p.fee {
        color: black !important; /* Change the font color to black using !important */
    }
</style>
    <?php
    include('userhome.html');
    ?>
<form method="post" action="">
    <div class="container">
    <input type="submit" name="submit" value="Submit">
    <div class="row">
    <?php 
          $sql="select * from category";
          $result=mysqli_query($conn,$sql);
          while($row=mysqli_fetch_array($result))
          {
    ?>
<div class="col-md-4">
<div class="card" style="width: 18rem;">
  <img class="card-img-top" src="image/<?php echo $row['cat_image']; ?>" alt="Card image cap">
  <div class="card-body">
   
    <h2><?php echo $row['cat_name']; ;?></h2>
    <h2>Fee:<?php echo $row['cat_fee'];?></h2>
   
   
    <input type="checkbox" name="selected_products[]" value="<?php echo $row['cat_id'];?>">
    
  </div>
</div>
</div>
          <?php
          }
        ?>
         
        </div>
        
    </div>
</form>
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>
