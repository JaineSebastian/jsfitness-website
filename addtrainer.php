<?php
$nameErr = $phoneErr = $emailErr = $photoErr = $cvErr = $expErr = ""; // Initialize error variables

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $phone = $_POST["phone"];
    $email = $_POST["email"];
    $experience = $_POST["experience"];
    $flag = 1;
    
    // Validation for name (only alphabetic characters and spaces)
    if (!preg_match("/^[a-zA-Z ]+$/", $name)) {
        $flag = 0;
        $nameErr = "Invalid name. Please use only letters and spaces.";
    }

    // Validation for phone (numeric and minimum 10 digits)
    if (!preg_match("/^\d{10,}$/", $phone)) {
        $flag = 0;
        $phoneErr = "Invalid phone number. Please enter a 10-digit number.";
    }

    // Validation for email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $flag = 0;
        $emailErr = "Invalid email address.";
    }

    // Validation for experience (numeric and positive)
    if (!is_numeric($experience) || $experience < 0) {
        $flag = 0;
        $expErr = "Invalid years of experience. Please enter a positive number.";
    }

    // Handle uploaded photo
    if (empty($_FILES["photo"]["name"])) {
        $flag = 0;
        $photoErr = "Choose an image";
    } else {
        if ($_FILES["photo"]["error"] != 0) {
            $flag = 0;
            $photoErr = "Error uploading photo.";
        } else {
            $photoName = $_FILES["photo"]["name"];
            move_uploaded_file($_FILES["photo"]["tmp_name"], "image/trainers/" . $photoName);
        }
    }

    // Handle uploaded CV (PDF)
    if (empty($_FILES["cv"]["name"])) {
        $flag = 0;
        $cvErr = "Upload a PDF file.";
    } else {
        if ($_FILES["cv"]["error"] != 0) {
            $flag = 0;
            $cvErr = "Error uploading CV.";
        } else {
            $cvName = $_FILES["cv"]["name"];
            move_uploaded_file($_FILES["cv"]["tmp_name"], "image/certificate/" . $cvName);
        }
    }

    if ($flag == 1) {
        include_once('connection.php');
        // Perform database operations here (insert into database)
        // Make sure to use prepared statements for database operations to prevent SQL injection
        $sql = "INSERT INTO trainer(trainer_name, email, phno, experience, exp_certificate, photo) VALUES
            ('$name', '$email', '$phone', '$experience', '$cvName', '$photoName')";
        $result = mysqli_query($conn, $sql);
        
        if (!$result) {
            // Handle database insertion error
            // Example: echo "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!-- HTML form with error messages -->
<!DOCTYPE html>
<html>
<head>
    <title>Registration Form</title>
    <style>
    /* Basic form styling */
    form {
        width: 70%;
        margin: auto;
        padding: 20px;
        border: 1px solid #ccc;
        border-radius: 8px;
        background-color: #f9f9f9;
        font-family: Arial, sans-serif;
    }

    label {
        display: inline-block;
        width: 120px;
        font-weight: bold;
    }

    input[type="text"],
    input[type="tel"],
    input[type="email"],
    input[type="number"],
    input[type="file"],
    input[type="submit"] {
        padding: 8px;
        border-radius: 5px;
        border: 1px solid #ccc;
        margin-bottom: 10px;
        width: calc(100% - 130px); /* Adjust width to fit within labels */
    }

    input[type="submit"] {
        background-color: #4CAF50;
        color: white;
        border: none;
        cursor: pointer;
    }

    input[type="submit"]:hover {
        background-color: #45a049;
    }

    .error {
        color: red;
        font-size: 14px;
    }
</style>
</head>
<body>
<?php
    include('adminhome.html');
    ?>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post" enctype="multipart/form-data">
    <h4><center>Registration Form</center></h4>
        <label for="name">Name:</label>
        <input type="text" name="name" required><br><br>
        <span class="error"> * <?php echo $nameErr; ?> </span>

        <label for="phone">Phone:</label>
        <input type="tel" name="phone" required><br><br>
        <span class="error"> * <?php echo $phoneErr; ?> </span>

        <label for="email">Email:</label>
        <input type="email" name="email" required><br><br>
        <span class="error"> * <?php echo $emailErr; ?> </span>

        <label for="photo">Photo:</label>
        <input type="file" name="photo" accept="image/*" required><br><br>
        <span class="error"> * <?php echo $photoErr; ?> </span>

        <label for="cv">CV (PDF only):</label>
        <input type="file" name="cv" accept=".pdf" required><br><br>
        <span class="error"> * <?php echo $cvErr; ?> </span>

        <label for="experience">Years of Experience:</label>
        <input type="number" name="experience" required><br><br>
        <span class="error"> * <?php echo $expErr; ?> </span>

        <input type="submit" value="Submit">
    </form>
</body>
</html>
