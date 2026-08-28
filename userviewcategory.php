

<?php
include_once'connection.php';

if($_SERVER['REQUEST_METHOD'] == 'POST')
{
    echo "inside post";
    //$cname=$_POST['cat_name'];
  //  $catimage=$_FILES['cat_image']['name'];
    // echo $catimage;
    // echo $cname;
    $flag=1;
    if (empty($_POST["cat_name"])) {
        $catnameErr = "category Name is required";
        $flag=0;
      } else {
        $cname = $_POST["cat_name"];
        // check if name only contains letters and whitespace
        if (!preg_match("/^[a-zA-Z-' ]*$/",$cname)) {
          $catnameErr = "Only letters and white space allowed";
          $flag=0;
        }
      }
      if (empty($_POST["cat_fee"])) {
        $feeErr = "category fees is required";
        $flag=0;
      } else {
        $fee = $_POST["cat_fee"];

        // check if name only contains letters and whitespace
        if (is_numeric($fee) && $fee>0) {
            $fee = $_POST["cat_fee"];
        }else{
            $feeErr = "Only numeric value is allowed";
          $flag=0;
        }
      }



    // Check if the fee is a positive number
    if ($fee <= 0) {
        return false;
    }

      if (empty($_FILES['cat_image']['name'])) {
        $imageErr = "Upload  photo";
        $flag=0;
      } 
      else {
        $catimage=$_FILES['cat_image']['name'];
      
      
    $allow = array("jpg", "jpeg", "gif", "png");
  $todir = 'image/';      
  if ( !!$_FILES['cat_image']['tmp_name'] ) // is the file uploaded yet?
  {
    $info = explode('.', strtolower( $_FILES['cat_image']['name']) ); // whats the extension of the file

    if ( in_array( end($info), $allow) ) // is this file allowed
    {
        if ( move_uploaded_file( $_FILES['cat_image']['tmp_name'], $todir . basename($_FILES['cat_image']['name'] ) ) )
        {
            echo " the file has been moved correctly";
            $dst_db="image/".$catimage;
        }
    }
    else
 
 
 
 
    {
        $imageErr= " error this file ext is not allowed";
        $flag=0;
    }
  }

      }

if($flag==1){

    $sql="insert into category(cat_name,cat_image,cat_fee) values('$cname','$catimage','$fee')";
    $result=mysqli_query($conn,$sql);
}
}else{
    echo "post failed";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

      <!-- Google Font -->
      <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

      <link href="https://fonts.googleapis.com/css?family=Muli:300,400,500,600,700,800,900&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Oswald:300,400,500,600,700&display=swap" rel="stylesheet">
    
        <!-- Css Styles -->
        <link rel="stylesheet" href="css/bootstrap.min.css" type="text/css">
        <link rel="stylesheet" href="css/font-awesome.min.css" type="text/css">
        <link rel="stylesheet" href="css/flaticon.css" type="text/css">
        <link rel="stylesheet" href="css/owl.carousel.min.css" type="text/css">
        <link rel="stylesheet" href="css/barfiller.css" type="text/css">
        <link rel="stylesheet" href="css/magnific-popup.css" type="text/css">
        <link rel="stylesheet" href="css/slicknav.min.css" type="text/css">
        <link rel="stylesheet" href="css/style.css" type="text/css">
        <link rel="stylesheet" href="css/admin.css">
</head>
<body>

    <?php
    include('userhome.html');
    ?>    
         
    <!-- Team Section Begin -->
 <section class="team-section spad">
    <div class="container">
        
        <div class="row">
            <div class="col-lg-12">
                <div class="team-title">
                    <div class="section-title">
                       
                        <h2>What we Offers</h2> 
                      
                    </div>
                   
                </div>
            </div>
        </div>
        <div class="row">
            
                <?php
                include_once('connection.php');
                     $sql = "SELECT * FROM category";
                     $result = mysqli_query($conn,$sql);
                     while ($row = mysqli_fetch_array($result)) {
                ?>

                <div class="col-lg-4">
                    <div class="ts-item set-bg" data-setbg="image/<?php echo $row['cat_image']; ?>">
                        <div class="ts_text">
                            <h4><?php echo $row['cat_name']; ?></h4>
                            <h4>Quantity : <?php echo $row['cat_fee']; ?></h4>
                          
                            
                        </div>
                    </div>
                </div>
                
               <?php } ?>
                 <!-- Modal content-->
                 <div class="modal fade" id="myModal" role="dialog">
         <div class="modal-content">
         <div class="modal-header">
         
              <button type="button" class="close" data-dismiss="modal">&times;</button>
              <h5 class="modal-title">Add Category</h5>
         </div>
              <div class="modal-body">
        
              <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST" enctype="multipart/form-data">
                category name<input type = "text" name="cat_name" required><br>
                <span class="error">* <?php if(isset($catnameErr)){ echo $catnameErr;}?></span>
                category Fees<input type = "text" name="cat_fee" required><br>
                <span class="error">* <?php if(isset($feeErr)){ echo $feeErr;}?></span>
                category image<input type = "file" name="cat_image" accept="images/*" required> <br>
                <span class="error">* <?php if(isset($imageErr)){ echo $imageErr;}?></span>
                <input type="submit" class="button" value="save" name="addcategory">
            </form>
            
             </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
        </div>
        </div>
  </div>
          
        </div>
    </div>
</section>
<!-- Team Section End -->
<script src="js/jquery-3.3.1.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/jquery.magnific-popup.min.js"></script>
<script src="js/masonry.pkgd.min.js"></script>
<script src="js/jquery.barfiller.js"></script>
<script src="js/jquery.slicknav.js"></script>
<script src="js/owl.carousel.min.js"></script>
<script src="js/main.js"></script>
</div>
    <div>
</body>
</html>