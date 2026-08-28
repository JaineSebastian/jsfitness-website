<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

      <!-- Google Font -->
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
</head>
<body>
    <!-- Team Section Begin -->
 <section class="team-section spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="team-title">
                    <div class="section-title">
                        <span>Our Team</span>
                        <h2>EQUIPMENTS</h2>
                    </div>
                    <!-- <a href="insertion.php" class="primary-btn btn-normal appoinment-btn">appointment</a> -->
                </div>
            </div>
        </div>
        <div class="row">
            
                <?php
                include_once('connection.php');
                     $sql = "SELECT * FROM timeslot";
                     $result = mysqli_query($conn,$sql);
                     while ($row = mysqli_fetch_array($result)) {
                ?>

                <div class="col-lg-4">
                    <div class="ts-item set-bg" data-setbg="img/gallery/gallery-1.jpg">
                        <div class="ts_text">
                            <h4><?php echo $row['slotname']; ?></h4>
                            <h4>Quantity : <?php echo $row['timeto']; ?></h4>
                            <h4>Description :<?php echo $row['timefrom']; ?></h4>
                            <h4>Description :<?php echo $row['filled']; ?></h4>
                            <h4>Description :<?php echo $row['vacant']; ?></h4>
                            <a href="booknow.php?id=<?php echo $row['slot_id']; ?>">Book now</a>
                            <span>Gym Equipments</span>
                        </div>
                    </div>
                </div>
                
               <?php } ?>
          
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

</body>
</html>