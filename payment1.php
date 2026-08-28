<?php
include("connection.php");
session_start();
$custid=$_SESSION['userID'];
$flag=1;
$sql="select a.*,c.* from appoinment a join category c on a.catid=c.cat_id where a.custid=$custid";
$rslt=mysqli_query($conn,$sql);
while($row=mysqli_fetch_array($rslt)){
$price=$price+$row['cat_fee'];
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data and sanitize
    $today=date("Y-m-d");
    $name_on_card = mysqli_real_escape_string($conn, $_POST['name_on_card']);
    $credit_card_number = mysqli_real_escape_string($conn, $_POST['credit_card_number']);
    $expiry = mysqli_real_escape_string($conn, $_POST['expiry']);
    $cvv = mysqli_real_escape_string($conn, $_POST['cvv']);
    $total_payment = $_POST['total_payment'];

    // Retrieve userID from session
    $custid = $_SESSION['userID'];
    if (!preg_match('/^\d{2}\/\d{2}$/', $expiry)) {
        echo "Please enter a valid expiry date in mm/yy format";
    } else {
        $expiryArray = explode('/', $expiry);
        $inputMonth = intval($expiryArray[0]);
        $inputYear = intval($expiryArray[1]); // Extract the year part
        $inputYear = ($inputYear < 100) ? ($inputYear + 2000) : $inputYear; // Transform 2-digit year to 4-digit year if needed
        
    
        // Get current date components
        $currentYear = date('Y');
        $currentMonth = date('m');
    echo "input month".$inputMonth;
    echo "currentyear".$currentYear;
        if ($inputYear < $currentYear || ($inputYear == $currentYear && $inputMonth < $currentMonth)) {
            $flag = 0;
            echo "<script>alert('Expiry date must be greater than or equal to the current date');</script>";
        } else {
            // Insert payment details into the payment table
        }
        $inputMonth = intval($expiryArray[0]); // Extract the month part
if($inputMonth > 12) { // Validate month range (1-12)
$flag=0;
echo "<script>alert('incorrect month format');</script>";
    }
}
    if($flag!=0){
        $insert_query = "INSERT INTO payment (custid, name_on_card, credit_card_number, expiry, cvv, payment_amount, dateofpay) VALUES 
        ('$custid', '$name_on_card', '$credit_card_number', '$expiry', '$cvv', '$total_payment', '$today')";

        if (mysqli_query($conn, $insert_query)) {
            echo "Payment details saved successfully.";
            // Redirect or perform further actions as needed after successful payment submission
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }

    // Insert payment details into the payment table
   
}



?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- custom css file link  -->
    <link rel="stylesheet" href="css/payment.css">
    <script>
function validateForm() {
    var nameOnCard = document.forms["paymentForm"]["name_on_card"].value;
    var creditCardNumber = document.forms["paymentForm"]["credit_card_number"].value;
    var expiry = document.forms["paymentForm"]["expiry"].value;
    var cvv = document.forms["paymentForm"]["cvv"].value;

    if (nameOnCard === "" || creditCardNumber === "" || expiry === "" || cvv === "") {
        alert("All fields are required");
        return false;
    }

    // Validate Credit Card Number (16 digits)
    var cardNumberPattern = /^\d{16}$/;
    if (!cardNumberPattern.test(creditCardNumber)) {
        alert("Please enter a valid 16-digit credit card number");
        return false;
    }

    // Validate CVV (3 digits)
    var cvvPattern = /^\d{3}$/;
    if (!cvvPattern.test(cvv)) {
        alert("Please enter a valid 3-digit CVV number");
        return false;
    }

    // Validate Expiry Date (in mm/yy format and greater than or equal to the current date)
    

    return true; // Return true if all validations pass
}
</script>

</head>
<body>
<?php
    include('userhome.html');
    ?>

    

<div class="container">
<form name="paymentForm" action="" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
        <div class="row">

            <div class="col">

             

               

                

            <div class="col">

                <h3 class="title">payment</h3>

                <div class="inputBox">
                   
                    <!-- <img src="img/card_img.jpg" alt=""> -->
                </div>
                <div class="inputBox">
                    <span>Name on card:</span>
                    <input type="text" name="name_on_card" placeholder="jhon234">
                </div>
               
                <div class="inputBox">
                    <span>Credit card number :</span>
                    <input type="number" name="credit_card_number" placeholder="1111-2222-3333-4444">
                </div>
                <div class="inputBox">
                    <span>Expiry</span>
                    <input type="text" name="expiry" placeholder="mm/yy">
                </div>
                <div class="inputBox">
                    <span>CVV</span>
                    <input type="number"  name="cvv" placeholder="">
                </div>
                <div class="inputBox">
                    <span>pay to fee:</span>
                    <input type="text" placeholder="september" name="total_payment" value="<?php echo $price;?>" readonly>
                </div>
                

               

            </div>
    
        </div>

        <input type="submit" value="proceed to checkout" class="submit-btn">

    </form>

</div>    
    
</body>
</html>