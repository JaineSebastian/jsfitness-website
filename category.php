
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
include_once('adminhome.html');
?>

<html>
    <head>  
        <title>Add Category</title>
        <style>
        .cols {
            display: flex;
            flex-direction: row;
        }
        .col {
            flex: 1;
            padding: 10px;
        }</style>
        <link rel="stylesheet" href="css/admin.css">
        </head>
        <body>
          <?php
          include('adminhome.php');
          ?>
        <div class="content">
      <div class="header"> 
       
            <h2><centre>Add category</centre></h2>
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
    <div>
        </body>
</html>