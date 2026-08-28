

<?php
include_once'connection.php';
include_once('adminhome.html');
// Assuming $conn is your database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $flag = 1;
    $catnameErr = $feeErr = $imageErr = "";

    // Validation for category name
    if (empty($_POST["cat_name"])) {
        $catnameErr = "Category Name is required";
        $flag = 0;
    } else {
        $cname = $_POST["cat_name"];
        // Check if the name contains only letters, spaces, hyphens, and apostrophes
        if (!preg_match("/^[a-zA-Z-' ]*$/", $cname)) {
            $catnameErr = "Only letters, spaces, hyphens, and apostrophes allowed";
            $flag = 0;
        }
    }

    // Validation for category fee
    if (empty($_POST["cat_fee"])) {
        $feeErr = "Category fees are required";
        $flag = 0;
    } else {
        $fee = $_POST["cat_fee"];
        // Check if the fee is a positive numeric value
        if (!is_numeric($fee) || $fee <= 0) {
            $feeErr = "Enter a valid positive numeric value for fees";
            $flag = 0;
        }
    }

    // Validation and handling for category image upload
    if (empty($_FILES['cat_image']['name'])) {
        $imageErr = "Upload a photo";
        $flag = 0;
    } else {
        $catimage = $_FILES['cat_image']['name'];

        $allow = array("jpg", "jpeg", "gif", "png");
        $todir = 'image/';

        if (!!$_FILES['cat_image']['tmp_name']) {
            $info = pathinfo($_FILES['cat_image']['name']);
            $ext = $info['extension'];

            // Check if the file extension is allowed
            if (in_array($ext, $allow)) {
                if (move_uploaded_file($_FILES['cat_image']['tmp_name'], $todir . basename($_FILES['cat_image']['name']))) {
                    echo "The file has been moved correctly";
                    $dst_db = "image/" . $catimage;
                }
            } else {
                $imageErr = "Error: This file extension is not allowed";
                $flag = 0;
            }
        }
    }

    // If all validations passed, proceed to insert into the database
    if ($flag == 1) {
        $sql = "INSERT INTO category(cat_name, cat_image, cat_fee) VALUES ('$cname', '$catimage', '$fee')";
        $result = mysqli_query($conn, $sql);

        if (!$result) {
            // Handle database insertion error
            // Example: echo "Error: " . mysqli_error($conn);
        }
    }
} else {
    echo "Post failed";
}
?>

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
          include('adminhome.php');
          ?>
        <div class="content">
      <div class="header"> 
    <!-- Team Section Begin -->
 <section class="team-section spad">
    <div class="container">
        
        <div class="row">
            <div class="col-lg-12">
                <div class="team-title">
                    <div class="section-title">
                       
                        <h2>What we Offers</h2> 
                        <button type="button" class="btn btn-info btn-lg" data-toggle="modal" data-target="#myModal">New category</button>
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
                            <h4>Fees : <?php echo $row['cat_fee']; ?></h4>
                           <a href="deletecategory.php?id=<?php echo $row['cat_id'];?>">delete</a>
                            
                        </div>
                    </div>
                </div>
                
               <?php } ?>
                 <!-- Modal content-->
               <!-- Include necessary CSS and JavaScript files -->
<!-- Bootstrap CSS -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

<!-- jQuery -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<!-- Bootstrap JavaScript -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<!-- Your modal form -->
<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog" style="max-width: 600px;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h5 class="modal-title">Add Category</h5>
            </div>
            <div class="modal-body">
                <form id="categoryForm" method="POST" enctype="multipart/form-data">
                    Category name: <input type="text" id="cat_name" name="cat_name" required><br>
                    <span class="error" id="catnameErr"></span><br>
                    Category Fees: <input type="text" id="cat_fee" name="cat_fee" required><br>
                    <span class="error" id="feeErr"></span><br>
                    Category image: <input type="file" id="cat_image" name="cat_image" accept="images/*" required><br>
                    <span class="error" id="imageErr"></span><br>
                    <input type="submit" class="button" value="save" name="addcategory">
                    <button type="submit" class="button" data-dismiss="modal">Close</button>
                </form>
            </div>
            
        </div>
    </div>
</div>

<!-- JavaScript for form validation -->
<script>
$(document).ready(function() {
    $('#categoryForm').submit(function(e) {
        var catName = $('#cat_name').val();
        var catFee = $('#cat_fee').val();
        var catImage = $('#cat_image').val();

        // Clear previous error messages
        $('#catnameErr, #feeErr, #imageErr').text('');

        var isValid = true;

        // Validate category name
        if (catName === '') {
            $('#catnameErr').text('Category Name is required');
            isValid = false;
        }

        // Validate category fee
        if (catFee === '') {
            $('#feeErr').text('Category fees are required');
            isValid = false;
        } else if (isNaN(catFee) || parseFloat(catFee) <= 0) {
            $('#feeErr').text('Enter a valid positive numeric value for fees');
            isValid = false;
        }

        // Validate category image
        if (catImage === '') {
            $('#imageErr').text('Upload a photo');
            isValid = false;
        } else {
            var ext = catImage.split('.').pop().toLowerCase();
            if (ext !== 'jpg' && ext !== 'jpeg' && ext !== 'gif' && ext !== 'png') {
                $('#imageErr').text('Error: This file extension is not allowed');
                isValid = false;
            }
        }

        if (!isValid) {
            e.preventDefault(); // Prevent form submission if validation fails
        }
    });
});
</script>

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